<?php

namespace App\Http\Requests;

use App\DataTransferObjects\Users\ProfileData;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('users')->ignore($this->user()),
            ],
        ];
    }

    public function toDto(): ProfileData
    {
        return new ProfileData(
            name: $this->validated('name'),
            email: $this->validated('email'),
        );
    }
}
