<?php

namespace App\Http\Controllers\form;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Country;
use App\Models\Profession;
use App\Models\SessionTiming;
use App\Models\FormTemplate;
use App\Models\Ticket;

class FormBuilderController extends Controller
{
    public function index()
    {
        return view('form-builder.form-templates-list');
    }
    public function Create()
    {
        return view('form-builder.form-builder-create');
    }
    public function RegistrationForm(Request $request)
    {
        $event_id = base64_decode($request->event_id);
        $ticket_id = base64_decode($request->ticket_id);
        $country = Country::all();
        $professions = Profession::where('event_id', $event_id)->get();
        $session_timings = SessionTiming::where('event_id', $event_id)->get();
        $ticket = Ticket::select('form_template_id')->where('id', $ticket_id)->first();
        $template = FormTemplate::where('id', $ticket->form_template_id)->first();
        return view('forms.reg-form', compact('country', 'professions', 'session_timings', 'event_id', 'ticket_id', 'template'));
    }
}
