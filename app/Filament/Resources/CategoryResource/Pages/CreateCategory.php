<?php

namespace App\Filament\Resources\CategoryResource\Pages;

use App\Filament\Resources\CategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\TextInput;

class CreateCategory extends CreateRecord
{
    protected static string $resource = CategoryResource::class;
}
