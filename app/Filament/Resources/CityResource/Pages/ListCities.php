<?php

declare(strict_types=1);

namespace Modules\Fixcity\Filament\Resources\CityResource\Pages;

use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Storage;
use Modules\Fixcity\Actions\City\ImportCitiesFromFileAction;
use Modules\Fixcity\Actions\City\ReadCityRowsFromFileAction;
use Modules\Fixcity\Filament\Resources\CityResource;
use Modules\Xot\Filament\Resources\Pages\XotBaseListRecords;
use Webmozart\Assert\Assert;

/**
 * Elenco enti con import del catalogo da CSV, XLSX, ODS o XLS (stesse colonne di database/data/cities/cities.csv).
 *
 * @see ../../../../../docs/contracts/city-catalog.md
 */
class ListCities extends XotBaseListRecords
{
    protected static string $resource = CityResource::class;

    public const string IMPORT_DISK = 'local';

    public const string IMPORT_DIRECTORY = 'imports/cities';

    /**
     * @return array<string, Action>
     */
    #[\Override]
    protected function getHeaderActions(): array
    {
        return [
            'import' => Action::make('import')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('primary')
                ->authorize(static fn (): bool => CityResource::canCreate())
                ->schema([
                    FileUpload::make('file')
                        ->disk(self::IMPORT_DISK)
                        ->directory(self::IMPORT_DIRECTORY)
                        ->preserveFilenames()
                        ->maxSize(20480)
                        ->required(),
                ])
                ->action(function (array $data): void {
                    $relative = $data['file'] ?? null;
                    Assert::string($relative);
                    $this->import($relative);
                }),
            'create' => CreateAction::make(),
        ];
    }

    private function import(string $relative): void
    {
        $disk = Storage::disk(self::IMPORT_DISK);
        $extension = strtolower(pathinfo($relative, PATHINFO_EXTENSION));
        try {
            if (! \in_array($extension, ReadCityRowsFromFileAction::EXTENSIONS, true)) {
                throw new \InvalidArgumentException(__('fixcity::city.actions.import.invalid_format', [
                    'formats' => implode(', ', ReadCityRowsFromFileAction::EXTENSIONS),
                ]));
            }
            $result = app(ImportCitiesFromFileAction::class)->execute($disk->path($relative), $extension);
        } catch (\Throwable $exception) {
            Notification::make()->danger()
                ->title(__('fixcity::city.actions.import.failed'))
                ->body($exception->getMessage())
                ->send();

            return;
        } finally {
            $disk->delete($relative);
        }

        $notification = Notification::make()
            ->title(__('fixcity::city.actions.import.done'))
            ->body(__('fixcity::city.actions.import.summary', [
                'created' => $result->created,
                'updated' => $result->updated,
                'skipped' => $result->skipped,
            ]).($result->errors === [] ? '' : "\n".implode("\n", \array_slice($result->errors, 0, 5))));
        ($result->skipped > 0 ? $notification->warning() : $notification->success())->persistent()->send();
    }
}
