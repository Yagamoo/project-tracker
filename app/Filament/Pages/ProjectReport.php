<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Filament\Tables;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use App\Models\Project;
use App\Models\Issue;
use App\Models\WorkLog;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;

class ProjectReport extends Page implements
    HasForms, HasTable
{
    use InteractsWithForms;
    use InteractsWithTable;

    protected static ?string $navigationLabel = 'Project Report';
    protected static ?string $title = 'Project Report';

    protected string $view = 'filament.pages.project-report';

    public ?int $project_id = null;

    public function mount(): void
    {
        $this->form->fill();
    }

    protected function getFormSchema(): array
    {
        return [
            Select::make('project_id')
                ->label('Project')
                ->options($this->getProjectOptions())
                ->reactive()
                ->afterStateUpdated(fn () => $this->resetTable())
                ->required(),
        ];
    }

    protected function getProjectOptions(): array
    {
        $user = auth()->user();

        return $user->hasRole('manager')
            ? Project::pluck('name', 'id')->toArray()
            : Project::whereHas('engineers', fn ($q) =>
                $q->where('users.id', $user->id)
            )->pluck('name', 'id')->toArray();
    }

    protected function getTableQuery(): Builder
    {
        return Issue::query()
            ->with('assignee')
            ->withSum('workLogs as total_hours', 'hours')
            ->when(
                $this->project_id,
                fn ($q) => $q->where('project_id', $this->project_id)
            );
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('title')
                ->label('Issue')
                ->searchable(),
            TextColumn::make('description')
                ->label('Description')
                ->searchable(),

            TextColumn::make('assignee.name')
                ->label('Engineer')
                ->default('-'),

            TextColumn::make('type')
                ->badge(),

            TextColumn::make('status')
                ->badge(),

            TextColumn::make('total_hours')
                ->label('Total Hours')
                ->numeric(2),
        ];
    }

    public static function canAccess(): bool
    {
        return auth()->user()->hasAnyRole(['manager', 'engineer']);
    }
}