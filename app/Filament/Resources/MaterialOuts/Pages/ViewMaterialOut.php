<?php

namespace App\Filament\Resources\MaterialOuts\Pages;

use App\Filament\Resources\MaterialOuts\MaterialOutResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewMaterialOut extends ViewRecord
{
    protected static string $resource = MaterialOutResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
