<?php

namespace App\Filament\Resources\ResearchArticles\Pages;

use App\Filament\Resources\ResearchArticles\ResearchArticleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageResearchArticles extends ManageRecords
{
    protected static string $resource = ResearchArticleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
