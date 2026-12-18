<?php

namespace App\Filament\Resources\Posts;

use App\Filament\Resources\Posts\Pages\ManagePosts;
use App\Models\Post;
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

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;

    protected static string|UnitEnum|null $navigationGroup = 'Boards';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'post';

    protected static ?string $recordTitleAttribute = 'title';

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()->whereNull('parent_id');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('board_id')->relationship('board', 'name')->required()->live(),
                Select::make('category')->options(fn ($get) => collect(\App\Models\Board::find($get('board_id'))?->categories ?? [])->mapWithKeys(fn ($c) => [$c => $c])->all()),
                TextInput::make('title')->required()->columnSpanFull(),
                TextInput::make('author_name'),
                DateTimePicker::make('published_at')->default(now()),
                TextInput::make('link1')->label('Link 1'),
                TextInput::make('link2')->label('Link 2'),
                CodeEditor::make('content')->label('Content (HTML)')->language(Language::Html)->columnSpanFull(),
                Repeater::make('attachments')->relationship()->orderColumn('sort_order')
                    // Keep the stored file if the upload field comes back empty (e.g. file not copied to this server yet).
                    ->mutateRelationshipDataBeforeSaveUsing(fn (array $data, $record) => array_merge($data, [
                        'path' => filled($data['path'] ?? null) ? $data['path'] : $record->path,
                        'original_name' => filled($data['original_name'] ?? null) ? $data['original_name'] : $record->original_name,
                    ]))->columnSpanFull()->columns(2)
                    ->schema([
                        FileUpload::make('path')->label('File')->disk('uploads')->directory(fn ($get) => 'file/'.(\App\Models\Board::find($get('../../board_id'))?->slug ?? 'misc'))
                            ->storeFileNamesIn('original_name')->visibility('public')
                            ->required(fn ($record) => $record === null),
                        TextInput::make('original_name')->label('File name'),
                    ]),
                KeyValue::make('extra')->label('Extra fields (e.g. wr_1 = project period)')->columnSpanFull(),
                Toggle::make('is_notice')->label('Pinned notice'),
                Toggle::make('is_featured')->label('Show on home page'),
                Toggle::make('is_secret')->label('Members only'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                TextColumn::make('title')->searchable()->wrap()->limit(100),
                TextColumn::make('board.name')->badge(),
                TextColumn::make('category')->toggleable(),
                TextColumn::make('attachments_count')->counts('attachments')->label('Files'),
                TextColumn::make('views')->sortable()->toggleable(),
                TextColumn::make('published_at')->dateTime('Y-m-d')->sortable(),
                IconColumn::make('is_featured')->boolean()->label('Home'),
            ])
            ->filters([
                SelectFilter::make('board_id')->relationship('board', 'name')->label('Board'),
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
            'index' => ManagePosts::route('/'),
        ];
    }
}
