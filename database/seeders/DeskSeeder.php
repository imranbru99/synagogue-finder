<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\ShulCard::query()->updateOrCreate(
            ['shul_name' => 'Shul 1'],
            [
                'shul_name' => 'Shul 1',
                'nusach' => 'ashkenaz',
                'city_name' => 'City 1',
                'shabbat_minyan' => 'Shabbat minyan 1',
                'checked_on' => '2026-12-02',
                'visited' => true,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\ShulCard::query()->updateOrCreate(
            ['shul_name' => 'Shul 2'],
            [
                'shul_name' => 'Shul 2',
                'nusach' => 'sefard',
                'city_name' => 'City 2',
                'shabbat_minyan' => 'Shabbat minyan 2',
                'checked_on' => '2026-12-03',
                'visited' => false,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\ShulCard::query()->updateOrCreate(
            ['shul_name' => 'Shul 3'],
            [
                'shul_name' => 'Shul 3',
                'nusach' => 'edot',
                'city_name' => 'City 3',
                'shabbat_minyan' => 'Shabbat minyan 3',
                'checked_on' => '2026-12-04',
                'visited' => true,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Shulnear Shul',
                'reach' => 'desk1@synagogue-finder.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'rabbi',
                'place_name' => 'Shulnear Shul',
                'reach' => 'desk2@synagogue-finder.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'gabbai',
                'place_name' => 'Shulnear Shul',
                'reach' => 'desk3@synagogue-finder.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
    }
}
