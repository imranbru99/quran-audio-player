<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\RecitationPlay::query()->updateOrCreate(
            ['reciter_name' => 'Reciter 1'],
            [
                'reciter_name' => 'Reciter 1',
                'surah_name' => 'Surah 1',
                'riwayah' => 'hafs',
                'heard_on' => '2026-12-02',
                'paused_minute' => 3,
                'finished' => true,
                'remark' => 'Notes for remark on record 1.'
            ]
        );
        \App\Models\RecitationPlay::query()->updateOrCreate(
            ['reciter_name' => 'Reciter 2'],
            [
                'reciter_name' => 'Reciter 2',
                'surah_name' => 'Surah 2',
                'riwayah' => 'warsh',
                'heard_on' => '2026-12-03',
                'paused_minute' => 7,
                'finished' => false,
                'remark' => 'Notes for remark on record 2.'
            ]
        );
        \App\Models\RecitationPlay::query()->updateOrCreate(
            ['reciter_name' => 'Reciter 3'],
            [
                'reciter_name' => 'Reciter 3',
                'surah_name' => 'Surah 3',
                'riwayah' => 'qalun',
                'heard_on' => '2026-12-04',
                'paused_minute' => 11,
                'finished' => true,
                'remark' => 'Notes for remark on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'household',
                'place_name' => 'Tilawahplay Masjid',
                'reach' => 'desk1@quran-audio-player.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'imam',
                'place_name' => 'Tilawahplay Masjid',
                'reach' => 'desk2@quran-audio-player.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'teacher',
                'place_name' => 'Tilawahplay Masjid',
                'reach' => 'desk3@quran-audio-player.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
    }
}
