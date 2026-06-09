<?php

namespace App\Http\Controllers;

use App\Models\Music;
use Illuminate\Http\Request;

class MusicController extends Controller
{
    public function index()
    {
        return Music::all();
    }

    public function public()
    {
        return Music::where('price', 0)->get();
    }

    public function store(Request $r)
    {
        return Music::create($r->all());
    }

    public function show($id)
    {
        return Music::with(['album', 'style'])->findOrFail($id);
    }

    public function update(Request $r, $id)
    {
        $m = Music::findOrFail($id);
        $m->update($r->all());
        return $m;
    }

    public function destroy($id)
    {
        Music::destroy($id);
        return response()->json(['ok']);
    }
}