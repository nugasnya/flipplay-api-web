<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateMediaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $mediaId = $this->route('medium')?->id ?? $this->route('media');

        return [
            'judul'       => 'sometimes|required|string|max:255|unique:media,judul,' . $mediaId,
            'jenis'       => 'sometimes|required|in:Anime,Drama,Manga',
            'genre'       => 'sometimes|required|string|max:255',
            'tahun_rilis' => 'nullable|integer|min:1900|max:2100',
            'sinopsis'    => 'nullable|string',
        ];
    }
}
