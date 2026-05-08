<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Movie;

class CatalogController extends Controller
{
    public function getIndex()
    {
        $peliculas = Movie::all();

        return view('catalog.index')
            ->with('arrayPeliculas', $peliculas);
    }

    public function getShow($id)
    {
        $pelicula = Movie::findOrFail($id);

        return view('catalog.show')
            ->with('pelicula', $pelicula);
    }

    public function getCreate()
    {
        return view('catalog.create');
    }

    public function postCreate(Request $request)
    {
        $pelicula = new Movie();

        $pelicula->title = $request->input('title');
        $pelicula->year = $request->input('year');
        $pelicula->director = $request->input('director');
        $pelicula->poster = $request->input('poster');
        $pelicula->synopsis = $request->input('synopsis');
        $pelicula->rented = $request->input('rented', false);

        $pelicula->save();

        return redirect()->action([CatalogController::class, 'getIndex']);
    }

    public function getEdit($id)
    {
        $pelicula = Movie::findOrFail($id);

        return view('catalog.edit')
            ->with('pelicula', $pelicula);
    }

    public function putEdit(Request $request, $id)
    {
        $pelicula = Movie::findOrFail($id);

        $pelicula->title = $request->input('title');
        $pelicula->year = $request->input('year');
        $pelicula->director = $request->input('director');
        $pelicula->poster = $request->input('poster');
        $pelicula->synopsis = $request->input('synopsis');
        $pelicula->rented = $request->input('rented', false);

        $pelicula->save();

        return redirect()->action([CatalogController::class, 'getShow'], ['id' => $id]);
    }
} 