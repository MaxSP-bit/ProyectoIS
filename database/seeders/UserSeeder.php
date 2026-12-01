<?php

namespace Database\Seeders;

use App\Models\Empleado;
use App\Models\Puesto;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $usuarios = [
            [
                'name' => 'Auditor',
                'email' => 'auditor@proyecto',
                'puesto' => 'Auditor',
            ],
            [
                'name' => 'Supervisor',
                'email' => 'supervisor@proyecto',
                'puesto' => 'Supervisor',
            ],
            [
                'name' => 'Coordinador',
                'email' => 'coordinador@proyecto',
                'puesto' => 'Coordinador',
            ],
            [
                'name' => 'Jefe de Área',
                'email' => 'jefearea@proyecto',
                'puesto' => 'Jefe de Área',
            ],
        ];

        foreach ($usuarios as $usuario) {
            $puesto = Puesto::where('pues_nombre', $usuario['puesto'])->first();
            $empleado = Empleado::where('puesto_id', $puesto?->getKey())->first();
            $existente = User::where('email', $usuario['email'])->first();

            $datos = [
                'name' => $usuario['name'],
                'puesto_id' => $puesto?->getKey(),
                'empleado_id' => $empleado?->getKey(),
            ];

            if (! $existente) {
                $datos['password'] = '12345';
            }

            User::updateOrCreate(
                ['email' => $usuario['email']],
                $datos
            );
        }
    }
}