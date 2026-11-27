<?php

namespace App\Http\Controllers;

use App\Http\Requests\NoteRequest;
use App\Http\Resources\NoteResource;
use App\Models\Note;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;

class NoteController extends Controller
{
    public function index():JsonResource  //Hemos cambiado de tipo devuelto, de JsonResponse a JsonResource
    {

        return NoteResource::collection(Note::all());
    }

     public function store(NoteRequest $request):JsonResponse
    {
        $note   = Note::create($request->all());
        return response()->json([
            'success' => true,
            'data' => new NoteResource($note)
        ],201); // El estado 201 corresponde a la creación correcta de u nuevo elemento
    }
    public function show(string $id)
    {
        //Busca un elemento con su ID y lo devuelve
        $note= Note::find($id);
        return response()->json($note, 200);
    }

     public function update(NoteRequest $request, string $id):JsonResponse
    {
        $note= Note::find($id);
        $note->title= $request->title;
        $note->content = $request->input('content');
        $note->save(); // Si lo hacemos así, necesitamos guardar
        return response()->json([
            'success' => true,
            'data' => new NoteResource($note)
        ],204);
    }

    public function destroy(string $id)
    {
        //Buscamos el elemento a borrar
        $note= Note::find($id);
        $note->delete();
        return response()->json([
            'success' => true  
        ],200); // El estado 204 corresponde a la creación correcta de u nuevo elemento
    }
}