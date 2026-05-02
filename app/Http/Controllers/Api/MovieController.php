<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function index()
    {
        return Movie::with('characters')->get();
    }

    public function store(Request $request)
    {
        $data = $request->only([
            'name',
            'classification',
            'release_date',
            'review',
            'season',
        ]);

        return Movie::create($data);
    }

    public function show($id)
    {
        return Movie::with('characters')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $movie = Movie::findOrFail($id);
        $movie->update($request->all());

        return $movie;
    }

    public function destroy($id)
    {
        Movie::destroy($id);

        return response()->json(['message' => 'Deleted']);
    }
}
