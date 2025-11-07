<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEventRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title'              => "required|string|max:255",
            'description'        => "required|string|max::255",
            'location'           => "nullable|string|max:255",
            'date'               => "required|date",
            'available_seats'    => "required|integer",
            'category_id'        => "required|exists:categories,id",
             'images.*'          => "nullable|image|mimes:png,jpg,jpeg|max:51200",

        ];
    }
}
