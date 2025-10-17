<?php

namespace App\Filament\Resources\Clubs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\Summarizers\Count;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Contracts\Database\Query\Builder;

class ClubsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('league.name')
                    ->label('League')
                    ->sortable(),
                TextColumn::make('valuation')
                    ->numeric()
                    ->money('EUR')
                    ->sortable(),
                TextColumn::make('ucl_titles')
                    ->label('UCL titles')
                    ->getStateUsing(fn ($record) => $record->titles()
                        ->where('name', 'UEFA Champions League')
                        ->count()
                    )
                    ->sortable(),
                TextColumn::make('cwc_titles')
                    ->label('CWC titles')
                    ->getStateUsing(fn ($record) => $record->titles()
                        ->where('name', 'Club World Cup')
                        ->count()
                    )
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
}
