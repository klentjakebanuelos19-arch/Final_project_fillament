<?php

namespace App\Filament\Resources;

use Filament\Resources\Resource;

abstract class AdminResource extends Resource
{
    public static function canAccess(): bool
    {
        return auth()->check() && auth()->id() === config('app.admin_user_id') && parent::canAccess();
    }
}
