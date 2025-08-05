<?php

namespace App\Filament\Admin\Resources\PenghuniResource\Pages;

use App\Filament\Admin\Resources\PenghuniResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPenghunis extends ListRecords
{
    protected static string $resource = PenghuniResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
