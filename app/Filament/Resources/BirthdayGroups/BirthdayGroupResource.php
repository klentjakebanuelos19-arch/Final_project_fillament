<?php

namespace App\Filament\Resources\BirthdayGroups;

use App\Filament\Resources\BirthdayGroups\Pages\ManageBirthdayGroups;
use App\Models\BirthdayGroup;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BirthdayGroupResource extends Resource
{
    protected static ?int $navigationSort = 4;

    protected static ?string $model = BirthdayGroup::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                Textarea::make('description')->maxLength(500)->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('description')->limit(40)->placeholder('-'),
                TextColumn::make('birthdays_count')
                    ->counts('birthdays')
                    ->label('Birthdays')
                    ->sortable(),
                TextColumn::make('created_at')->date()->sortable(),
                TextColumn::make('updated_at')->date()->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageBirthdayGroups::route('/'),
        ];
    }
}
