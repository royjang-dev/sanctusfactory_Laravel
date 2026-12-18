<?php

namespace App\Filament\Resources\Publications;

use App\Filament\Resources\Publications\Pages\ManagePublications;
use App\Models\Publication;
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

class PublicationResource extends Resource
{
    protected static ?string $model = Publication::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static string|UnitEnum|null $navigationGroup = 'Publications';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'publication';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('type')->options(Publication::TYPES)->required()->live(),
                Select::make('section')->options(Publication::SECTIONS)
                    ->helperText('International conferences only: which list the paper appears in.')
                    ->visible(fn ($get) => $get('type') === 'international_conference'),
                Textarea::make('title')->required()->rows(2)->columnSpanFull(),
                Textarea::make('authors')->rows(2)->columnSpanFull(),
                TextInput::make('year')->maxLength(4),
                TextInput::make('sort_order')->numeric()->default(0)->helperText('Higher numbers are shown first.'),
                Section::make('Links')->columns(2)->columnSpanFull()->schema([
                    FileUpload::make('pdf_file')->label('PDF file')->disk('uploads')->directory('publications')->acceptedFileTypes(['application/pdf'])->visibility('public'),
                    TextInput::make('pdf_url')->label('PDF link'),
                    TextInput::make('github_url')->label('GitHub'),
                    TextInput::make('slides_url')->label('Slides'),
                    TextInput::make('dataset_url')->label('Dataset'),
                    TextInput::make('youtube_url')->label('YouTube'),
                    TextInput::make('openreview_url')->label('OpenReview'),
                    TextInput::make('project_url')->label('Project page'),
                ]),
                Repeater::make('tags')->relationship()->orderColumn('position')->columnSpanFull()->columns(3)->maxItems(5)
                    ->label('Tags (chips shown next to the title)')
                    ->schema([
                        TextInput::make('label')->required(),
                        ColorPicker::make('background_color')->label('Background'),
                        ColorPicker::make('text_color')->label('Text color'),
                    ]),
                Toggle::make('is_visible')->label('Visible on site')->default(true),
                DateTimePicker::make('published_at'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order', 'desc')
            ->columns([
                TextColumn::make('title')->searchable()->wrap()->limit(120),
                TextColumn::make('authors')->searchable()->limit(60)->toggleable(),
                TextColumn::make('type')->formatStateUsing(fn ($state) => Publication::TYPES[$state] ?? $state)->badge(),
                TextColumn::make('section')->formatStateUsing(fn ($state) => Publication::SECTIONS[$state] ?? $state)->toggleable(),
                TextColumn::make('tags.label')->badge()->toggleable(),
                TextColumn::make('year')->sortable(),
                TextColumn::make('sort_order')->label('Order')->sortable(),
                IconColumn::make('is_visible')->boolean()->label('Visible'),
            ])
            ->filters([
                SelectFilter::make('type')->options(Publication::TYPES),
                SelectFilter::make('section')->options(Publication::SECTIONS),
                SelectFilter::make('year')->options(fn () => Publication::query()->whereNotNull('year')->distinct()->orderByDesc('year')->pluck('year', 'year')->all()),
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
            'index' => ManagePublications::route('/'),
        ];
    }
}
