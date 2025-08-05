<?php

namespace App\Filament\Admin\Resources\PenghuniResource\Pages;

use App\Filament\Admin\Resources\PenghuniResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPenghuni extends EditRecord
{
    protected static string $resource = PenghuniResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
