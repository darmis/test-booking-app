<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Carbon\Carbon;

class StoreBookingRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required|date_format:H:i',
            'service_id' => 'required|exists:services,id',
            'client_email' => 'required|email|max:255',
            'client_name' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000'
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'date.after_or_equal' => 'The appointment date must be today or in the future.',
            'time.required' => 'Please select an appointment time.',
            'time.date_format' => 'Please provide a valid time format (HH:MM).',
            'service_id.required' => 'Please select a service.',
            'service_id.exists' => 'The selected service is not available.',
            'client_email.required' => 'Please provide your email address.',
            'client_email.email' => 'Please provide a valid email address.',
            'client_name.max' => 'Name cannot exceed 255 characters.',
            'notes.max' => 'Notes cannot exceed 1000 characters.'
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Ensure time is in correct format
        if ($this->has('time') && $this->time) {
            $time = Carbon::parse($this->time)->format('H:i');
            $this->merge(['time' => $time]);
        }
    }
}

