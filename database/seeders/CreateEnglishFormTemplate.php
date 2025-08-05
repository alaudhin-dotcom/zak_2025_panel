<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\FormTemplate;

class CreateEnglishFormTemplate extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fieldData = [
            'email' => [
                'label' => 'Email',
                'placeholder' => 'Enter Email',
                'validation_1' => 'Email cannot be empty',
                'validation_2' => 'Invalid Email',
                'validation_3' => 'The given email has been already registered with us for this event.',
            ],
            'title' => [
                'label' => 'Title',
                'placeholder' => 'Select Title',
                'validation' => 'Title cannot be empty',
            ],
            'f_name' => [
                'label' => 'First Name',
                'placeholder' => 'Enter First Name',
                'validation_1' => 'First Name cannot be empty',
                'validation_2' => 'First Name can have only a maximum of 50 characters/numbers',
            ],
            'l_name' => [
                'label' => 'Last Name',
                'placeholder' => 'Enter Last Name',
                'validation_1' => 'Last Name cannot be empty',
                'validation_2' => 'Last Name can have only a maximum of 50 characters/numbers',
            ],
            'designation' => [
                'label' => 'Designation',
                'placeholder' => 'Enter Designation',
                'validation_1' => 'Designation cannot be empty',
                'validation_2' => 'Designation can have only a maximum of 50 characters/numbers',
            ],
            'organization' => [
                'label' => 'Organization',
                'placeholder' => 'Enter Organization',
                'validation_1' => 'Organization cannot be empty',
                'validation_2' => 'Organization can have only a maximum of 50 characters/numbers',
            ],
            'address' => [
                'label' => 'Address',
                'placeholder' => 'Enter Address',
                'validation_1' => 'Organization cannot be empty',
                'validation_2' => 'Address can have only a maximum of 100 characters/numbers',
            ],
            'city' => [
                'label' => 'City',
                'placeholder' => 'Enter City',
                'validation_1' => 'City cannot be empty',
                'validation_2' => 'City can have only a maximum of 50 characters/numbers',
            ],
            'country' => [
                'label' => 'Country'
            ],
            'pin_code' => [
                'label_1' => 'Pin Code',
                'label_2' => 'Postal Code',
                'placeholder_1' => 'Enter Pin Code',
                'placeholder_2' => 'Enter Postal Code',
                'validation_1' => 'Pin Code cannot be empty',
                'validation_2' => 'Postal Code cannot be empty',
                'validation_3' => 'Pin Code can have only a maximum of 50 characters/numbers',
                'validation_4' => 'Postal Code can have only a maximum of 50 characters/numbers',
            ],
            'mobile' => [
                'label' => 'Mobile number',
                'placeholder' => 'Enter Mobile number',
                'validation_1' => 'Mobile Number cannot be empty',
                'validation_2' => 'Mobile Number should be in the range of 6-11 in length.',
                'validation_3' => 'Mobile Number should be numeric and not start with 0 and be in the range of 6-11.'
            ],
            'landline' => [
                'label' => 'Landline',
                'placeholder' => 'Enter Landline',
                'validation_1' => 'Landline cannot be empty',
                'validation_2' => 'Landline can have only a maximum of 11 characters/numbers'
            ],
            'website' => [
                'label' => 'Website',
                'placeholder' => 'Enter Website',
                'validation_1' => 'Website cannot be empty',
                'validation_2' => 'Website can have only a maximum of 50 characters/numbers',
            ],
            'profession' => [
                'label' => 'Profession',
                'placeholder' => 'Select Profession',
                'validation' => 'Profession cannot be empty',
            ],
            'nationality' => [
                'label' => 'Nationality',
                'placeholder' => 'Select Nationality',
                'validation' => 'Nationality cannot be empty',
            ],
            'city_of_residence' => [
                'label' => 'City of Residence',
                'placeholder' => 'Enter City of Residence',
                'validation_1' => 'City of Residence cannot be empty',
                'validation_2' => 'City of Residence can have only a maximum of 50 characters/numbers',
            ],
            'session' => [
                'label' => 'Session',
                'placeholder' => 'Select Session',
                'validation' => 'Session cannot be empty',
            ],
            'aia_number' => [
                'label' => 'AIA Number',
                'placeholder' => 'Earn 8 AIA credits, enter your AIA number',
            ],
            'wait_message' => [
                'label' => 'Loading...'
            ],
            'prev' => [
                'label' => 'Previous'
            ],
            'next' => [
                'label' => 'Next'
            ],
            'submit' => [
                'label' => 'Submit'
            ],
            'thank_you' => [
                'label' => 'Your registration for Zak World of Façades {event_name} has been successfully recorded. Please check your registered email address for further instructions. If not, check your spam folder once.'
            ]
        ];

        FormTemplate::create([
            'language_name' => 'English',
            'language_code' => 'en',
            'form_name' => 'Full English Form Template',
            'field_data' => $fieldData,
        ]);
    }
}
