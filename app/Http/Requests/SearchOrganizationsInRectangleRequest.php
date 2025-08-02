<?php

namespace App\Http\Requests;

class SearchOrganizationsInRectangleRequest extends ApiRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'min_latitude' => 'required|numeric|between:-90,90',
            'max_latitude' => 'required|numeric|between:-90,90',
            'min_longitude' => 'required|numeric|between:-180,180',
            'max_longitude' => 'required|numeric|between:-180,180',
        ];
    }
}
