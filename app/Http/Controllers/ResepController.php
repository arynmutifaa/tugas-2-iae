<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ResepController extends Controller
{
    public function index()
    {
        return view('resep');
    }

    public function cari(Request $request)
    {
        $keyword = $request->q;

        $response = Http::get("https://www.themealdb.com/api/json/v1/1/search.php?s=$keyword");
        $data = $response->json();

        return view('resep', ['meals' => $data['meals'] ?? []]);
    }

    public function detail($id)
    {
        $response = Http::get("https://www.themealdb.com/api/json/v1/1/lookup.php?i=$id");
        $data = $response->json();

        return view('detail', ['meal' => $data['meals'][0]]);
    }
}
