<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\SoundSit::query()->updateOrCreate(
            ['piece_name' => 'Piece 1'],
            [
                'piece_name' => 'Piece 1',
                'instrument' => 'bell',
                'played_on' => '2026-12-02',
                'minutes' => 3,
                'silence_after' => true,
                'player' => 'Player 1',
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\SoundSit::query()->updateOrCreate(
            ['piece_name' => 'Piece 2'],
            [
                'piece_name' => 'Piece 2',
                'instrument' => 'bowl',
                'played_on' => '2026-12-03',
                'minutes' => 7,
                'silence_after' => false,
                'player' => 'Player 2',
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\SoundSit::query()->updateOrCreate(
            ['piece_name' => 'Piece 3'],
            [
                'piece_name' => 'Piece 3',
                'instrument' => 'voice',
                'played_on' => '2026-12-04',
                'minutes' => 11,
                'silence_after' => true,
                'player' => 'Player 3',
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'sitter',
                'place_name' => 'Bowlnote Center',
                'reach' => 'desk1@meditation-music.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'teacher',
                'place_name' => 'Bowlnote Center',
                'reach' => 'desk2@meditation-music.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'novice',
                'place_name' => 'Bowlnote Center',
                'reach' => 'desk3@meditation-music.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
    }
}
