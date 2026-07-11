<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Traits\SnakeCaseValidatedDataTrait;

class ParentCommentRequest extends FormRequest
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
            'postId' => ['required', 'integer', 'exists:posts,id'],
            'perPage' => ['nullable', 'integer', 'min:1', 'max:20'],
            'cursor' => ['nullable', 'string'],
        ];
    }
}
