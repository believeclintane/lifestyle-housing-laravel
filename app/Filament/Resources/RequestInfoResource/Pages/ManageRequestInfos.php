<?php

namespace App\Filament\Resources\RequestInfoResource\Pages;

use App\Filament\Resources\RequestInfoResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageRequestInfos extends ManageRecords
{
    protected static string $resource = RequestInfoResource::class;

    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
