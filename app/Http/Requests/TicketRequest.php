<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TicketRequest extends FormRequest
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
            'ticket_name'     => 'required|max:255',
            'form_template_id'    => 'required',
            'ticket_category'     => 'required',
            'ticket_type'     => 'required',
            'sender_id'    => 'required',
            'ticket_from_email'    => 'required',
            'ticket_from_name'    => 'required',
            'ticket_cc_email'    => 'required',
            'ticket_cc_name'    => 'required',
            'ticket_start_date_time' => 'required|date|before:ticket_end_date_time',
            'ticket_end_date_time' => 'required|date|after:ticket_start_date_time',
            'ticket_timezone'    => 'required',
        ];
    }
    public function messages()
    {
        return [
            'ticket_name.required' => 'The Ticket name is required.',
            'ticket_name.max' => 'The Ticket name must not exceed 255 characters.',

            'form_template_id.required' => 'Form Template is required.',

            'ticket_category.required' => 'The Ticket category is required.',

            'ticket_type.required' => 'The Ticket type is required.',

            'sender_id.required' => 'The SMS Sender ID is required.',

            'ticket_from_email.required' => 'The from email is required.',

            'ticket_from_name.required' => 'The from name is required.',

            'ticket_cc_email.required' => 'The cc email is required.',

            'ticket_cc_name.required' => 'The cc name is required.',

            'ticket_start_date_time.required' => 'The Ticket Issue start date is required.',
            'ticket_start_date_time.date' => 'The Ticket Issue start must be a valid date.',
            'ticket_start_date_time.before' => 'The Ticket Issue start date must be before the Ticket Issue end date.',

            'ticket_end_date_time.required' => 'The Ticket Issue end date is required.',
            'ticket_end_date_time.date' => 'The Ticket Issue end must be a valid date.',
            'ticket_end_date_time.after' => 'The Ticket Issue end date must be after the Ticket Issue start date.',

            'ticket_timezone.required' => 'The timezone is required.',
        ];
    }
}
