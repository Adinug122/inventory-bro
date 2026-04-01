<?php

namespace App\Filament\Resources\MaterialOuts\Pages;

use App\Filament\Resources\MaterialOuts\MaterialOutResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMaterialOuts extends ListRecords
{
    protected static string $resource = MaterialOutResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
