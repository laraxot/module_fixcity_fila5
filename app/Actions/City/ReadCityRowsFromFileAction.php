<?php

declare(strict_types=1);

namespace Modules\Fixcity\Actions\City;

use Generator;
use InvalidArgumentException;
use OpenSpout\Reader\CSV\Options as CsvOptions;
use OpenSpout\Reader\CSV\Reader as CsvReader;
use OpenSpout\Reader\ODS\Reader as OdsReader;
use OpenSpout\Reader\XLSX\Reader as XlsxReader;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Spatie\QueueableAction\QueueableAction;

use function Safe\fclose;
use function Safe\fopen;
use function Safe\preg_replace;

/**
 * Legge un foglio (CSV, XLSX, ODS, XLS) riga per riga come mappa intestazione => valore.
 *
 * CSV, XLSX e ODS in streaming con OpenSpout (gia' usato dagli export di Filament); il vecchio XLS binario solo con
 * PhpSpreadsheet, che lo carica in memoria. Le intestazioni sono normalizzate (minuscole, `_` al posto di spazi e
 * trattini, senza BOM) cosi' un file riesportato da Excel resta leggibile. Per il CSV il separatore (`,` o `;`)
 * si deduce dalla prima riga.
 *
 * @see ../../../docs/contracts/city-catalog.md
 */
class ReadCityRowsFromFileAction
{
    use QueueableAction;

    /** @var list<string> */
    public const array EXTENSIONS = ['csv', 'txt', 'xlsx', 'ods', 'xls'];

    /**
     * @return Generator<int, array<string, string>> numero di riga del file (1 = intestazione) => valori
     */
    public function execute(string $path, ?string $extension = null): Generator
    {
        if (! is_file($path) || ! is_readable($path)) {
            throw new InvalidArgumentException("File non leggibile: {$path}");
        }

        $extension = strtolower($extension ?? pathinfo($path, PATHINFO_EXTENSION));
        if (! \in_array($extension, self::EXTENSIONS, true)) {
            throw new InvalidArgumentException("Formato non supportato: .{$extension} (ammessi: ".implode(', ', self::EXTENSIONS).')');
        }

        $rows = $extension === 'xls' ? $this->readXls($path) : $this->readWithOpenSpout($path, $extension);

        $header = null;
        foreach ($rows as $line => $cells) {
            if ($header === null) {
                $header = array_map($this->normalizeHeader(...), $cells);

                continue;
            }
            if (implode('', $cells) === '') {
                continue;
            }
            $row = [];
            foreach ($header as $index => $key) {
                if ($key !== '') {
                    $row[$key] = trim($cells[$index] ?? '');
                }
            }

            yield $line => $row;
        }
    }

    /**
     * @return Generator<int, list<string>>
     */
    private function readWithOpenSpout(string $path, string $extension): Generator
    {
        $reader = match ($extension) {
            'xlsx' => new XlsxReader,
            'ods' => new OdsReader,
            default => $this->csvReader($path),
        };
        $reader->open($path);
        try {
            foreach ($reader->getSheetIterator() as $sheet) {
                $line = 0;
                foreach ($sheet->getRowIterator() as $row) {
                    $line++;

                    yield $line => array_map($this->cellToString(...), $row->toArray());
                }

                break; // Solo il primo foglio: il catalogo e' una tabella sola.
            }
        } finally {
            $reader->close();
        }
    }

    private function csvReader(string $path): CsvReader
    {
        $options = new CsvOptions;
        $handle = fopen($path, 'rb');
        $firstLine = (string) fgets($handle);
        fclose($handle);
        $options->FIELD_DELIMITER = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';

        return new CsvReader($options);
    }

    /**
     * @return Generator<int, list<string>>
     */
    private function readXls(string $path): Generator
    {
        $sheet = IOFactory::createReader('Xls')->setReadDataOnly(true)->load($path)->getActiveSheet();
        $line = 0;
        foreach ($sheet->getRowIterator() as $row) {
            $line++;
            $cells = [];
            foreach ($row->getCellIterator() as $cell) {
                $cells[] = $cell->getFormattedValue();
            }

            yield $line => $cells;
        }
    }

    /**
     * Le celle arrivano come scalari, date o durate (OpenSpout e PhpSpreadsheet in sola lettura dati).
     */
    private function cellToString(string|int|float|bool|\DateTimeInterface|\DateInterval|null $value): string
    {
        return match (true) {
            $value === null => '',
            $value instanceof \DateTimeInterface => $value->format('Y-m-d'),
            $value instanceof \DateInterval => '',
            \is_bool($value) => $value ? '1' : '0',
            default => (string) $value,
        };
    }

    private function normalizeHeader(string $header): string
    {
        $header = strtolower(trim(str_replace("\u{FEFF}", '', $header)));

        return (string) preg_replace('/[\s\-]+/', '_', $header);
    }
}
