<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

use App\Models\User;
use App\Models\Artist;
use App\Models\Album;
use App\Models\Music;
use App\Models\Style;
use App\Models\Playlist;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // =====================
        // USERS
        // =====================
        User::create([
            'pseudo' => 'dfox235',
            'nom' => 'Daniel',
            'prenom' => 'Caille',
            'email' => 'daniel@mail.com',
            'password' => Hash::make('123456')
        ]);

        User::create([
            'pseudo' => 'alice123',
            'nom' => 'Alice',
            'prenom' => 'Martin',
            'email' => 'alice@mail.com',
            'password' => Hash::make('123456')
        ]);

        // =====================
        // STYLES
        // =====================
        Style::create(['name' => 'Rap']);
        Style::create(['name' => 'Pop']);
        Style::create(['name' => 'Rock']);

        // =====================
        // ARTISTS (sans relation)
        // =====================
        Artist::create(['name' => 'Ninho']);
        Artist::create(['name' => 'Damso']);
        Artist::create(['name' => 'Adele']);

        // =====================
        // ALBUMS (sans artist_id)
        // =====================
        Album::create(['title' => 'Album 1']);
        Album::create(['title' => 'Album 2']);
        Album::create(['title' => 'Album 3']);

// =====================
// MUSIC (sans price ni relations)
// =====================
Music::create([
    'title' => 'Musique 1'
]);

Music::create([
    'title' => 'Musique 2'
]);

Music::create([
    'title' => 'Musique 3'
]);

        // =====================
        // PLAYLISTS (sans user_id)
        // =====================
        Playlist::create(['name' => 'Playlist Rap']);
        Playlist::create(['name' => 'Playlist Chill']);
    }
}