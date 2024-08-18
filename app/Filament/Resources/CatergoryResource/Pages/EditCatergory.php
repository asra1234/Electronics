<?php

namespace App\Filament\Resources\CatergoryResource\Pages;

use App\Filament\Resources\CatergoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCatergory extends EditRecord
{
    protected static string $resource = CatergoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
