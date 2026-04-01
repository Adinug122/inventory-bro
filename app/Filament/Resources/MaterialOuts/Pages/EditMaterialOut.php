<?php

namespace App\Filament\Resources\MaterialOuts\Pages;

use App\Filament\Resources\MaterialOuts\MaterialOutResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditMaterialOut extends EditRecord
{
    protected static string $resource = MaterialOutResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
