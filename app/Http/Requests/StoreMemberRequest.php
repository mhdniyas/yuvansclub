<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMemberRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Any authenticated user can create a member profile
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'mobile' => 'required|string|max:15',
            'aadhar' => 'required|string|size:12|unique:members,aadhar',
            'date_of_birth' => 'required|date|before:today',
            'photo' => 'nullable|image|max:2048', // 2MB max
            'interests' => 'nullable|string',
            'bio' => 'nullable|string|max:1000',
            'status' => 'sometimes|in:active,inactive',
        ];
    }
}
