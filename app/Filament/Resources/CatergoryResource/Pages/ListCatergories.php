<?php

namespace App\Filament\Resources\CatergoryResource\Pages;

use App\Filament\Resources\CatergoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCatergories extends ListRecords
{
    protected static string $resource = CatergoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
