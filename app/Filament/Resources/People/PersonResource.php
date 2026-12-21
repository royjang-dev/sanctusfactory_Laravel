<?php

namespace App\Filament\Resources\People;

use App\Filament\Resources\People\Pages\ManagePeople;
use App\Models\Person;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class PersonResource extends Resource
{
    protected static ?string $model = Person::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 0;

    protected static ?string $modelLabel = 'person';

    protected static ?string $pluralModelLabel = 'people';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')->required(),
                Select::make('status')->options(Person::STATUSES)->required()->default('member'),
                TextInput::make('group')->label('Group heading')
                    ->datalist(fn () => Person::whereNotNull('group')->distinct()->orderBy('group')->pluck('group')->all())
                    ->helperText('e.g. Ph.D Course, MS Course, Postdoctoral Researcher'),
                TextInput::make('note')->helperText('e.g. Lab Leader, Ph.D. (2024), 2014.7.1 ~ 2014.8.31'),
                FileUpload::make('photo')->disk('uploads')->directory('people')->image()->avatar()->visibility('public'),
                TextInput::make('email')->email(),
                TextInput::make('homepage')->url(),
                TextInput::make('research_interest'),
                TextInput::make('thesis'),
                TextInput::make('affiliation')->label('Current position / affiliation'),
                TextInput::make('sort_order')->numeric()->default(0)->helperText('Higher numbers are shown first'),
                Toggle::make('is_visible')->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order', 'desc')
            ->columns([
                ImageColumn::make('photo')->disk('uploads')->circular(),
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('status')->formatStateUsing(fn ($state) => Person::STATUSES[$state] ?? $state)->badge(),
                TextColumn::make('group')->sortable(),
                TextColumn::make('note')->toggleable(),
                TextColumn::make('email')->toggleable(),
                TextColumn::make('sort_order')->sortable(),
                IconColumn::make('is_visible')->boolean(),
            ])
            ->filters([
                SelectFilter::make('status')->options(Person::STATUSES),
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
            'index' => ManagePeople::route('/'),
        ];
    }
}
