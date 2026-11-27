<?php

namespace Database\Seeders;

use App\Models\Direction;
use App\Models\Service;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Directions et services de la DGI, lus dans database/seeders/data/structures_dgi.csv.
 * Chaque direction et chaque service reçoit le code (CODE_STR) du fichier.
 * Peut être relancé sans créer de doublons.
 */
class DirectionServiceSeeder extends Seeder
{
    public function run(): void
    {
        $structures = StructuresDgi::charger();

        DB::transaction(function () use ($structures) {
            Model::unguarded(function () use ($structures) {
                foreach ($structures['directions'] as $nomDirection => $services) {
                    $direction = Direction::updateOrCreate(
                        ['nom_direction' => $nomDirection],
                        ['code' => $structures['codes_directions'][$nomDirection] ?? null]
                    );

                    foreach ($structures['codes_services'][$nomDirection] as $nomService => $codeService) {
                        Service::updateOrCreate(
                            ['direction_id' => $direction->id, 'nom_service' => $nomService],
                            ['code' => $codeService]
                        );
                    }
                }
            });
        });

        $this->command?->info(count($structures['directions']) . ' directions et '
            . array_sum(array_map('count', $structures['directions'])) . ' services enregistrés.');
    }
}