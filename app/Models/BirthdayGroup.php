<?php

namespace App\Models;

use Database\Factories\BirthdayGroupFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BirthdayGroup extends Model
{
    /** @use HasFactory<BirthdayGroupFactory> */
    use HasFactory;

    protected $fillable = ['name', 'description'];

    public function birthdays(): HasMany
    {
        return $this->hasMany(Birthday::class);
    }
}
