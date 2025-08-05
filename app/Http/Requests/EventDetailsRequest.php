<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EventDetailsRequest extends FormRequest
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
        return [
            'event_name'     => 'required|max:255',
            'email'    => 'required',
            'event_start' => 'required|date|before:event_end',
            'event_end' => 'required|date|after:event_start',
            'event_date_time' => 'required|date_format:Y-m-d H:i',
            'timezone'    => 'required',
            'event_banner'    => request()->route('event_id') ? 'sometimes|image|mimes:jpeg,png,jpg|max:2048|dimensions:max_width=650,max_height=300' : 'required|image|mimes:jpeg,png,jpg|max:2048|dimensions:max_width=650,max_height=300',
            'event_venue'     => 'required|string|max:255',
            'event_country'     => 'required',
            'event_city'     => 'required|string|max:255',
            'event_website'     => 'required|string|max:255',
            'event_status'     => 'required',
        ];
    }
    public function messages()
    {
        return [
            'event_name.required' => 'The event name is required.',
            'event_name.max' => 'The event name must not exceed 255 characters.',

            'email.required' => 'The email is required.',

            'event_start.required' => 'The event start date is required.',
            'event_start.date' => 'The event start must be a valid date.',
            'event_start.before' => 'The event start date must be before the event end date.',

            'event_end.required' => 'The event end date is required.',
            'event_end.date' => 'The event end must be a valid date.',
            'event_end.after' => 'The event end date must be after the event start date.',

            'event_date_time.required' => 'The event date and time is required.',
            'event_date_time.date_format' => 'The event date and time must be in the format YYYY-MM-DD HH:MM.',

            'timezone.required' => 'The timezone is required.',

            'event_banner.required' => 'The event banner is required.',
            'event_banner.image' => 'The event banner must be an image file.',
            'event_banner.mimes' => 'The event banner must be a file of type: JPEG, PNG, JPG, or GIF.',
            'event_banner.max' => 'The event banner size must not exceed 2MB.',
            'event_banner.dimensions' => 'The image must not exceed 650px in width and 300px in height.',

            'event_venue.required' => 'The event venue is required.',
            'event_venue.string' => 'The event venue must be a valid string.',
            'event_venue.max' => 'The event venue must not exceed 255 characters.',

            'event_country.required' => 'The event country is required.',

            'event_city.required' => 'The event city is required.',
            'event_city.string' => 'The event city must be a valid string.',
            'event_city.max' => 'The event city must not exceed 255 characters.',

            'event_website.required' => 'The event website is required.',
            'event_website.string' => 'The event website must be a valid string.',
            'event_website.max' => 'The event website must not exceed 255 characters.',

            'event_status.required' => 'The event status is required.',
        ];
    }
}
