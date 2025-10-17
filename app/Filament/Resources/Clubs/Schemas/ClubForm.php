<?php

namespace App\Filament\Resources\Clubs\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use App\Models\League;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Toggle;
use Filament\Support\RawJs;

class ClubForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('league_id')
                    ->label('League')
                    // ->relationship('league', 'name')
                    ->options(League::query()->pluck('name', 'id'))
                    ->native(false)
                    ->searchable()
                    ->required(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('valuation')
                    ->label('Club Valuation')
                    ->prefix('€')
                    ->mask(RawJs::make('$money($input)'))
                    ->stripCharacters(',')
                    ->numeric(),
                Repeater::make('titles')
                    ->label('Titles Won')
                    ->relationship('club_titles')
                    ->schema([
                        Select::make('title_id')
                            ->label('Title')
                            ->relationship('title', 'name')
                            ->native(false)
                            ->required(),
                        TextInput::make('winning_year')
                            ->numeric()
                            ->numeric()
                            ->minValue(1800)
                            ->maxValue(date('Y'))
                            ->required(),
                    ])
                    ->defaultItems(0)
                    ->columns(2),

            ]);
    }
}
