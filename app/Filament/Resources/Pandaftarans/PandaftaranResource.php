<?php

namespace App\Filament\Resources\Pandaftarans;

use App\Filament\Resources\Pandaftarans\Pages\CreatePandaftaran;
use App\Filament\Resources\Pandaftarans\Pages\EditPandaftaran;
use App\Filament\Resources\Pandaftarans\Pages\ListPandaftarans;
use App\Filament\Resources\Pandaftarans\Schemas\PandaftaranForm;
use App\Filament\Resources\Pandaftarans\Tables\PandaftaransTable;
use App\Models\Pendaftaran;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PandaftaranResource extends Resource
{
    protected static ?string $model = Pendaftaran::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PandaftaranForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PandaftaransTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPandaftarans::route('/'),
            'create' => CreatePandaftaran::route('/create'),
            'edit' => EditPandaftaran::route('/{record}/edit'),
        ];
    }
}
