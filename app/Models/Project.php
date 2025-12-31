<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'name',
        'manager_id',
        'start_date',
        'end_date',
        'status',
    ];
    public function engineers()
    {
        return $this->belongsToMany(User::class)
            ->whereHas('roles', function ($q) {
                $q->where('name', 'engineer');
            });
    }


    public function user() {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function issue() {
        return $this->belongsToMany(Issue::class);
    }
}

