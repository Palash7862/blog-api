<?php

namespace App\Http\Requests;

use App\Traits\SnakeCaseValidatedDataTrait;
use Illuminate\Foundation\Http\FormRequest;

class MostRecentFeedRequest extends FormRequest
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
            'perPage' => ['nullable', 'integer', 'min:1', 'max:20'],
            'cursor' => ['nullable', 'string'],
        ];
    }

}
