<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class StoreComicRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array {
        return ['title'=>'required|string|max:255','author'=>'required|string|max:255',
            'publisher'=>'required|string|max:255','year'=>'required|integer|min:1800|max:2100',
            'stock'=>'required|integer|min:0|max:100000'];
    }
}