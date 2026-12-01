<?php

namespace App\Filament\Resources\Contribuyentes\Schemas;

use Closure;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Get;

class ContribuyenteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre')
                    ->maxLength(255)
                    ->label('Nombre')
                    ->requiredWithout('cont_razon_social')
                    ->validationMessages(['required_without' => 'El campo Nombre es obligatorio cuando no se ingresa la Razón Social.',])
                    ->live(onBlur: true)
                    ->rule(function (Get $get) {
                        return function (string $attribute, mixed $value, Closure $fail) use ($get) {
                            $tienePersona = filled($value) || filled($get('apellidoPaterno')) || filled($get('apellidoMaterno'));
                            $tieneRazonSocial = filled($get('cont_razon_social'));

                            if (! $tienePersona && ! $tieneRazonSocial) {
                                $fail('Debes capturar los datos de persona física o la razón social.');
                            }
                        };
                    }),

                TextInput::make('apellidoPaterno')
                    ->maxLength(255)
                    ->label('Apellido Paterno')
                    ->requiredWith('nombre')
                    ->validationMessages(['required_with' => 'El campo Apellido Paterno es obligatorio cuando se ingresa el Nombre.',]) 
                    ->live(onBlur: true),

                TextInput::make('apellidoMaterno')
                    ->maxLength(255)
                    ->label('Apellido Materno')
                    ->live(onBlur: true),

                TextInput::make('cont_razon_social')
                    ->maxLength(255)
                    ->label('Razón Social')
                    ->requiredWithout('nombre')
                    ->validationMessages(['required_without' => 'El campo Razón Social es obligatorio cuando no se ingresa el Nombre.',])
                    ->live(onBlur: true)
                    ->rule(function (Get $get) {
                        return function (string $attribute, mixed $value, Closure $fail) use ($get) {
                            $tienePersona = filled($get('nombre')) || filled($get('apellidoPaterno')) || filled($get('apellidoMaterno'));
                            $tieneRazonSocial = filled($value);

                            if (! $tienePersona && ! $tieneRazonSocial) {
                                $fail('Debes capturar la razón social o los datos de persona física.');
                            }
                        };
                    }),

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