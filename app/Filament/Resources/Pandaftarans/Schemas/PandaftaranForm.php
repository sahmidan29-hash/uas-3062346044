<?php

namespace App\Filament\Resources\Pandaftarans\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class PandaftaranForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama')
                    ->label('Nama Lengkap')
                    ->required()
                    ->maxLength(255),
                TextInput::make('jabatan')
                    ->label('Jabatan')
                    ->required()
                    ->maxLength(255),
                TextInput::make('nama_sekolah')
                    ->label('Nama Sekolah')
                    ->required()
                    ->maxLength(255),
                TextInput::make('npsn')
                    ->label('NPSN')
                    ->maxLength(255),
                Select::make('kategori_sekolah')
                    ->label('Kategori Sekolah')
                    ->options([
                        'SD' => 'Sekolah Dasar',
                        'SMP' => 'Sekolah Menengah Pertama',
                        'SMA' => 'Sekolah Menengah Atas',
                        'SMK' => 'Sekolah Menengah Kejuruan',
                    ]),
                TextInput::make('alamat_sekolah')
                    ->label('Alamat Sekolah')
                    ->required()
                    ->maxLength(255),
                TextInput::make('jalan')
                    ->label('Jalan')
                    ->maxLength(255),
                TextInput::make('rt_rw_desa_kelurahan')
                    ->label('RT/RW/Desa/Kelurahan')
                    ->maxLength(255),
                TextInput::make('kecamatan')
                    ->label('Kecamatan')
                    ->maxLength(255),
                TextInput::make('kabupaten_kota')
                    ->label('Kabupaten/Kota')
                    ->maxLength(255),
                TextInput::make('provinsi')
                    ->label('Provinsi')
                    ->maxLength(255),
                TextInput::make('kode_pos')
                    ->label('Kode Pos')
                    ->maxLength(10),
                TextInput::make('telepon')
                    ->label('Telepon')
                    ->tel()
                    ->maxLength(20),
                TextInput::make('fax')
                    ->label('Fax')
                    ->maxLength(20),
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->maxLength(255),
                FileUpload::make('sesi_pembayaran')
                    ->image()
                    ->directory('sesi_pembayaran')
                    ->maxSize(2048)
                    ->label('Sesi Pembayaran')
                    ->nullable(),
            ]);
    }
}


