<?php

namespace App\Filament\Resources\Leagues\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class LeagueForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Select::make('region')
                ->options([
                    'English' => 'English',
                    'Spain' => 'Spain',
                    'Italy' => 'Italy',
                    'France' => 'France',
                    'Germany' => 'Germany',
                ])
                ->required()
                ->native(false)
                ->searchable()
            ]);
    }
}
