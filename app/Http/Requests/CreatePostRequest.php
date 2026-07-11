<?php

namespace App\Http\Requests;

use App\Enums\PostVisibility;
use App\Traits\SnakeCaseValidatedDataTrait;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreatePostRequest extends FormRequest
{
    use SnakeCaseValidatedDataTrait;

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
        return [
            'content' => ['required_without:image', 'nullable', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'visibility' => ['nullable', 'integer', Rule::enum(PostVisibility::class)],
        ];
    }
}
