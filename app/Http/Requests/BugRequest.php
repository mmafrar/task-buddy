<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\Severity;
use App\Enums\Status;

class BugRequest extends FormRequest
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
            'label' => 'required|string|max:255',
            'description' => 'required|string',
            'severity' => 'required|in:' . implode(',', array_keys(Severity::values())),
            'status' => 'required|in:' . implode(',', array_keys(Status::values())),
            'story_id' => 'required|exists:stories,id',
            'user_id' => 'nullable|exists:users,id',
        ];
    }
}
