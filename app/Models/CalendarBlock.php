<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalendarBlock extends Model
{
    protected $fillable = ['source', 'starts_on', 'ends_on'];

    protected function casts(): array
    {
        return ['starts_on' => 'date', 'ends_on' => 'date'];
    }
}
