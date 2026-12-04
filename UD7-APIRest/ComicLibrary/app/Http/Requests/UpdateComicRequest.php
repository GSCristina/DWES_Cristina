<?php
namespace App\Http\Requests;
class UpdateComicRequest extends StoreComicRequest {
    public function rules(): array {
        $rules = parent::rules();
        if ($this->isMethod('PATCH')) {
            foreach ($rules as $field => $rule) { $rules[$field] = 'sometimes|'.$rule; }
        }
        return $rules;
    }
}