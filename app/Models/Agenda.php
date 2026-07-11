<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    protected $fillable = ['title', 'description', 'event_date', 'time', 'location', 'category'];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
        ];
    }
}
