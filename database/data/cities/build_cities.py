#!/usr/bin/env python3
"""Costruisce cities.csv: tutti i Comuni italiani (ISTAT) e i 68 Local Councils di Malta (ISO 3166-2:MT).

Uso (da questa cartella, con le fonti scaricate in RAW_DIR):

    python3 -I build_cities.py --raw /percorso/raw [--check-domains]

Fonti attese in --raw (vedi README.md per gli URL e il comando di download):
- istat.csv       Elenco dei comuni italiani, ISTAT (separatore ';', latin-1)
- enti.xlsx       IndicePA, dataset "enti" (sito istituzionale, mail, PEC, indirizzo, codice fiscale)
- wd_it.csv       Wikidata, Comuni per codice ISTAT (P635): stemma (P94), sito (P856), coordinate, it.wikipedia
- iso_mt.html     en.wikipedia "ISO 3166-2:MT" (codici MT-01..MT-68, nome maltese ufficiale, nome inglese)
- lc_mt.html      en.wikipedia "Local councils of Malta" (isola, regione, popolazione 2021)
- wd_mt.csv       Wikidata, Local Councils per codice ISO (P300): stemma, bandiera, sito, coordinate

Query Wikidata (https://query.wikidata.org/sparql, Accept: text/csv):

    wd_it.csv: SELECT ?item ?istat ?coa ?site ?coord ?pop ?itwiki WHERE { ?item wdt:P635 ?istat .
               FILTER(STRLEN(?istat)=6) ?item wdt:P31/wdt:P279* wd:Q747074 . FILTER NOT EXISTS { ?item wdt:P576 ?end }
               OPTIONAL{?item wdt:P94 ?coa} OPTIONAL{?item wdt:P856 ?site} OPTIONAL{?item wdt:P625 ?coord}
               OPTIONAL{?itwiki schema:about ?item; schema:isPartOf <https://it.wikipedia.org/>} }
    wd_mt.csv: SELECT ?item ?iso ?coa ?flag ?site ?email ?phone ?coord WHERE { ?item wdt:P300 ?iso .
               FILTER(STRSTARTS(?iso,"MT-")) OPTIONAL{?item wdt:P94 ?coa} OPTIONAL{?item wdt:P41 ?flag}
               OPTIONAL{?item wdt:P856 ?site} OPTIONAL{?item wdt:P968 ?email} OPTIONAL{?item wdt:P1329 ?phone}
               OPTIONAL{?item wdt:P625 ?coord} }

Il CSV non inventa nulla: un dato assente nella fonte resta vuoto. I problemi del dominio ufficiale finiscono in
`domain_issues` (codici separati da '|', elenco in README.md); con --check-domains si aggiunge la verifica dal vivo.

@see ../../../docs/adr/0006-cities-catalog-and-tenant.md
"""

from __future__ import annotations

import argparse
import concurrent.futures
import csv
import datetime as dt
import io
import re
import socket
import ssl
import unicodedata
import urllib.error
import urllib.parse
import urllib.request
from collections import Counter, defaultdict
from pathlib import Path

COLUMNS = [
    "country_code", "official_code", "slug", "name", "name_local", "name_en",
    "region", "province", "province_code", "cadastral_code", "nuts3_code", "is_capital",
    "population", "area_km2", "latitude", "longitude",
    "ipa_code", "tax_code", "head_title", "head_name",
    "address", "postal_code", "email", "pec", "phone",
    "website_url", "official_domain", "domain_issues",
    "domain_http_status", "domain_final_url", "domain_checked_at",
    "coat_of_arms_url", "flag_url", "facebook_url", "twitter_url", "youtube_url", "linkedin_url",
    "wikidata_id", "wikipedia_url", "source", "source_date",
]

NOT_A_COMUNE = re.compile(
    r"\b(unione|consorzio|comunita|uncem|associazione|azienda|istituzione|fondazione|ambito|distretto|bim|convenzione)\b"
)

ENTE_PREFIXES = ("comune di ", "citta di ", "comune della citta di ", "comune ", "citta ", "gemeinde ", "commune de ")


def ascii_fold(value: str) -> str:
    return unicodedata.normalize("NFKD", value).encode("ascii", "ignore").decode("ascii").lower()


def compact(value: str) -> str:
    return re.sub(r"[^a-z0-9]", "", ascii_fold(value))


def slugify(value: str) -> str:
    return re.sub(r"-+", "-", re.sub(r"[^a-z0-9]+", "-", ascii_fold(value))).strip("-")


def commons_file(url: str) -> str:
    """Special:FilePath di Wikidata in https, così l'immagine si apre e si scarica direttamente."""
    return url.replace("http://commons.wikimedia.org", "https://commons.wikimedia.org") if url else ""


def normalize_website(raw: str) -> tuple[str, str, list[str]]:
    """Restituisce (url normalizzato, host senza www, problemi di forma)."""
    issues: list[str] = []
    value = (raw or "").strip()
    if value == "":
        return "", "", ["missing"]
    if value != value.strip() or " " in value or "," in value or ";" in value:
        issues.append("invalid_format")
        value = re.split(r"[\s,;]+", value)[0]
    if value.lower().startswith("http://"):
        issues.append("declared_http")
    if not re.match(r"^https?://", value, re.I):
        value = "https://" + value
    parsed = urllib.parse.urlsplit(value)
    host = (parsed.hostname or "").rstrip(".")
    if host == "" or "." not in host or ".." in host or not re.fullmatch(r"[a-z0-9.-]+", host.lower()):
        return value, "", issues + ["invalid_format"]
    if host != host.lower():
        issues.append("uppercase")
    host = host.lower()
    if parsed.path not in ("", "/") or parsed.query:
        issues.append("has_path")
    url = f"https://{host}{parsed.path if parsed.path not in ('', '/') else ''}"
    return url, host.removeprefix("www."), issues


def domain_shape_issues(country: str, host: str, name: str, province_code: str) -> list[str]:
    issues: list[str] = []
    if host == "":
        return issues
    if country == "IT":
        if not host.endswith(".it"):
            issues.append("non_it_tld")
        standard = (
            re.fullmatch(rf"comune\.[a-z0-9-]+\.{province_code.lower()}\.it", host)
            or re.fullmatch(r"comune\.[a-z0-9-]+\.it", host)
            or host.endswith(".gov.it")
        )
        if not standard:
            issues.append("non_standard_name")
    if country == "MT":
        if host in ("lc.gov.mt", "localgovernment.gov.mt"):
            issues.append("portal_page")
        elif not host.endswith(".gov.mt"):
            issues.append("non_gov_mt")
    words = [w for w in re.split(r"[^a-z0-9]+", ascii_fold(name)) if len(w) >= 4]
    if words and not any(w in host.replace("-", "") for w in words) and compact(name) not in compact(host):
        issues.append("name_not_in_domain")
    return issues


def read_wikidata(path: Path, key: str) -> dict[str, dict[str, str]]:
    """Una riga per codice: tra i valori multipli preferisce lo stemma SVG e il primo sito."""
    out: dict[str, dict[str, str]] = {}
    with path.open(encoding="utf-8") as handle:
        for row in csv.DictReader(handle):
            code = row[key]
            current = out.setdefault(code, {k: "" for k in row})
            for k, v in row.items():
                if not v:
                    continue
                if current[k] == "" or (k == "coa" and v.lower().endswith(".svg") and not current[k].lower().endswith(".svg")):
                    current[k] = v
    return out


def parse_point(point: str) -> tuple[str, str]:
    match = re.match(r"Point\(([-0-9.]+) ([-0-9.]+)\)", point or "")
    return (f"{float(match.group(2)):.6f}", f"{float(match.group(1)):.6f}") if match else ("", "")


def build_italy(raw: Path) -> list[dict[str, str]]:
    import openpyxl  # noqa: PLC0415 - dipendenza solo del builder

    istat_rows = list(csv.reader(io.StringIO((raw / "istat.csv").read_text(encoding="latin-1")), delimiter=";"))[1:]
    istat_date = dt.date.fromtimestamp((raw / "istat.csv").stat().st_mtime).isoformat()

    wb = openpyxl.load_workbook(raw / "enti.xlsx", read_only=True)
    rows = wb.active.iter_rows(values_only=True)
    header = [str(h) for h in next(rows)]
    # Doppio indice: il codice ISTAT dell'iPA puo' essere quello precedente a un riordino (le province sarde
    # del 2025), il codice catastale no.
    by_istat: dict[str, list[dict[str, str]]] = defaultdict(list)
    by_cadastral: dict[str, list[dict[str, str]]] = defaultdict(list)
    ipa_dates: list[str] = []
    for values in rows:
        ente = {h: ("" if v is None else str(v).strip()) for h, v in zip(header, values)}
        if ente["Codice_Categoria"] != "L6" or ente["Codice_comune_ISTAT"] == "":
            continue
        by_istat[ente["Codice_comune_ISTAT"]].append(ente)
        by_cadastral[ente["Codice_catastale_comune"]].append(ente)
        ipa_dates.append(ente["Data_aggiornamento"])
    ipa_date = max(d for d in ipa_dates if d) if ipa_dates else ""

    wikidata = read_wikidata(raw / "wd_it.csv", "istat")
    out: list[dict[str, str]] = []
    for r in istat_rows:
        if len(r) < 20 or not r[4].strip():
            continue
        code, name, name_it, name_other = r[4].strip(), r[5].strip(), r[6].strip(), r[7].strip()
        ente = pick_ente(by_istat.get(code, []), name_it, name) or pick_ente(by_cadastral.get(r[19].strip(), []), name_it, name)
        wd = wikidata.get(code, {})
        mails = [(ente.get(f"Mail{i}", ""), ente.get(f"Tipo_Mail{i}", "")) for i in range(1, 6)] if ente else []
        pec = next((m for m, t in mails if m and t.lower() == "pec"), "")
        email = next((m for m, t in mails if m and t.lower() != "pec"), "")
        url, host, issues = normalize_website(ente.get("Sito_istituzionale", "") if ente else "")
        if not ente:
            issues = ["not_in_ipa"]
        issues += domain_shape_issues("IT", host, name_it, r[14].strip())
        wd_host = normalize_website(wd.get("site", ""))[1] if wd.get("site") else ""
        if host and wd_host and wd_host != host:
            issues.append("wikidata_mismatch")
        lat, lng = parse_point(wd.get("coord", ""))
        out.append({
            "country_code": "IT",
            "official_code": code,
            "slug": "it-" + slugify(name_it),
            "name": name_it,
            "name_local": name_other or (name if name != name_it else ""),
            "name_en": "",
            "region": r[10].strip(),
            "province": r[11].strip(),
            "province_code": r[14].strip(),
            "cadastral_code": r[19].strip(),
            "nuts3_code": r[25].strip(),
            "is_capital": "1" if r[13].strip() == "1" else "0",
            "population": "",
            "area_km2": "",
            "latitude": lat,
            "longitude": lng,
            "ipa_code": ente.get("Codice_IPA", "") if ente else "",
            "tax_code": ente.get("Codice_fiscale_ente", "") if ente else "",
            "head_title": ente.get("Titolo_responsabile", "") if ente else "",
            "head_name": " ".join(x for x in (ente.get("Nome_responsabile", ""), ente.get("Cognome_responsabile", "")) if x) if ente else "",
            "address": ente.get("Indirizzo", "") if ente else "",
            "postal_code": ente.get("CAP", "") if ente else "",
            "email": email,
            "pec": pec,
            "phone": "",
            "website_url": url,
            "official_domain": host,
            "domain_issues": issues,
            "coat_of_arms_url": commons_file(wd.get("coa", "")),
            "flag_url": "",
            "facebook_url": ente.get("Url_facebook", "") if ente else "",
            "twitter_url": ente.get("Url_twitter", "") if ente else "",
            "youtube_url": ente.get("Url_youtube", "") if ente else "",
            "linkedin_url": ente.get("Url_linkedin", "") if ente else "",
            "wikidata_id": wd.get("item", "").rsplit("/", 1)[-1],
            "wikipedia_url": wd.get("itwiki", ""),
            "source": "istat+indicepa+wikidata",
            "source_date": max(istat_date, ipa_date),
        })
    return out


def pick_ente(candidates: list[dict[str, str]], name_it: str, name: str) -> dict[str, str]:
    """Fra gli enti L6 con sede nel Comune sceglie il Comune stesso, non l'unione, il consorzio o l'UNCEM.

    Accetta "Comune di X", "Citta' di X", "X" e varianti come "Roma Capitale" o "San Giovanni di Fassa-Sen Jan".
    """
    wanted = {compact(name_it), compact(name)}
    fallback: dict[str, str] = {}
    for ente in candidates:
        label = ascii_fold(ente["Denominazione_ente"])
        if NOT_A_COMUNE.search(label):
            continue
        rest = next((label[len(p):] for p in ENTE_PREFIXES if label.startswith(p)), label)
        key = compact(rest)
        if key in wanted or any(key.startswith(w) for w in wanted if len(w) >= 4):
            return ente
        if rest != label:
            fallback = fallback or ente
    return fallback


def build_malta(raw: Path) -> list[dict[str, str]]:
    import pandas as pd  # noqa: PLC0415 - dipendenza solo del builder

    iso = pd.read_html(io.StringIO((raw / "iso_mt.html").read_text(encoding="utf-8")))[0]
    councils = next(t for t in pd.read_html(io.StringIO((raw / "lc_mt.html").read_text(encoding="utf-8"))) if "English name" in t.columns)
    by_en = {compact(str(r["English name"])): r for _, r in councils.iterrows()}
    wikidata = read_wikidata(raw / "wd_mt.csv", "iso")
    today = dt.date.fromtimestamp((raw / "iso_mt.html").stat().st_mtime).isoformat()
    out: list[dict[str, str]] = []
    for _, r in iso.iterrows():
        code = str(r["Code"]).strip()
        name_en = re.sub(r"\[.*?\]", "", str(r["Subdivision name (en)"])).strip()
        name_mt = re.sub(r"\[.*?\]", "", str(r["Official name (mt)[note 1]"])).strip()
        lc = by_en.get(compact(name_en))
        wd = wikidata.get(code, {})
        url, host, issues = normalize_website(wd.get("site", ""))
        issues += domain_shape_issues("MT", host, name_en, "")
        lat, lng = parse_point(wd.get("coord", ""))
        out.append({
            "country_code": "MT", "official_code": code, "slug": "mt-" + slugify(name_en),
            "name": name_en, "name_local": name_mt, "name_en": name_en,
            "region": str(lc["Region"]) if lc is not None else "",
            "province": str(lc["Island"]) if lc is not None else "",
            "province_code": "", "cadastral_code": "", "nuts3_code": "", "is_capital": "1" if code == "MT-60" else "0",
            "population": str(int(lc["Population (2021 census)"])) if lc is not None else "",
            "area_km2": str(lc["Area (km2)"]) if lc is not None else "",
            "latitude": lat, "longitude": lng,
            "ipa_code": "", "tax_code": "", "head_title": "", "head_name": "",
            "address": "", "postal_code": "", "email": wd.get("email", "").removeprefix("mailto:"), "pec": "",
            "phone": wd.get("phone", ""),
            "website_url": url, "official_domain": host, "domain_issues": issues,
            "coat_of_arms_url": commons_file(wd.get("coa", "")), "flag_url": commons_file(wd.get("flag", "")),
            "facebook_url": "", "twitter_url": "", "youtube_url": "", "linkedin_url": "",
            "wikidata_id": wd.get("item", "").rsplit("/", 1)[-1], "wikipedia_url": "",
            "source": "iso3166-2+wikipedia+wikidata", "source_date": today,
        })
    return out


def check_domain(url: str) -> tuple[str, str, list[str]]:
    """Verifica dal vivo: (status HTTP, URL finale, problemi). Nessun retry: e' una fotografia datata."""
    host = urllib.parse.urlsplit(url).hostname or ""
    try:
        socket.getaddrinfo(host, 443)
    except OSError:
        return "", "", ["dns_unresolved"]
    request = urllib.request.Request(url, headers={"User-Agent": "FixCityDomainCheck/1.0 (+https://fixcity.eu)"})
    try:
        with urllib.request.urlopen(request, timeout=12, context=ssl.create_default_context()) as response:
            final = response.geturl()
            status = str(response.status)
    except urllib.error.HTTPError as error:
        return str(error.code), error.geturl() or "", ["http_error"]
    except urllib.error.URLError as error:
        reason = error.reason
        if isinstance(reason, ssl.SSLError):
            return "", "", ["tls_error"]
        if isinstance(reason, (socket.timeout, TimeoutError)):
            return "", "", ["timeout"]
        return "", "", ["connection_error"]
    except (socket.timeout, TimeoutError):
        return "", "", ["timeout"]
    except Exception:  # noqa: BLE001 - qualunque altro errore di rete e' un errore di connessione
        return "", "", ["connection_error"]
    issues: list[str] = []
    final_host = (urllib.parse.urlsplit(final).hostname or "").removeprefix("www.")
    if final_host and final_host != host.removeprefix("www."):
        issues.append("redirects_to_other_domain")
    if final.startswith("http://"):
        issues.append("served_over_http")
    return status, final, issues


def check_domain_with_retry(url: str) -> tuple[str, str, list[str]]:
    """Un errore di rete transitorio non e' un difetto del Comune: si riprova una volta prima di annotarlo."""
    result = check_domain(url)
    if any(i in ("connection_error", "timeout", "tls_error", "dns_unresolved") for i in result[2]):
        retry = check_domain(url)
        if retry[0]:
            return retry
    return result


def main() -> None:
    parser = argparse.ArgumentParser()
    parser.add_argument("--raw", type=Path, required=True)
    parser.add_argument("--out", type=Path, default=Path(__file__).with_name("cities.csv"))
    parser.add_argument("--check-domains", action="store_true")
    # Oltre ~8 connessioni parallele molti hosting dei Comuni (e i proxy) chiudono la connessione: falsi errori.
    parser.add_argument("--workers", type=int, default=8)
    parser.add_argument("--keep-network-errors", action="store_true", help="tieni connection_error e timeout (solo se misuri dall'Italia)")
    args = parser.parse_args()

    rows = build_italy(args.raw) + build_malta(args.raw)

    domains = Counter(r["official_domain"] for r in rows if r["official_domain"])
    for r in rows:
        if r["official_domain"] and domains[r["official_domain"]] > 1:
            r["domain_issues"].append("shared_domain")

    slugs = Counter(r["slug"] for r in rows)
    for r in rows:
        if slugs[r["slug"]] > 1:
            r["slug"] = f"{r['slug']}-{(r['province_code'] or r['official_code']).lower()}"

    if args.check_domains:
        checked_at = dt.datetime.now(dt.timezone.utc).replace(microsecond=0).isoformat()
        targets = sorted({r["website_url"] for r in rows if r["official_domain"]})
        results: dict[str, tuple[str, str, list[str]]] = {}
        with concurrent.futures.ThreadPoolExecutor(max_workers=args.workers) as pool:
            for url, result in zip(targets, pool.map(check_domain_with_retry, targets)):
                results[url] = result
        for r in rows:
            if r["website_url"] in results:
                status, final, issues = results[r["website_url"]]
                r["domain_http_status"], r["domain_final_url"], r["domain_checked_at"] = status, final, checked_at
                # Reset e timeout dipendono da dove si misura: molti hosting dei Comuni chiudono le connessioni
                # dall'estero (verificato con curl da un server fuori Italia). Nel CSV restano solo gli esiti che
                # non dipendono dal punto di misura; il resto lo misura CheckCityDomainAction dal server di produzione.
                r["domain_issues"] += [i for i in issues if args.keep_network_errors or i not in ("connection_error", "timeout")]

    with args.out.open("w", encoding="utf-8", newline="") as handle:
        writer = csv.DictWriter(handle, fieldnames=COLUMNS, extrasaction="raise")
        writer.writeheader()
        for r in sorted(rows, key=lambda x: (x["country_code"] != "IT", x["official_code"])):
            r["domain_issues"] = "|".join(dict.fromkeys(r["domain_issues"]))
            writer.writerow({c: r.get(c, "") for c in COLUMNS})

    by_country = Counter(r["country_code"] for r in rows)
    print(f"{args.out}: {len(rows)} righe {dict(by_country)}")


if __name__ == "__main__":
    main()
