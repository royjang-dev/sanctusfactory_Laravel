<?php

namespace App\Filament\Resources\ResearchAreas;

use App\Filament\Resources\ResearchAreas\Pages\ManageResearchAreas;
use App\Models\ResearchArea;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class ResearchAreaResource extends Resource
{
    protected static ?string $model = ResearchArea::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBeaker;

    protected static string|UnitEnum|null $navigationGroup = 'Research';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'research area';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('title')->required(),
                TextInput::make('sort_order')->numeric()->default(0),
                FileUpload::make('thumbnail')->label('Thumbnail')->disk('uploads')->directory('common')->image()->visibility('public'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order', 'desc')
            ->columns([
                ImageColumn::make('thumbnail')->disk('uploads'),
                TextColumn::make('title')->searchable(),
                TextColumn::make('topics_count')->counts('topics')->label('Topics'),
                TextColumn::make('sort_order')->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageResearchAreas::route('/'),
        ];
    }
}
