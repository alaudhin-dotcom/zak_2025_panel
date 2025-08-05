<?php

use Carbon\Carbon;
use App\Models\FormData;
use App\Models\FormDataFile;
use App\Models\Event;

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Label\LabelAlignment;
use Endroid\QrCode\Label\Font\OpenSans;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Support\Facades\Storage;
use App\Models\Profession;
use App\Models\SessionTiming;

if (!function_exists('convertToUTC')) {
    function convertToUTC($datetime, $timezone)
    {
        preg_match('/\)\s([^()]+)\s\(/', $timezone, $matches);
        $converted_timezone = isset($matches[1]) ? str_replace(' ', '_', trim($matches[1])) : 'UTC';
        return Carbon::createFromFormat('Y-m-d H:i', $datetime, $converted_timezone)
            ->setTimezone('UTC')
            ->toDateTimeString();  // Return in UTC format
    }
}
if (!function_exists('convertFromUTC')) {
    function convertFromUTC($utcDatetime, $timezone)
    {
        preg_match('/\)\s([^()]+)\s\(/',  $timezone, $matches);
        $converted_timezone = isset($matches[1]) ? str_replace(' ', '_', trim($matches[1])) : 'UTC';

        return Carbon::parse($utcDatetime)
            ->setTimezone($converted_timezone)
            ->format('Y-m-d H:i');
    }
}
if (!function_exists('generate_reg_number')) {
    function generate_reg_number($event_id)
    {
        $serialNumberCount = FormData::where('event_id', $event_id)
            ->whereNotNull('serial_no')
            ->count();
        do {
            $serialNumberCount++;
            $serialNumber = 'REG-' . $serialNumberCount;
            $exists = FormData::where('event_id', $event_id)
                ->where('serial_no', $serialNumber)
                ->exists();
        } while ($exists);

        return $serialNumber;
    }
}
if (!function_exists('generate_qr_image')) {
    function generate_qr_image($user)
    {
        $builder = new Builder(
            writer: new PngWriter(),
            writerOptions: [],
            validateResult: false,
            data: $user->serial_no,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 1000,
            margin: 10,
            roundBlockSizeMode: RoundBlockSizeMode::Margin,
            logoPath: public_path('/300x300.jpg'),
            logoResizeToWidth: 150,
            logoPunchoutBackground: true,
            labelText: $user->serial_no,
            labelFont: new OpenSans(50),
            labelAlignment: LabelAlignment::Center
        );

        $result = $builder->build();

        $imageData = $result->getString();

        $filename = 'qr_' . $user->event_id . "_" . $user->id . '_' . time() . '.png';
        $path = 'users-qr-image/' . $filename;
        Storage::disk('public')->makeDirectory('users-qr-image');
        Storage::disk('public')->put($path, $imageData);

        $formData = FormData::where('id', $user->id)->first();
        @$short_code = generate_short_code();   // unique code generated
        if (isset($formData->id)) {
            $formData->unique_code = $short_code;
            $formData->save();  // unique code saved in formdata

            FormDataFile::updateOrCreate(
                [
                    'form_data_id' => $formData->id
                ], // condition
                [
                    'form_data_id' => $formData->id,
                    'qrcode_image_path' => $path
                ]
            );
        }
    }
}
if (!function_exists('generate_short_code')) {
    function generate_short_code()
    {
        do {
            $letters = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';
            // $digits = '234567890';
            $randomString = '';
            for ($i = 0; $i < 6; $i++) {
                $randomString .= $letters[rand(0, strlen($letters) - 1)];
            }
            $rand = $randomString . 'z';
        } while (checkShortCodeExist($rand));
        return $rand;
    }
}
if (!function_exists('checkShortCodeExist')) {
    function checkShortCodeExist($rand)
    {
        return FormData::where('unique_code', $rand)->exists();
    }
}
if (!function_exists('placeholder_replace')) {
    function placeholder_replace($user, $event)
    {
        $data = array();
        $profession_name = '';
        if ($user->profession) {
            $profession = Profession::select('name')->where('id', $user->profession)->first();
            $profession_name =  $profession->name;
        } else {
            $profession_name =  $user->profession_custom;
        }
        $domain = $event->default_url ? $event->default_url : 'https://zak.sg/';
        $reg_link = $domain . $user->unique_code;
        $session_name = SessionTiming::select('name')->where('id', $user->session)->first();
        $data['placeholders'] = ['{reg_no}', '{email}', '{title}', '{name}', '{designation}', '{company}', '{mobile}', '{website}', '{profession}', '{session}', '{qr_link}'];
        $data['placeholder_values'] = [@$user->serial_no, @$user->email, @$user->title, @$user->first_name . ' ' . @$user->last_name, @$user->designation, @$user->organization, @$user->phone, @$user->website, @$profession_name, @$session_name->name, @$reg_link];
        return $data;
    }
}
