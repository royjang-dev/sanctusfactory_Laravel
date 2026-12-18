<?php

namespace App\Filament\Resources\ContentBlocks;

use App\Filament\Resources\ContentBlocks\Pages\ManageContentBlocks;
use App\Models\ContentBlock;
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

class ContentBlockResource extends Resource
{
    protected static ?string $model = ContentBlock::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'card';

    protected static ?string $recordTitleAttribute = 'title';

    protected static ?string $navigationLabel = 'Cards & galleries';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('collection')->options(ContentBlock::COLLECTIONS)->required(),
                TextInput::make('title'),
                TextInput::make('subtitle1'),
                TextInput::make('subtitle2'),
                TextInput::make('subtitle3'),
                TextInput::make('link'),
                TextInput::make('type'),
                TextInput::make('sort_order')->numeric()->default(0),
                FileUpload::make('image')->label('Image')->disk('uploads')->directory('content_img')->image()->visibility('public'),
                Toggle::make('is_visible')->default(true),
                Textarea::make('content')->rows(4)->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                ImageColumn::make('image')->disk('uploads'),
                TextColumn::make('title')->searchable(),
                TextColumn::make('collection')->formatStateUsing(fn ($state) => ContentBlock::COLLECTIONS[$state] ?? $state)->badge(),
                TextColumn::make('link')->limit(40)->toggleable(),
                TextColumn::make('sort_order')->sortable(),
                IconColumn::make('is_visible')->boolean(),
            ])
            ->filters([
                SelectFilter::make('collection')->options(ContentBlock::COLLECTIONS),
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
            'index' => ManageContentBlocks::route('/'),
        ];
    }
}
