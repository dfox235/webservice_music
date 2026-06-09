<?php

namespace App\Http\Controllers;

use App\Models\Playlist;
use Illuminate\Http\Request;

class PlaylistController extends Controller
{
    public function index()
    {
        return auth()->user()->playlists()->with('music')->get();
    }

    public function store(Request $r)
    {
        return Playlist::create([
            'name' => $r->name,
            'user_id' => auth()->id()
        ]);
    }

    public function addMusic(Request $r, $playlistId)
    {
        $playlist = Playlist::findOrFail($playlistId);
        $playlist->music()->attach($r->music_id);

        return response()->json(['ok']);
    }
}