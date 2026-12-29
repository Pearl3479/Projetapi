<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->relationship('category','nom')
                    ->required(),                   
                TextInput::make('nom')
                    ->required(),
                Textarea::make('decription')
                    ->columnSpanFull(),
                TextInput::make('photo'),
                TextInput::make('miniature'),
                TextInput::make('prix')
                    ->required()
                    ->numeric(),
                TextInput::make('reduction')
                    ->numeric(),
                TextInput::make('stock')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
