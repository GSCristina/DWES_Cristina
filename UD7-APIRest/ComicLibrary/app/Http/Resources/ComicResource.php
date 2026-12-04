<?php
namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class ComicResource extends JsonResource {
    public function toArray(Request $request): array {
        return ['id'=>$this->id,'title'=>$this->title,'author'=>$this->author,
            'publisher'=>$this->publisher,'year'=>$this->year,'stock'=>$this->stock,
            'available'=>$this->stock > 0];
    }
}