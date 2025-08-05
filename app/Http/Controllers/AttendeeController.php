<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FormData;
use App\Models\PreFillFormData;
use App\Models\Country;
use App\Models\Profession;
use App\Models\SessionTiming;
use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Bus\Batch;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class AttendeeController extends Controller
{
    public function viewRegistrationDetails(Request $request)
    {
        $unicode = $request->uni_code;
        $formdata = FormData::with('file')->where('unique_code', $unicode)->first();
        // echo '<pre>';
        // print_r($formdata);
        $event = Event::select('eventName', 'website', 'city', 'eventImage', 'colour_code')->where('id', $formdata->event_id)->first();
        if ($formdata) {
            return view('view-regdetails', compact('formdata', 'event'));
        } else {
            abort(403, 'Unauthorized');
        }
    }
}
