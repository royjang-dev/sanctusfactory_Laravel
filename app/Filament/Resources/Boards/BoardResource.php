<?php

namespace App\Filament\Resources\Boards;

use App\Filament\Resources\Boards\Pages\ManageBoards;
use App\Models\Board;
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

class BoardResource extends Resource
{
    protected static ?string $model = Board::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedQueueList;

    protected static string|UnitEnum|null $navigationGroup = 'Boards';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'board';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('slug')->required()->unique(ignoreRecord: true),
                TextInput::make('name')->required(),
                Select::make('skin')->options(['uaim_papers' => 'Papers', 'uaim_media' => 'Media', 'uaim_basic' => 'Basic list', 'uaim_gallery' => 'Gallery', 'uaim_youtube' => 'YouTube', 'publications1' => 'Publications']),
                TagsInput::make('categories'),
                Select::make('read_role')->options(['guest' => 'Everyone', 'member' => 'Lab members', 'admin' => 'Admins only'])->required(),
                Select::make('write_role')->options(['guest' => 'Everyone', 'member' => 'Lab members', 'admin' => 'Admins only'])->required(),
                TextInput::make('per_page')->numeric()->default(15),
                TextInput::make('sort_order')->numeric()->default(0),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('name')->searchable(),
                TextColumn::make('slug'),
                TextColumn::make('skin'),
                TextColumn::make('posts_count')->counts('posts')->label('Posts'),
                TextColumn::make('read_role'),
                TextColumn::make('write_role'),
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
            'index' => ManageBoards::route('/'),
        ];
    }
}
