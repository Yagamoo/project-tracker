<?php

namespace App\Filament\Resources\Issues\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class IssueForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('project_id')
                    ->relationship('project', 'name')
                    ->columnSpanFull()
                    ->required()
                    ->reactive(),

                TextInput::make('title')
                    ->required(),
                Textarea::make('description')
                    ->required(),
                Select::make('type')
                    ->options([
                        'bug' => 'Bug',
                        'improvement' => 'Improvement',
                    ])
                    ->required(),

                Select::make('status')
                    ->options([
                        'open' => 'Open',
                        'in_progress' => 'In Progress',
                        'done' => 'Done',
                    ])
                    ->required(),

                TextInput::make('priority')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(5)
                    ->required(),

                Select::make('assignee_id')
                    ->relationship(
                        name: 'assignee',
                        titleAttribute: 'name',
                        modifyQueryUsing: function ($query, callable $get) {
                            $projectId = $get('project_id');

                            return $query
                                ->whereHas('roles', fn ($q) =>
                                    $q->where('name', 'engineer')
                                )
                                ->when(
                                    $projectId,
                                    fn ($q) =>
                                        $q->whereHas('projects', fn ($q2) =>
                                            $q2->where('projects.id', $projectId)
                                        )
                                );
                        }
                    )
                    ->required()
                    ->visible(fn () => auth()->user()->hasRole('manager'))

            ]);
    }
}
