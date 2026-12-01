<?php

namespace App\Filament\Resources\Documentos\Schemas;

use App\Models\EstadoDocumento;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class DocumentoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('docu_folio')
                    ->label('Folio')
                    ->required()
                    ->unique(ignoreRecord:true)
                    ->regex('/^(FAC|EDC|DEC)-\d{4}-\d{5}$/')
                    ->helperText('Formato: TTT-AAAA-NNNNN. TTT es el tipo de documento (FAC, EDC o DEC), AAAA el año y NNNNN el consecutivo.')
                    ->placeholder('FAC-2026-00015')
                    ->validationMessages([
                        'unique' => 'Ya existe un documento con este folio',
                        'regex' => 'El folio no tiene el formato correcto. Ejemplo: FAC-2026-00015',
                    ]),
                DatePicker::make('docu_fecha_creacion')
                    ->label('Fecha de creación')
                    ->required()
                    ->maxDate(now()->subDay()->endOfDay())
                    ->helperText('La fecha debe ser anterior al día de hoy')
                    ->validationMessages([
                        'before_or_equal' => 'La fecha debe ser anterior al día de hoy'
                    ]),

                Textarea::make('docu_descripcion')
                    ->label('Descripción')
                    ->required()
                    ->columnSpanFull(),

                Select::make('cont_id_contribuyente')
                    ->label('Contribuyente')
                    ->relationship('contribuyente', 'cont_rfc')
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->cont_rfc . ' - ' . ($record->cont_razon_social ?: $record->nombre))
                    ->helperText(fn (string $operation) => $operation === 'edit' 
                        ? new HtmlString('<span style="color: #dc2626; font-size: 0.75rem;">*El RFC no se puede modificar una vez creado el registro.</span>') : null)
                    ->searchable(['cont_rfc', 'cont_razon_social'])
                    ->preload()
                    ->disabled(fn (string $operation): bool => $operation === 'edit')
                    ->required(),

                Select::make('tido_id_tipo_documento')
                    ->label('Tipo de documento')
                    ->relationship('tipo', 'tido_tipo_documento')
                    ->required(),

                Select::make('ofic_id_oficio')
                    ->label('Oficio asociado')
                    ->relationship('oficio', 'ofic_descripcion')
                    ->searchable()
                    ->helperText('Seleccione la descripción del oficio asociado')
                    ->preload()
                    ->required(),
                
                Select::make('esdo_id_estado_documento')
                    ->label('Estado de seguimiento')
                    ->relationship('estado', 'esdo_estado_documento')
                    ->hiddenOn('create')
                    ->helperText(fn (string $operation) => $operation === 'edit' && ! in_array(auth()->user()?->puesto?->pues_nombre, ['Jefe de Área', 'Coordinador'])
                        ? new HtmlString('<span style="color: #dc2626; font-size: 0.75rem;">*Para modificar el estado se necesita una solicitud de cambio.</span>')
                        : null)
                    ->disabled(fn () => ! in_array(Str::of(auth()->user()?->puesto?->pues_nombre ?? '')->ascii()->lower()->toString(),['jefe de area', 'coordinador']))
                    ->live(),

                FileUpload::make('docu_archivo')
                    ->label('Archivo del documento')
                    ->disk('public')
                    ->directory('documentos')
                    ->acceptedFileTypes(['application/pdf', 'image/png', 'image/jpeg'])
                    ->maxSize(10240)
                    ->downloadable()
                    ->helperText('Tamaño máximo: 10 MB')
                    ->openable()
                    ->columnSpanFull(),
            ]);
    }
}
