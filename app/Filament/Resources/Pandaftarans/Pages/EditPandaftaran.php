<?php

namespace App\Filament\Resources\Pandaftarans\Pages;

use App\Filament\Resources\Pandaftarans\PandaftaranResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPandaftaran extends EditRecord
{
    protected static string $resource = PandaftaranResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
