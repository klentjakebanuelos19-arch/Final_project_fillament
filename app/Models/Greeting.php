<?php

namespace App\Models;

use Database\Factories\GreetingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Greeting extends Model
{
    /** @use HasFactory<GreetingFactory> */
    use HasFactory;

    protected $fillable = ['birthday_id', 'message', 'sent'];

    public function birthday(): BelongsTo
    {
        return $this->belongsTo(Birthday::class);
    }

    protected function casts(): array
    {
        return ['sent' => 'boolean'];
    }
}
