<?php

namespace Database\Seeders;

use App\Models\Usuario;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $this->call([
            TicketTipoSeeder::class,
            TicketEstadoSeeder::class,
            TicketPrioridadSeeder::class,
            TicketImpactoSeeder::class,
            TicketUrgenciaSeeder::class,
            TipoComentarioSeeder::class,
            TipoEventoTicketSeeder::class,

            RolBaseSeeder::class,
            PermisoSeeder::class,
            RolPermisoSeeder::class,
            SuperAdministradorSeeder::class,
            MesaAyudaDemoSeeder::class,
        ]);
    }
}
