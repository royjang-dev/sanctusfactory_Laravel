<?php

namespace App\Filament\Resources\PublicationFilters;

use App\Filament\Resources\PublicationFilters\Pages\ManagePublicationFilters;
use App\Models\PublicationFilter;
use BackedEnum;
use UnitEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\CodeEditor;
use Filament\Forms\Components\CodeEditor\Enums\Language;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PublicationFilterResource extends Resource
{
    protected static ?string $model = PublicationFilter::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFunnel;

    protected static string|UnitEnum|null $navigationGroup = 'Publications';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'filter chip';

    protected static ?string $recordTitleAttribute = 'label';

    protected static ?string $navigationLabel = 'Filter chips';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('label')->required()->helperText('Chip text shown above the publication list.'),
                TextInput::make('sort_order')->numeric()->default(0),
                TagsInput::make('matching_tags')->columnSpanFull()->helperText('Publications with any of these tags are shown when the chip is clicked.'),
                ColorPicker::make('background_color'),
                ColorPicker::make('text_color'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('label')->searchable(),
                TextColumn::make('matching_tags')->badge(),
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
            'index' => ManagePublicationFilters::route('/'),
        ];
    }
}
