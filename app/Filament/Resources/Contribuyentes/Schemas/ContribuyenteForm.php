<?php

namespace App\Filament\Resources\Contribuyentes\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ContribuyenteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre')
                    ->required()
                    ->maxLength(255)
                    ->label('Nombre'),

                TextInput::make('apellidoPaterno')
                    ->required()
                    ->maxLength(255)
                    ->label('Apellido Paterno'),

                TextInput::make('apellidoMaterno')
                    ->maxLength(255)
                    ->label('Apellido Materno'),

                TextInput::make('cont_razon_social')
                    ->required()
                    ->maxLength(255)
                    ->label('Razón Social'),

                TextInput::make('cont_rfc')
                    ->required()
                    ->minLength(12)
                    ->maxLength(13)
                    ->label('RFC')
                    ->unique(ignoreRecord: true)
                    ->regex('/^([A-ZÑ&]{3,4})(\d{2}(?:0[1-9]|1[0-2])(?:0[1-9]|[12]\d|3[01]))([A-Z\d]{2})([A\d])$/')
                    ->disabled(fn (string $operation): bool => $operation === 'edit')
                    ->dehydrated(fn (string $operation): bool => $operation === 'create')
                    ->hint(fn (string $operation): ?string => $operation === 'edit' ? 'No modificable' : null)
                    ->hintIcon(fn (string $operation): ?string => $operation === 'edit' ? 'heroicon-m-lock-closed' : null)
                    ->validationMessages([
                        'regex' => 'El formato del RFC no es válido.',
                    ]),
            ]);
    }
}