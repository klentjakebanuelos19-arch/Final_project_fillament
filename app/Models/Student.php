<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = [
        'id_number',
        'name',
        'gender',
        'year_level',
        'course',
    ];

    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class);
    }

    protected $casts = [
        'course' => 'array',
    ];
}
