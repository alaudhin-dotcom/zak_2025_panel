<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\SummernoteContent;

class MarketingCampaignDetails extends FormRequest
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
    public function rules()
    {
        return [
            'campaign_name'        => 'required|string|max:255',
            'campaign_description' => 'required|string',
            'channel_type'         => 'required|in:1,2,3',

            // For SMS
            'marketing_sms_body'   => 'required_if:channel_type,1',
            'sender_id'   => 'required_if:channel_type,1',

            // For Email (channel_type = 2)
            'marketing_from_email'           => 'required_if:channel_type,2',
            'marketing_from_name'           => 'required_if:channel_type,2',
            'marketing_cc_email'           => 'required_if:channel_type,2',
            'marketing_cc_name'           => 'required_if:channel_type,2',
            'marketing_email_header_banner'        => $this->input('campaign_marketing_email_header_banner') ? 'sometimes|image|mimes:jpeg,png,jpg|max:2048|dimensions:min_width=650,min_height=208,max_width=1950,max_height=624' : 'required_if:channel_type,2|image|mimes:jpeg,png,jpg|max:2048|dimensions:min_width=650,min_height=208,max_width=1950,max_height=624',
            'marketing_email_footer_image'           => $this->input('campaign_marketing_email_footer_image') ? 'sometimes|image|mimes:jpeg,png,jpg|max:1048|dimensions:max_width=150,max_height=100' : 'required_if:channel_type,2|image|mimes:jpeg,png,jpg|max:1048|dimensions:max_width=150,max_height=100',
            'marketing_email_subject'           => 'required_if:channel_type,2',
            'marketing_email_body'           => 'required_if:channel_type,2',
            'marketing_email_footer'           => 'required_if:channel_type,2',
            'marketing_custom_file' => 'nullable|file|mimes:pdf|max:2048',

            // For WhatsApp
            'marketing_whatsapp_body'    => 'required_if:channel_type,3',
        ];
    }
    public function withValidator($validator)
    {
        $validator->sometimes('marketing_email_body', [new SummernoteContent()], function ($input) {
            return $input->channel_type == 2;
        });

        $validator->sometimes('marketing_email_footer', [new SummernoteContent()], function ($input) {
            return $input->channel_type == 2;
        });
    }

    public function messages()
    {
        return [
            'campaign_name.required'         => 'Campaign name is required.',
            'campaign_description.required'  => 'Campaign description is required.',
            'channel_type.required'          => 'Please select a channel type.',
            'channel_type.in'                => 'Invalid channel type selected.',

            // SMS
            'marketing_sms_body.required_if' => 'SMS body is required when SMS channel is selected.',
            'sender_id.required_if' => 'SMS Sender ID is required when SMS channel is selected.',

            // Email
            'marketing_from_email.required_if'      => 'From Email is required when Email channel is selected.',
            'marketing_from_name.required_if'      => 'From Name is required when Email channel is selected.',
            'marketing_cc_email.required_if'      => 'CC Email is required when Email channel is selected.',
            'marketing_cc_name.required_if'      => 'CC Name is required when Email channel is selected.',

            'marketing_email_header_banner.required_if' => 'The header banner image is required.',
            'marketing_email_header_banner.image' => 'The header banner must be an image (jpeg, jpg, png).',
            'marketing_email_header_banner.mimes' => 'The header banner image must be of type jpeg, jpg, or png.',
            'marketing_email_header_banner.max' => 'The header banner image size must not exceed 2MB.',
            'marketing_email_header_banner.dimensions' => 'The header banner image must be at least 650px in width, 208px in height, and no larger than 1950px in width, 624px in height.',

            'marketing_email_footer_image.required_if' => 'The footer image is required.',
            'marketing_email_footer_image.image' => 'The footer image must be an image (jpeg, jpg, png).',
            'marketing_email_footer_image.mimes' => 'The footer image must be of type jpeg, jpg, or png.',
            'marketing_email_footer_image.max' => 'The footer image size must not exceed 1MB.',
            'marketing_email_footer_image.dimensions' => 'The footer image dimensions must not exceed 150px in width and 100px in height.',

            'marketing_email_subject.required_if'      => 'Email subject is required when Email channel is selected.',
            'marketing_email_body.required_if'         => 'Email body is required when Email channel is selected.',
            'marketing_email_footer.required_if'         => 'Email Footer is required when Email channel is selected.',

            'marketing_custom_file.file'  => 'The uploaded file must be a valid file.',
            'marketing_custom_file.mimes' => 'Only PDF files are allowed.',
            'marketing_custom_file.max'   => 'The file size must not exceed 2MB.',

            // WhatsApp
            'marketing_whatsapp_body.required_if'  => 'WhatsApp message body is required when WhatsApp channel is selected.',
        ];
    }
}
