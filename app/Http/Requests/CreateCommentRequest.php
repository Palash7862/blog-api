<?php

namespace App\Http\Requests;

use App\Traits\SnakeCaseValidatedDataTrait;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateCommentRequest extends FormRequest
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
            'parentId' => [
                'nullable',
                'integer',
                Rule::exists('comments', 'id')->where('post_id', $this->input('postId')),
            ],
            'content' => ['required', 'string', 'max:2000'],
        ];
    }
}
