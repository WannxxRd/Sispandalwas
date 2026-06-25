<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\Cluster;
use App\Models\DiveSpot;
use App\Models\DiveSpotSession;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@rajaampat.local',
            'phone' => '081234567890',
            'role' => 'super_admin',
            'is_active' => true,
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Kapal Demo',
            'email' => 'kapal@demo.local',
            'phone' => '081111111111',
            'role' => 'boat',
            'is_active' => true,
            'password' => Hash::make('password'),
        ])->boatProfile()->create([
            'boat_name' => 'MV Raja Explorer',
            'operator_name' => 'Budi Santoso',
            'current_passengers' => 12,
        ]);

        $areas = [
            ['code' => 'area_i', 'name' => 'Area I (Ayau-Asia)', 'clusters' => 0],
            ['code' => 'area_ii', 'name' => 'Area II (Teluk Mayalibit)', 'clusters' => 0],
            ['code' => 'area_iii', 'name' => 'Area III (Selat Dampier)', 'clusters' => 3],
            ['code' => 'area_iv', 'name' => 'Area IV (Misool Selatan)', 'clusters' => 4],
            ['code' => 'area_v', 'name' => 'Area V (Kofiau-Boo)', 'clusters' => 0],
            ['code' => 'area_vi', 'name' => 'Area VI (Kep. Fam)', 'clusters' => 3],
            ['code' => 'area_vii', 'name' => 'Area VII (Misool Utara)', 'clusters' => 3],
        ];

        foreach ($areas as $areaData) {
            $area = Area::create([
                'code' => $areaData['code'],
                'name' => $areaData['name'],
                'slug' => Str::slug($areaData['name']),
                'description' => 'Destinasi diving premium di ' . $areaData['name'] . '. Nikmati keindahan bawah laut Raja Ampat.',
                'hero_image' => null,
                'cluster_count' => $areaData['clusters'],
                'is_active' => true,
            ]);

            for ($c = 1; $c <= $areaData['clusters']; $c++) {
                $cluster = Cluster::create([
                    'area_id' => $area->id,
                    'code' => 'C' . $c,
                    'name' => 'Cluster ' . $c,
                    'description' => 'Cluster diving ' . $c . ' di ' . $area->name,
                    'max_ships' => 5,
                    'is_active' => true,
                ]);

                for ($d = 1; $d <= 2; $d++) {
                    $spot = DiveSpot::create([
                        'cluster_id' => $cluster->id,
                        'name' => 'Dive Spot ' . $d . ' - Cluster ' . $c,
                        'description' => 'Spot diving dengan pemandangan terumbu karang.',
                        'is_open' => true,
                        'is_active' => true,
                    ]);

                    for ($hour = 7; $hour <= 17; $hour++) {
                        DiveSpotSession::create([
                            'dive_spot_id' => $spot->id,
                            'start_time' => sprintf('%02d:00:00', $hour),
                            'end_time' => sprintf('%02d:00:00', $hour + 1),
                            'max_divers' => 10,
                            'is_active' => true,
                        ]);
                    }
                }
            }
        }
    }
}
