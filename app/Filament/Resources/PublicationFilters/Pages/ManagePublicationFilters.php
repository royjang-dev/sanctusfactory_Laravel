<?php

namespace App\Filament\Resources\PublicationFilters\Pages;

use App\Filament\Resources\PublicationFilters\PublicationFilterResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManagePublicationFilters extends ManageRecords
{
    protected static string $resource = PublicationFilterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
