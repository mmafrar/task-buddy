<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\Priority;
use App\Enums\Status;

class StoryRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'label' => 'nullable|string|max:100',
            'description' => 'required|string',
            'priority' => 'required|in:' . implode(',', array_keys(Priority::values())),
            'status' => 'required|in:' . implode(',', array_keys(Status::values())),
            'points' => 'nullable|integer|default:0',
            'user_id' => 'nullable|exists:users,id',
        ];
    }
}
