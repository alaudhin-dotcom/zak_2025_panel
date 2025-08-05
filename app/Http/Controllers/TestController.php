<?php

namespace App\Http\Controllers;

use App\Imports\MultiSheetImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\EmailerName;
use App\Models\EmailerCount;
use App\Models\ZakwofEvent;
use App\Models\Bounce;
use App\Models\Unopen;
use App\Models\Unsubscribe;
use App\Models\Click;
use App\Models\Open;
use App\Models\EventUniqueEmailStat;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PKPass\PKPass;
use Illuminate\Support\Facades\Storage;

class TestController extends Controller
{
    public function testAppleWallet()
    {

        // Replace the parameters below with the path to your .p12 certificate and the certificate password!
        $path = base_path('Certificates.p12');
        $pass = new PKPass($path, 'MOHahj1VPXRf');
        $late_lon = explode(',', (string)'13.03906977489505, 80.25642925215494');
        $late = (float)trim($late_lon[0]);
        $lon = (float)trim($late_lon[1]);

        // echo $late .'<br>'. $lon;exit;

        // Pass content
        $data = [
            'description' => 'Zak Expo New Delhi 2024',
            'formatVersion' => 1,
            'organizationName' => 'Zak World of Façades',
            'passTypeIdentifier' => 'pass.com.zakwof.ticket', // Change this!
            'serialNumber' => '12345678',
            'teamIdentifier' => 'JZMC8NLH2R', // Change this!
            'eventTicket' => [
                // 'headerFields' => [
                //     [
                //         'key' => 'Event date',
                //         'label' => 'Event date',
                //         'value' => '05-07 Dec 2024',
                //         'textAlignment' => 'PKTextAlignmentLeft',
                //     ]
                // ],
                // 'primaryFields' => [
                //     [
                //         'key' => 'origin',
                //         'value' => 'event name',
                //         'label' => 'ATTENDEE',
                //         'textAlignment' => 'PKTextAlignmentRight',

                //     ]
                // ],
                'secondaryFields' => [
                    [
                        'key' => 'Attendee',
                        'label' => 'Attendee',
                        'value' => 'Syed Ahad Ahmed',
                    ],
                ],
                'auxiliaryFields' => [
                    [
                        'key' => 'Company',
                        'label' => 'Company',
                        'value' => 'Zak Exhibitions & Conferences PVT. LTD.',
                    ],
                ],
                'backFields' => [
                    [
                        'key' => 'attendeee',
                        'label' => 'Event',
                        'value' => 'Zak Expo New Delhi',
                    ],
                    [
                        'key' => 'attendeee',
                        'label' => 'Venue',
                        'value' => '2024-08-26T12:00:00Z',
                    ],
                    [
                        'key' => 'attendeee',
                        'label' => 'Date',
                        'value' => '05-07 December 2024',
                    ],
                    [
                        'key' => 'attendeee',
                        'label' => 'Name',
                        'value' => 'Syed Ahad Ahmed',
                    ],
                    [
                        'key' => 'attendeee',
                        'label' => 'Designation',
                        'value' => 'Director',
                    ],
                    [
                        'key' => 'attendeee',
                        'label' => 'Company',
                        'value' => 'Zak Exhibitions & Conferences PVT. LTD.',
                    ],
                    [
                        'key' => 'calendar',
                        'label' => 'Add this event to your calendar',
                        'value' => 'https://evt.to/emumoghiw',
                    ],
                    [
                        'key' =>  'Thank you for travelling easyJet ',
                        'label' =>  'About the Event',
                        'value' =>  'Zak World of Façades Turkey, September 26, 2024, Hilton Bosphorus, Istanbul, marking its 158th global and 3rd edition in Turkey, will focus on sustainable innovations and tackle construction industry challenges related to the building envelope. Attendees can expect to see the latest products & trends from renowned industry leaders.',
                    ]
                ],
            ],
            'barcode' => [
                'format' => 'PKBarcodeFormatQR',
                'message' => 'REG - 123',
                'messageEncoding' => 'iso-8859-1',
                'altText' => 'REG - 123',
            ],
            'expirationDate' => '2024-12-21T15:30:00Z',
            'foregroundColor' => '#000',
            'backgroundColor' => '#dcdcdc',
            'labelColor' => '#000',
            'locations' => [
                [
                    'latitude' => $late,
                    'longitude' => $lon,
                    'relevantText' => 'Concert Venue Location'
                ]
            ],
            'relevantDate' => '2024-12-21T15:30:00Z'
        ];
        $pass->setData($data);

        // $pass->addFile('lan/en.lproj/pass.strings', 'en.lproj/pass.strings');
        // $pass->addFile('lan/fr.lproj/pass.strings', 'fr.lproj/pass.strings');

        // Add files to the pass package
        $pass->addFile('images/icon.png');
        $pass->addFile('images/icon@2x.png');
        $pass->addFile('images/icon@3x.png');
        $pass->addFile('images/b_logo.png', 'logo.png');
        $pass->addFile('images/b_logo@2x.png', 'logo@2x.png');
        $pass->addFile('images/b_logo@3x.png', 'logo@3x.png');
        $pass->addFile('images/w_strip.png', 'strip.png');
        $fileName = '1_1234.pkpass';

        // Get the binary content of the pass
        $pkpassContent = $pass->create(false, false); // no echo, no auto file write

        // Store in Laravel's public disk (storage/app/public)
        Storage::disk('public')->put('users_apple_wallet/' . $fileName, $pkpassContent);
        // $downloadUrl = asset('storage/users_apple_wallet/' . $fileName);
        // echo $downloadUrl;
    }
    public function ImportSheets(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        $file = $request->file('file');
        $spreadsheet = IOFactory::load($file->getRealPath());
        $sheetNames = $spreadsheet->getSheetNames();

        // Required sheet order and names
        $requiredSheets = ['Opens', 'Clicks', 'Bounces', 'Unopens', 'Unsubscribes'];
        if ($sheetNames !== $requiredSheets) {
            return back()->with('error', 'Sheet names must be exactly: Opens, Clicks, Bounces, Unopens, Unsubscribes in that order.');
        }
        $fileName = $file->getClientOriginalName(); // 👈 gets original uploaded file name
        // echo $fileName;
        // exit;
        $emailername = new EmailerName();
        $emailername->wof_event_id = $request->zakwof_events;
        $emailername->emailer_name = $request->emailer_name;
        $emailername->emailer_date = $request->emailer_date;
        $emailername->save();

        $rowCounts = [];
        foreach ($requiredSheets as $sheetName) {
            $sheet = $spreadsheet->getSheetByName($sheetName);
            $highestRow = $sheet->getHighestDataRow();
            $rowCounts[$sheetName] = max(0, $highestRow - 1); // Avoid negatives
        }

        EmailerCount::create([
            'campaign_id' => $emailername->id,
            'campaign_name' => $request->emailer_name,
            'file_name' => $fileName,
            'opens_count' => $rowCounts['Opens'],
            'clicks_count' => $rowCounts['Clicks'],
            'bounces_count' => $rowCounts['Bounces'],
            'unopens_count' => $rowCounts['Unopens'],
            'unsubscribes_count' => $rowCounts['Unsubscribes'],
        ]);


        $eventId = $request->zakwof_events;
        $emailer_id = $emailername->id;

        Excel::import(new MultiSheetImport($eventId, $emailer_id, $fileName), $file);

        return back()->with('success', 'All sheets imported successfully!');
    }
    public function ImportView(Request $request)
    {
        $zakwof_events = DB::table('zakwof_events')->select('id', 'zakwof_post_id', 'post_title', 'post_name', 'event_venue')->orderBy('id', 'DESC')->get();
        // echo '<pre>';
        // print_r($zakwof_events);
        $email_counts = EmailerCount::orderBy('id', 'DESC')->get();
        return view('excel-view', compact('zakwof_events', 'email_counts'));
    }
    public function ReportView(Request $request)
    {
        $zakwof_events = DB::table('zakwof_events')->select('id', 'zakwof_post_id', 'post_title', 'post_name', 'event_venue')->orderBy('id', 'DESC')->get();
        // echo '<pre>';
        // print_r($zakwof_events);
        // $email_counts = EmailerCount::orderBy('id', 'DESC')->get();
        return view('report-view', compact('zakwof_events'));
    }
    public function GetEventReport(Request $request)
    {
        $event_id = $request->zakwof_events;
        // echo $event_id;
        $zakwof_events = DB::table('zakwof_events')->select('id', 'zakwof_post_id', 'post_title', 'post_name', 'event_venue')->orderBy('id', 'DESC')->get();
        $campaign_names = EmailerName::with(['zakwof_event', 'emailer_count'])->where('wof_event_id', $event_id)->get();
        // echo '<pre>';
        // print_r($zakwof_events);
        // exit;
        // $email_counts = EmailerCount::orderBy('id', 'DESC')->get();
        return view('report-view', compact('campaign_names', 'zakwof_events', 'event_id'));
    }
    public function GetEventWiseUniqueEmailReport(Request $request)
    {
        // echo $request->zwof_event_id;
        // $data = Bounce::select('email', DB::raw('COUNT(*) as bounce_total'))
        //     ->where('event_id', $request->zwof_event_id)->whereNotNull('email')
        //     ->groupBy('email')
        //     ->get();
        // echo $data;
        $bounce_data = Bounce::select('email')->where('event_id', $request->zwof_event_id)->whereNotNull('email')->pluck('email')
            ->toArray();
        $open_data = Open::select('email')->where('event_id', $request->zwof_event_id)->whereNotNull('email')->pluck('email')
            ->toArray();
        $unopen_data = Unopen::select('email')->where('event_id', $request->zwof_event_id)->whereNotNull('email')->pluck('email')
            ->toArray();
        $unsubscribe_data = Unsubscribe::select('email')->where('event_id', $request->zwof_event_id)->whereNotNull('email')->pluck('email')
            ->toArray();
        $click_data = Click::select('email')->where('event_id', $request->zwof_event_id)->whereNotNull('email')->pluck('email')
            ->toArray();
        // print_r($bounce_data);

        $merged_ones = array_unique(array_merge($bounce_data, $open_data, $unopen_data, $unsubscribe_data, $click_data));
        // // print_r($merged_one);
        // $counts = [];
        // foreach ($merged_ones as $merged_one) {
        //     echo $merged_one . '<br>';
        //     // $counts['bounce'] = Unsubscribe::select('email', DB::raw('COUNT(*) as bounce_total'))->where('email', $merged_one)->where('event_id', $request->zwof_event_id)->whereNotNull('email')->groupBy('email')->get();
        // }
        // print_r($counts);

        foreach (array_chunk($merged_ones, 1000) as $chunk) {
            $counts = [];

            // $counts['bounce'] = Bounce::where('event_id', $request->zwof_event_id)
            //     ->whereIn('email', $chunk)->select('email', DB::raw('COUNT(*) as count'))
            //     ->groupBy('email')->pluck('count', 'email')->toArray();

            // $counts['open'] = Open::where('event_id', $request->zwof_event_id)
            //     ->whereIn('email', $chunk)->select('email', DB::raw('COUNT(*) as count'))
            //     ->groupBy('email')->pluck('count', 'email')->toArray();

            // $counts['unopen'] = Unopen::where('event_id', $request->zwof_event_id)
            //     ->whereIn('email', $chunk)->select('email', DB::raw('COUNT(*) as count'))
            //     ->groupBy('email')->pluck('count', 'email')->toArray();

            // $counts['unsubscribe'] = Unsubscribe::where('event_id', $request->zwof_event_id)
            //     ->whereIn('email', $chunk)->select('email', DB::raw('COUNT(*) as count'))
            //     ->groupBy('email')->pluck('count', 'email')->toArray();

            $counts['click'] = Click::where('event_id', $request->zwof_event_id)
                ->whereIn('email', $chunk)->select('email', DB::raw('COUNT(*) as count'))
                ->groupBy('email')->pluck('count', 'email')->toArray();

            foreach ($chunk as $email) {
                EventUniqueEmailStat::updateOrCreate(
                    [
                        'event_id' => $request->zwof_event_id,
                        'email' => $email
                    ],
                    [
                        // 'bounce_count' => $counts['bounce'][$email] ?? 0,
                        // 'open_count' => $counts['open'][$email] ?? 0,
                        // 'unopen_count' => $counts['unopen'][$email] ?? 0,
                        // 'unsubscribe_count' => $counts['unsubscribe'][$email] ?? 0,
                        'click_c' => $counts['click'][$email] ?? 0,
                    ]
                );
            }
        }
    }
}
