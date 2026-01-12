<?php

namespace App\Filament\Resources\Pandaftarans\Pages;

use App\Filament\Resources\Pandaftarans\PandaftaranResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePandaftaran extends CreateRecord
{
    protected static string $resource = PandaftaranResource::class;

    public function getTitle(): string
    {
        return 'Formulir Pendaftaran Peserta liga pendidikan indonesia';
    }
}
