<?php

namespace App\Http\Requests\Tag;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTagRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array { 
        $tagId = $this->route('id') ?? $this->route('tag');
        return [
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:tags,slug,' . $tagId,
        ]; 
    }
}
