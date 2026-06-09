<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


class ArtistController extends Controller
{
    public function index() { return Artist::all(); }

    public function store(Request $r)
    {
        return Artist::create($r->all());
    }

    public function show($id)
    {
        return Artist::findOrFail($id);
    }

    public function update(Request $r, $id)
    {
        $a = Artist::findOrFail($id);
        $a->update($r->all());
        return $a;
    }

    public function destroy($id)
    {
        Artist::destroy($id);
        return response()->json(['ok']);
    }
}