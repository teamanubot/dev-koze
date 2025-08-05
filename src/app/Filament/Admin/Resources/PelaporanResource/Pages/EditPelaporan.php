<?php

namespace App\Filament\Admin\Resources\PelaporanResource\Pages;

use App\Filament\Admin\Resources\PelaporanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPelaporan extends EditRecord
{
    protected static string $resource = PelaporanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
