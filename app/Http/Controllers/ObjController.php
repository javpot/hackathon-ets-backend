<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Obj;

class ObjController extends Controller
{
    public function index(Request $request)
    {
        // On récupère les objets de l'utilisateur
        return $request->user()->objs()->latest()->get();
    }

    public function store(Request $request)
    {
        $request->validate(['title' => 'required|string|max:255']);

        $obj = $request->user()->objs()->create([
            'title' => $request->title,
            'is_completed' => false
        ]);

        return response()->json($obj, 201);
    }

    public function update(Request $request, Obj $obj)
    {
        if ($request->user()->id !== $obj->user_id) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }
        $obj->update($request->only(['title', 'is_completed']));
        return response()->json($obj);
    }

    public function destroy(Request $request, Obj $obj)
    {
        if ($request->user()->id !== $obj->user_id) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }
        $obj->delete();
        return response()->json(['message' => 'Supprimé']);
    }
}