<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // In a real app, you'd check for admin permissions
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'duration_minutes' => 'required|integer|min:15|max:480', // 15 minutes to 8 hours
            'price' => 'required|numeric|min:0|max:9999.99',
            'is_active' => 'boolean'
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Service name is required.',
            'name.max' => 'Service name cannot exceed 255 characters.',
            'duration_minutes.required' => 'Service duration is required.',
            'duration_minutes.integer' => 'Duration must be a whole number of minutes.',
            'duration_minutes.min' => 'Service duration must be at least 15 minutes.',
            'duration_minutes.max' => 'Service duration cannot exceed 8 hours.',
            'price.required' => 'Service price is required.',
            'price.numeric' => 'Price must be a valid number.',
            'price.min' => 'Price cannot be negative.',
            'price.max' => 'Price cannot exceed $9999.99.',
            'description.max' => 'Description cannot exceed 1000 characters.'
        ];
    }
}

