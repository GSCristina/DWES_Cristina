<?php
namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;
use App\Models\Comic;
use Illuminate\Http\JsonResponse;
use App\Http\Resources\ComicResource;
use App\Http\Requests\{StoreComicRequest, UpdateComicRequest};
class ComicController extends Controller {
    public function index() { return ComicResource::collection(Comic::all()); }
    public function show(Comic $comic) { return new ComicResource($comic); }
    public function store(StoreComicRequest $request) {
    $comic = Comic::create($request->validated());
    return (new ComicResource($comic))->response()->setStatusCode(201);
}
public function update(UpdateComicRequest $request, Comic $comic) {
    $comic->update($request->validated());
    return new ComicResource($comic);
}
public function destroy(Comic $comic) {
    $comic->delete();
    return response()->noContent();
}
    }