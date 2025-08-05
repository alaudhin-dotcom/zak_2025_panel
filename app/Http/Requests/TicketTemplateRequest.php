<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\SummernoteContent;

class TicketTemplateRequest extends FormRequest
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
        $form_status = $this->input('form_submission_status');
        switch ($form_status) {
            case 'ack_sms':
                return [
                    'ack_sms_body'     => 'required',
                ];
            case 'ack_email':
                return [
                    'ack_email_header_banner'    => $this->input('ticket-template-ack_email_header_banner') ? 'sometimes|image|mimes:jpeg,png,jpg|max:2048|dimensions:min_width=650,min_height=208,max_width=1950,max_height=624' : 'required|image|mimes:jpeg,png,jpg|max:2048|dimensions:min_width=650,min_height=208,max_width=1950,max_height=624',
                    'ack_email_footer_image'    => $this->input('ticket-template-ack_email_footer_image') ? 'sometimes|image|mimes:jpeg,png,jpg|max:1048|dimensions:max_width=150,max_height=100' : 'required|image|mimes:jpeg,png,jpg|max:1048|dimensions:max_width=150,max_height=100',
                    'ack_email_subject'     => 'required',
                    'ack_email_body'     => ['required', new SummernoteContent()],
                    'ack_email_footer'     => ['required', new SummernoteContent()]
                ];
            case 'ack_whatsapp':
                return [
                    'ack_whatsapp_body'     => 'required',
                ];
            case 'con_sms':
                return [
                    'con_sms_body'     => 'required',
                ];
            case 'con_email':
                return [
                    'con_email_header_banner'    => $this->input('ticket-template-con_email_header_banner') ? 'sometimes|image|mimes:jpeg,png,jpg|max:2048|dimensions:min_width=650,min_height=208,max_width=1950,max_height=624' : 'required|image|mimes:jpeg,png,jpg|max:2048|dimensions:min_width=650,min_height=208,max_width=1950,max_height=624',
                    'con_email_footer_image'    => $this->input('ticket-template-con_email_footer_image') ? 'sometimes|image|mimes:jpeg,png,jpg|max:1048|dimensions:max_width=150,max_height=100' : 'required|image|mimes:jpeg,png,jpg|max:1048|dimensions:max_width=150,max_height=100',
                    'con_email_subject'     => 'required',
                    'con_email_body'     => ['required', new SummernoteContent()],
                    'con_email_footer'     => ['required', new SummernoteContent()],
                ];
            case 'con_whatsapp':
                return [
                    'con_whatsapp_body'     => 'required',
                ];
            case 'reg_sms':
                return [
                    'reg_sms_body'     => 'required',
                ];
            case 'reg_email':
                return [
                    'reg_email_header_banner'    => $this->input('ticket-template-reg_email_header_banner') ? 'sometimes|image|mimes:jpeg,png,jpg|max:2048|dimensions:min_width=650,min_height=208,max_width=1950,max_height=624' : 'required|image|mimes:jpeg,png,jpg|max:2048|dimensions:min_width=650,min_height=208,max_width=1950,max_height=624',
                    'reg_email_footer_image'    => $this->input('ticket-template-reg_email_footer_image') ? 'sometimes|image|mimes:jpeg,png,jpg|max:1048|dimensions:max_width=150,max_height=100' : 'required|image|mimes:jpeg,png,jpg|max:1048|dimensions:max_width=150,max_height=100',
                    'reg_email_subject'     => 'required',
                    'reg_email_body'     => ['required', new SummernoteContent()],
                    'reg_email_footer'     => ['required', new SummernoteContent()],
                ];
            case 'reg_whatsapp':
                return [
                    'reg_whatsapp_body'     => 'required',
                ];
            case 'pass_1':
                return [
                    'pass_1_header_banner'    => $this->input('pass-1-header_banner') ? 'sometimes|image|mimes:jpeg,png,jpg|max:2048|dimensions:max_width=1200,max_height=500' : 'required|image|mimes:jpeg,png,jpg|max:2048|dimensions:max_width=1200,max_height=500',
                    'pass_1_footer_image'    => $this->input('pass-1-footer_image') ? 'sometimes|image|mimes:jpeg,png,jpg|max:1048|dimensions:max_width=1100,max_height=300' : 'required|image|mimes:jpeg,png,jpg|max:1048|dimensions:max_width=1100,max_height=300',
                    'pass_1_file_name'     => 'required',
                ];
            case 'apple_pass':
                return [
                    'apple_wallet_banner'    => $this->input('apple_wallet_preview_banner') ? 'sometimes|image|mimes:png|max:2048|dimensions:max_width=1125,max_height=432' : 'required|image|mimes:jpeg,png,jpg|max:2048|dimensions:max_width=1125,max_height=432',
                    'event_description'     => 'required',
                    'latest_agenda'     => 'required',
                    'venue_link'     => 'required',
                    'calendar_link'     => 'required',
                    'lat_lon'     => 'required',
                    'about_event'     => 'required',
                    'bgcolor'     => 'required',
                ];
            default:
                return [];
        }
    }
    public function messages()
    {
        $form_status = $this->input('form_submission_status');
        switch ($form_status) {
            case 'ack_sms':
                return [
                    // ack_sms
                    'ack_sms_body.required' => 'The Message body field is required.',
                ];
            case 'ack_email':
                return [
                    // ack_email_header_banner
                    'ack_email_header_banner.required' => 'The header banner image is required.',
                    'ack_email_header_banner.image' => 'The header banner must be an image (jpeg, jpg, png).',
                    'ack_email_header_banner.mimes' => 'The header banner image must be of type jpeg, jpg, or png.',
                    'ack_email_header_banner.max' => 'The header banner image size must not exceed 2MB.',
                    'ack_email_header_banner.dimensions' => 'The header banner image must be at least 650px in width, 208px in height, and no larger than 1950px in width, 624px in height.',

                    // ack_email_footer_image
                    'ack_email_footer_image.required' => 'The footer image is required.',
                    'ack_email_footer_image.image' => 'The footer image must be an image (jpeg, jpg, png).',
                    'ack_email_footer_image.mimes' => 'The footer image must be of type jpeg, jpg, or png.',
                    'ack_email_footer_image.max' => 'The footer image size must not exceed 1MB.',
                    'ack_email_footer_image.dimensions' => 'The footer image dimensions must not exceed 150px in width and 100px in height.',

                    // ack_email_subject
                    'ack_email_subject.required' => 'The subject field is required.',

                    // ack_email_body
                    'ack_email_body.required' => 'The body field is required.',

                    // ack_email_footer
                    'ack_email_footer.required' => 'The footer field is required.',
                ];
            case 'ack_whatsapp':
                return [
                    // ack_whatsapp
                    'ack_whatsapp_body.required' => 'The JSON body field is required.',
                ];
            case 'con_sms':
                return [
                    // con_sms
                    'con_sms_body.required' => 'The Message body field is required.',
                ];
            case 'con_email':
                return [
                    // con_email_header_banner
                    'con_email_header_banner.required' => 'The header banner image is required.',
                    'con_email_header_banner.image' => 'The header banner must be an image (jpeg, jpg, png).',
                    'con_email_header_banner.mimes' => 'The header banner image must be of type jpeg, jpg, or png.',
                    'con_email_header_banner.max' => 'The header banner image size must not exceed 2MB.',
                    'con_email_header_banner.dimensions' => 'The header banner image must be at least 650px in width, 208px in height, and no larger than 1950px in width, 624px in height.',

                    // con_email_footer_image
                    'con_email_footer_image.required' => 'The footer image is required.',
                    'con_email_footer_image.image' => 'The footer image must be an image (jpeg, jpg, png).',
                    'con_email_footer_image.mimes' => 'The footer image must be of type jpeg, jpg, or png.',
                    'con_email_footer_image.max' => 'The footer image size must not exceed 1MB.',
                    'con_email_footer_image.dimensions' => 'The footer image dimensions must not exceed 150px in width and 100px in height.',

                    // con_email_subject
                    'con_email_subject.required' => 'The subject field is required.',

                    // con_email_body
                    'con_email_body.required' => 'The body field is required.',

                    // con_email_footer
                    'con_email_footer.required' => 'The footer field is required.',
                ];
            case 'con_whatsapp':
                return [
                    // con_whatsapp
                    'con_whatsapp_body.required' => 'The JSON body field is required.',
                ];
            case 'reg_sms':
                return [
                    // reg_sms
                    'reg_sms_body.required' => 'The Message body field is required.',
                ];
            case 'reg_email':
                return [
                    // reg_email_header_banner
                    'reg_email_header_banner.required' => 'The header banner image is required.',
                    'reg_email_header_banner.image' => 'The header banner must be an image (jpeg, jpg, png).',
                    'reg_email_header_banner.mimes' => 'The header banner image must be of type jpeg, jpg, or png.',
                    'reg_email_header_banner.max' => 'The header banner image size must not exceed 2MB.',
                    'reg_email_header_banner.dimensions' => 'The header banner image must be at least 650px in width, 208px in height, and no larger than 1950px in width, 624px in height.',

                    // reg_email_footer_image
                    'reg_email_footer_image.required' => 'The footer image is required.',
                    'reg_email_footer_image.image' => 'The footer image must be an image (jpeg, jpg, png).',
                    'reg_email_footer_image.mimes' => 'The footer image must be of type jpeg, jpg, or png.',
                    'reg_email_footer_image.max' => 'The footer image size must not exceed 1MB.',
                    'reg_email_footer_image.dimensions' => 'The footer image dimensions must not exceed 150px in width and 100px in height.',

                    // reg_email_subject
                    'reg_email_subject.required' => 'The subject field is required.',

                    // reg_email_body
                    'reg_email_body.required' => 'The body field is required.',

                    // reg_email_footer
                    'reg_email_footer.required' => 'The footer field is required.',
                ];
            case 'reg_whatsapp':
                return [
                    // reg_whatsapp
                    'reg_whatsapp_body.required' => 'The JSON body field is required.',
                ];
            case 'pass_1':
                return [
                    // pass_1_header_banner
                    'pass_1_header_banner.required' => 'The header banner image is required.',
                    'pass_1_header_banner.image' => 'The header banner must be an image (jpeg, jpg, png).',
                    'pass_1_header_banner.mimes' => 'The header banner image must be of type jpeg, jpg, or png.',
                    'pass_1_header_banner.max' => 'The header banner image size must not exceed 2MB.',
                    'pass_1_header_banner.dimensions' => 'The header banner must not exceed 1200px in width and 500px in height.',

                    // pass_1_footer_image
                    'pass_1_footer_image.required' => 'The footer image is required.',
                    'pass_1_footer_image.image' => 'The footer image must be an image (jpeg, jpg, png).',
                    'pass_1_footer_image.mimes' => 'The footer image must be of type jpeg, jpg, or png.',
                    'pass_1_footer_image.max' => 'The footer image size must not exceed 1MB.',
                    'pass_1_footer_image.dimensions' => 'The footer image must not exceed 1100px in width and 300px in height.',

                    // pass_1_subject
                    'pass_1_file_name.required' => 'The subject field is required.',
                ];
            case 'apple_pass':
                return [
                    // apple_wallet_pass_header_banner
                    'apple_wallet_banner.required' => 'The header banner image is required.',
                    'apple_wallet_banner.image' => 'The header banner must be an image (png).',
                    'apple_wallet_banner.mimes' => 'The header banner image must be of type png.',
                    'apple_wallet_banner.max' => 'The header banner image size must not exceed 2MB.',
                    'apple_wallet_banner.dimensions' => 'The header banner must not exceed 1125px in width and 432px in height.',

                    // apple_wallet_pass_subject
                    'event_description.required' => 'The subject field is required.',
                    'latest_agenda.required' => 'The subject field is required.',
                    'venue_link.required' => 'The subject field is required.',
                    'calendar_link.required' => 'The subject field is required.',
                    'lat_lon.required' => 'The subject field is required.',
                    'about_event.required' => 'The subject field is required.',
                    'bgcolor.required' => 'The subject field is required.',
                ];
            default:
                return [];
        }
    }
}
