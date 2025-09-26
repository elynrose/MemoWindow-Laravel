<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class DeleteUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Prevent admin from deleting themselves
        return $this->user()->is_admin && $this->user()->id !== $this->route('user')->id;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'confirmation' => 'required|string|in:DELETE'
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'confirmation.required' => 'Confirmation is required.',
            'confirmation.in' => 'You must type "DELETE" to confirm user deletion.'
        ];
    }
}

