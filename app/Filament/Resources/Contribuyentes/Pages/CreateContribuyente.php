<?php

namespace App\Filament\Resources\Contribuyentes\Pages;

use App\Filament\Resources\Contribuyentes\ContribuyenteResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use Filament\Actions\Action;

class CreateContribuyente extends CreateRecord
{
    protected static string $resource = ContribuyenteResource::class;

    protected static bool $canCreateAnother = false;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

}
