<?php

namespace App\Filament\Resources\DataPemulihanBencanaResource\Pages;

use App\Filament\Resources\DataPemulihanBencanaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDataPemulihanBencana extends EditRecord
{
    protected static string $resource = DataPemulihanBencanaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
