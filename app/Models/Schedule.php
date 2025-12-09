<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $table = 'schedules';

    public $timestamps = false;

    protected $fillable = [
        'season',
        'start_date',
        'end_date',
    ];

    public function routes()
    {
        return $this->hasMany(Route::class, 'schedule_id');
    }
}
