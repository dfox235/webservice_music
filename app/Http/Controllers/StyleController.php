<?php

namespace App\Http\Controllers;

use App\Models\Style;
use Illuminate\Http\Request;

class StyleController extends Controller
{
    public function index() { return Style::all(); }

    public function store(Request $r)
    {
        return Style::create($r->all());
    }

    public function show($id)
    {
        return Style::with('music')->findOrFail($id);
    }

    public function update(Request $r, $id)
    {
        $s = Style::findOrFail($id);
        $s->update($r->all());
        return $s;
    }

    public function destroy($id)
    {
        Style::destroy($id);
        return response()->json(['ok']);
    }
}