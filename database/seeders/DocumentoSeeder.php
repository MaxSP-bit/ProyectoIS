<?php

namespace Database\Seeders;

use App\Models\Documento;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class DocumentoSeeder extends Seeder
{
    public function run(): void
    {
        $archivosTipo = [
            1 => 'factura-ejemplo.pdf',
            2 => 'estado-cuenta-ejemplo.pdf',
            3 => 'declaracion-ejemplo.pdf',
        ];

        $prefijosTipo = [
            1 => 'FAC',
            2 => 'EDC',
            3 => 'DEC',
        ];

        $documentos = [
            [
                'docu_folio' => 'FAC-2026-00001',
                'docu_descripcion' => 'Notificación de resolución fiscal y auditoría preventiva para el ejercicio actual.',
                'docu_fecha_creacion' => '2026-01-15',
                'tido_id_tipo_documento' => 1,
                'esdo_id_estado_documento' => 1,
                'cont_id_contribuyente' => 1,
                'ofic_id_oficio' => 1,
            ],
            [
                'docu_folio' => 'FAC-2026-00002',
                'docu_descripcion' => 'Requerimiento de información sobre obligaciones en materia de normatividad e información.',
                'docu_fecha_creacion' => '2026-02-10',
                'tido_id_tipo_documento' => 1,
                'esdo_id_estado_documento' => 1,
                'cont_id_contribuyente' => 2,
                'ofic_id_oficio' => 1,
            ],
            [
                'docu_folio' => 'EDC-2026-00003',
                'docu_descripcion' => 'Acta de entrega-recepción de documentación comprobatoria de gastos operativos.',
                'docu_fecha_creacion' => '2026-03-05',
                'tido_id_tipo_documento' => 2,
                'esdo_id_estado_documento' => 2,
                'cont_id_contribuyente' => 1,
                'ofic_id_oficio' => 2,
            ],
            [
                'docu_folio' => 'FAC-2026-00004',
                'docu_descripcion' => 'Oficio de contestación a recurso de revisión administrativo y legal.',
                'docu_fecha_creacion' => '2026-04-12',
                'tido_id_tipo_documento' => 1,
                'esdo_id_estado_documento' => 1,
                'cont_id_contribuyente' => 3,
                'ofic_id_oficio' => 2,
            ],
            [
                'docu_folio' => 'EDC-2026-00005',
                'docu_descripcion' => 'Cédula de notificación de observaciones derivadas de fiscalización interna.',
                'docu_fecha_creacion' => '2026-05-20',
                'tido_id_tipo_documento' => 2,
                'esdo_id_estado_documento' => 1,
                'cont_id_contribuyente' => 2,
                'ofic_id_oficio' => 3,
            ],
        ];

        foreach ($documentos as $data) {
            $tipoId = $data['tido_id_tipo_documento'];
            $nombreArchivo = $archivosTipo[$tipoId] ?? 'factura-ejemplo.pdf';
            $origen = database_path('seeders/archivos/' . $nombreArchivo);

            // Asegura que el folio respete TTT-AAAA-NNNNN si se cambia en algún momento
            if (! preg_match('/^(FAC|EDC|DEC)-\d{4}-\d{5}$/', $data['docu_folio'])) {
                $prefijo = $prefijosTipo[$tipoId] ?? 'FAC';
                $data['docu_folio'] = $prefijo . '-2026-00015';
            }

            $ruta = 'documentos/' . $data['docu_folio'] . '.pdf';

            if (File::exists($origen)) {
                Storage::disk('public')->put($ruta, File::get($origen));
                $data['docu_archivo'] = $ruta;
            }

            Documento::updateOrCreate(
                ['docu_folio' => $data['docu_folio']],
                $data
            );
        }
    }
}