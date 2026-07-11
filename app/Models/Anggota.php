<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    protected $fillable = ['name', 'position', 'photo', 'bio', 'is_active', 'sort_order'];

    protected function casts(): array
    {
        return [
            'is_active' => 'bool',
        ];
    }
}
