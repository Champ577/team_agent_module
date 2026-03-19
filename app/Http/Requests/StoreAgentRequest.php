<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreAgentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
     public function rules()
{
    return [
        'name' => 'required|min:3',
        'email' => 'required|email|unique:agents,email,' . $this->id,
        'phone' => 'required',
        'team_id' => 'required|exists:teams,id',
        'status' => 'required'
    ];
}
}
