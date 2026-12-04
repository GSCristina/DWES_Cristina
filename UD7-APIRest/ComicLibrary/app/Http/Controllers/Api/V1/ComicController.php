<?php
namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;
use App\Models\Comic;
use Illuminate\Http\JsonResponse;
use App\Http\Resources\ComicResource;
class ComicController extends Controller {
    public function index() { return ComicResource::collection(Comic::all()); }
    public function show(Comic $comic) { return new ComicResource($comic); }
}