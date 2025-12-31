<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Issue extends Model
{

    protected $fillable = [
        'project_id',
        'title',
        'description',
        'type',        // bug / improvement
        'status',      // open / in_progress / done
        'priority',    // 1 - 5
        'assignee_id', // engineer
    ];
    public function workLogs() {
        return $this->hasMany(WorkLog::class);
    }

    public function totalHours() {
        return $this->workLogs()->sum('hours');
    }

    public function project() {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

}
