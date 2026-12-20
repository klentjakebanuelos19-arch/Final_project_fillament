<?php

namespace App\Filament\Resources\BirthdayGroups\Pages;

use App\Filament\Resources\BirthdayGroups\BirthdayGroupResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageBirthdayGroups extends ManageRecords
{
    protected static string $resource = BirthdayGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
