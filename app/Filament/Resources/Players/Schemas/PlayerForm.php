<?php

namespace App\Filament\Resources\Players\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use App\Models\Club;
use Filament\Support\RawJs;

class PlayerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('club_id')
                    ->label('Club')
                    ->options(Club::query()->pluck('name', 'id'))
                    ->searchable()
                    ->native(false),
                TextInput::make('name')
                    ->required(),
                Select::make('position')
                    ->options([
                    'Goalkeeper' => 'Goalkeeper',
                    'Defender' => 'Defender',
                    'Midfielder' => 'Midfielder',
                    'Forward' => 'Forward',
                    ])
                    ->native(false)
                    ->required(),
                Select::make('nationality')
                    ->options([
                        'English' => 'English',
                        'Spanish' => 'Spanish',
                        'French' => 'French',
                        'German' => 'German',
                        'Italian' => 'Italian',
                        'Portuguese' => 'Portuguese',
                        'Dutch' => 'Dutch',
                        'Belgian' => 'Belgian',
                    ])
                    ->searchable()
                    ->required(),
                TextInput::make('age')
                    ->numeric()
                    ->minValue(1)
                    ->required(),
                Select::make('strongest_foot')
                    ->options(['Right' => 'Right', 'Left' => 'Left'])
                    ->native(false)
                    ->required(),
                TextInput::make('market_value')
                    ->prefix('€')
                    ->mask(RawJs::make('$money($input)'))
                    ->stripCharacters(',')
                    ->numeric(),
            ]);
    }
}
