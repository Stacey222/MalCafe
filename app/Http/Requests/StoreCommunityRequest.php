<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCommunityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'community_name' => ['required', 'string', 'max:255'],
            'leader_name' => ['required', 'string', 'max:255'],
            'total_members' => ['required', 'integer', 'min:25'],
            'description' => ['nullable', 'string'],
        ];
    }
}
