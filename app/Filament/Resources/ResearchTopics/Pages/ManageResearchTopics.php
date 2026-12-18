<?php

namespace App\Filament\Resources\ResearchTopics\Pages;

use App\Filament\Resources\ResearchTopics\ResearchTopicResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageResearchTopics extends ManageRecords
{
    protected static string $resource = ResearchTopicResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
