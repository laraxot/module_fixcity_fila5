<?php

declare(strict_types=1);

namespace Modules\Fixcity\Datas;

/**
 * Esito di un import del catalogo enti: quante righe nuove, aggiornate e scartate, e perche'.
 *
 * @see ../../docs/contracts/city-catalog.md
 */
final readonly class CityImportResult
{
    /**
     * @param  list<string>  $errors  una voce per riga scartata: "riga N: motivo"
     */
    public function __construct(
        public int $created = 0,
        public int $updated = 0,
        public int $skipped = 0,
        public array $errors = [],
    ) {}

    public function total(): int
    {
        return $this->created + $this->updated;
    }
}
