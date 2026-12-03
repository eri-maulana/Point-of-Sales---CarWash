<?php

namespace App\Filament\Resources\MemberResource\Pages;

use App\Filament\Resources\MemberResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMember extends CreateRecord
{
    protected static string $resource = MemberResource::class;

    // Mengarahkan ke halaman list setelah data member berhasil disimpan
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}