<?php

namespace App\Filament\Resources\Issues\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class WorkLogsRelationManager extends RelationManager
{
    protected static string $relationship = 'workLogs';
    public function canCreate(): bool
    {
        return auth()->user()->id === $this->ownerRecord->assignee_id;
    }

    public function canEdit(Model $record): bool
    {
        return $record->user_id === auth()->id();
    }


    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('work_date')
                    ->required(),

                TextInput::make('hours')
                    ->numeric()
                    ->minValue(0.25)
                    ->step(0.25)
                    ->required(),

                Textarea::make('note')
                    ->columnSpanFull(),

            ]);
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id(); 
        return $data;
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')->label('Engineer'),
                TextColumn::make('work_date')->date(),
                TextColumn::make('hours'),
                TextColumn::make('note')->limit(30),
            ])
            ->headerActions([
                CreateAction::make()
                    ->mutateFormDataUsing(function (array $data): array {
                        $data['user_id'] = auth()->id();
                        return $data;
                    }),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

}
