<?php

namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\Http\Request;

class AlbumController extends Controller
{
    public function index()
    {
        return Album::with('artist')->get();
    }

    public function store(Request $r)
    {
        return Album::create($r->all());
    }

    public function show($id)
    {
        return Album::with('music')->findOrFail($id);
    }

    public function update(Request $r, $id)
    {
        $a = Album::findOrFail($id);
        $a->update($r->all());
        return $a;
    }

    public function destroy($id)
    {
        Album::destroy($id);
        return response()->json(['ok']);
    }
}
