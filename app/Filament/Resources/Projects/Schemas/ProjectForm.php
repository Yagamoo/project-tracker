<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->required(),
                Select::make('manager_id')
                    ->relationship('user', 'name')
                    ->required()
                    ->visible(fn () => auth()->user()->hasRole('manager')),
                DatePicker::make('start_date')->required(),
                DatePicker::make('end_date'),
                Select::make('engineers')
                    ->multiple()
                    ->relationship('engineers', 'name')
                    ->preload()
                    ->visible(fn () => auth()->user()->hasRole('manager')),
                Select::make('status')
                ->options([
                    'not_started' => 'Not Started',
                    'in_progress' => 'In Progress',
                    'finished' => 'Finished',
                ])
                ->required()
            ]);
    }
}
