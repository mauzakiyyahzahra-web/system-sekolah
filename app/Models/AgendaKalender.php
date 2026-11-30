<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgendaKalender extends Model
{
    protected $table = 'calendar_events';

    protected $fillable = ['title', 'description', 'starts_on', 'ends_on', 'category'];

    protected function casts(): array
    {
        return ['starts_on' => 'date', 'ends_on' => 'date'];
    }
}
