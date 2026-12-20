<?php

namespace App\Filament\Resources\Greetings;

use App\Filament\Resources\Greetings\Pages\ManageGreetings;
use App\Models\Greeting;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class GreetingResource extends Resource
{
    protected static ?int $navigationSort = 5;

    protected static ?string $model = Greeting::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftEllipsis;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('birthday_id')
                    ->label('Recipient')
                    ->relationship('birthday', 'name')
                    ->required()
                    ->searchable()
                    ->preload(),
                Toggle::make('sent')
                    ->label('Already sent')
                    ->helperText('For tracking only. No message will be sent.'),
                Textarea::make('message')
                    ->required()
                    ->maxLength(2000)
                    ->rows(4)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('birthday.name')
                    ->label('Recipient')
                    ->searchable(),
                TextColumn::make('birthday.birth_date')
                    ->label('Birthday')
                    ->date('F j'),
                TextColumn::make('message')->limit(50)->searchable(),
                IconColumn::make('sent')->boolean(),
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
            'index' => ManageGreetings::route('/'),
        ];
    }
}
