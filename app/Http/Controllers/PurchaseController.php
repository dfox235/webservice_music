<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;



class PurchaseController extends Controller
{
    public function index()
    {
        return response()->json([
            'message' => 'Liste des achats'
        ]);
    }

    public function store(Request $request)
    {
        return response()->json([
            'message' => 'Achat créé',
            'data' => $request->all()
        ]);
    }
}