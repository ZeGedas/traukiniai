<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $table = 'schedules';

    public $timestamps = false; // tavo DB neturi created_at ir updated_at

    protected $fillable = [
        'season',
        'start_date',
        'end_date',
    ];

    /**
     * Vienas tvarkaraštis turi daug reisų
     */
    public function routes()
    {
        return $this->hasMany(Route::class, 'schedule_id');
    }
}
