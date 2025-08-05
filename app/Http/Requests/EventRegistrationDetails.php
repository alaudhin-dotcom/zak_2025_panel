<?php

namespace App\Http\Requests;

use App\Models\FormTemplate;

use Illuminate\Foundation\Http\FormRequest;

class EventRegistrationDetails extends FormRequest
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
        $step_status = $this->input('step_status');
        switch ($step_status) {
            case 'step_1':
                return [
                    'email'    => 'required|email',
                ];
            case 'step_2':
                return [
                    'title'    => 'required',
                    'first-name'    => 'required',
                    'last-name'    => 'required',
                    'designation'    => 'required',
                    'organization'    => 'required',
                    'address'    => 'required',
                    'city'    => 'required',
                    'country'    => 'required',
                    // 'pincode'    => 'required',
                    // 'landline'    => 'required',
                    'mobile_number'    => 'required',
                    // 'website'    => 'required',
                    'profession'    => 'required',
                    'session'    => 'required',
                ];
            default:
                return [];
        }
    }

    public function messages()
    {
        $form_template_id = $this->input('form_template_id');
        $template = FormTemplate::where('id', $form_template_id)->first();
        $step_status = $this->input('step_status');
        switch ($step_status) {
            case 'step_1':
                return [
                    'email.required' => !empty(@$template->field_data['email']['validation_1']) ? @$template->field_data['email']['validation_1'] : 'Email cannot be empty',
                ];
            case 'step_2':
                return [
                    'title'    => !empty(@$template->field_data['title']['validation']) ? @$template->field_data['title']['validation'] : 'Title cannot be empty',
                    'first-name'    => !empty(@$template->field_data['f_name']['validation_1']) ? @$template->field_data['f_name']['validation_1'] : 'First Name cannot be empty',
                    'last-name'    => !empty(@$template->field_data['l_name']['validation_1']) ? @$template->field_data['l_name']['validation_1'] : 'Last Name cannot be empty',
                    'designation'    => !empty(@$template->field_data['designation']['validation_1']) ? @$template->field_data['designation']['validation_1'] : 'Designation cannot be empty',
                    'organization'    => !empty(@$template->field_data['organization']['validation_1']) ? @$template->field_data['organization']['validation_1'] : 'Organization cannot be empty',
                    'address'    => !empty(@$template->field_data['address']['validation_1']) ? @$template->field_data['address']['validation_1'] : 'Address cannot be empty',
                    'city'    => !empty(@$template->field_data['city']['validation_1']) ? @$template->field_data['city']['validation_1'] : 'City cannot be empty',
                    'country'    => !empty(@$template->field_data['country']['validation']) ? @$template->field_data['country']['validation'] : 'Country cannot be empty',
                    'pincode'    => !empty(@$template->field_data['pin_code']['validation_1']) ? @$template->field_data['pin_code']['validation_1'] : 'Pin Code cannot be empty',
                    'landline'    => !empty(@$template->field_data['landline']['validation_1']) ? @$template->field_data['landline']['validation_1'] : 'Landline cannot be empty',
                    'mobile_number'    => !empty(@$template->field_data['mobile']['validation_1']) ? @$template->field_data['mobile']['validation_1'] : 'Mobile Number cannot be empty',
                    'website'    => !empty(@$template->field_data['website']['validation_1']) ? @$template->field_data['website']['validation_1'] : 'Website cannot be empty',
                    'profession'    => !empty(@$template->field_data['profession']['validation']) ? @$template->field_data['profession']['validation'] : 'Profession cannot be empty',
                    'session'    => !empty(@$template->field_data['session']['validation']) ? @$template->field_data['session']['validation'] : 'Session cannot be empty',
                ];
            default:
                return [];
        }
    }
}
