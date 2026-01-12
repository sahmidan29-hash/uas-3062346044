<?php

namespace App\Filament\Resources\Pandaftarans\Pages;

use App\Filament\Resources\Pandaftarans\PandaftaranResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPandaftarans extends ListRecords
{
    protected static string $resource = PandaftaranResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
