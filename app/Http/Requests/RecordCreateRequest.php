<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RecordCreateRequest extends FormRequest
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
        // Validation is a minefield.
        // Supporting arabic names and the chaos that is phone numbers is not on the menu today

        return [
            'first_name' => "required",
            'last_name' => "required",
            'email' => "required",
            'phone' => "required"
        ];
    }
}
