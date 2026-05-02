<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Character;
use Illuminate\Http\Request;

class CharacterController extends Controller
{
    public function index()
    {
        return Character::with('movies')->get();
    }

    public function store(Request $request)
    {
        $character = Character::create($request->all());

        if ($request->movies) {
            $character->movies()->sync($request->movies);
        }

        return $character;
    }

    public function show($id)
    {
        return Character::with('movies')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $character = Character::findOrFail($id);
        $character->update($request->all());

        if ($request->movies) {
            $character->movies()->sync($request->movies);
        }

        return $character;
    }

    public function destroy($id)
    {
        Character::destroy($id);

        return response()->json(['message' => 'Deleted']);
    }
}
