<?php

namespace App\Http\Controllers\events;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TimeZone;
use App\Models\Country;
use App\Models\User;
use App\Models\Event;
use App\Services\EventService;
use App\Http\Requests\EventDetailsRequest;
use App\Models\EventStatus;

class EventController extends Controller
{
    private $eventService;
    public function __construct(EventService $eventService)
    {
        $this->eventService = $eventService;
    }

    public function index()
    {
        $events = Event::with('user')->get()->groupBy('eventStatus');
        return view('events.event-cards', compact('events'));
    }
    public function Create()
    {
        // echo 'hi';
        $countries = Country::all();
        $timezones = TimeZone::all();
        $users = User::all();
        return view('events.event-create', compact('countries', 'timezones', 'users'));
    }
    public function store(EventDetailsRequest $request)
    {
        $event = $this->eventService->createEvent($request);
        return response()->json([
            'status' => 'success',
            'message' => 'Event created successfully!',
            'event' => $event
        ]);
    }
    public function EventManageMent(Request $request)
    {
        $countries = Country::all();
        $timezones = TimeZone::all();
        $users = User::all();
        $event = Event::find($request->event_id);
        $time_zone = TimeZone::where('id', $event->timeZone)->first();
        return view('events.event-management', compact('countries', 'timezones', 'users', 'event', 'time_zone'));
    }
    public function update(EventDetailsRequest $request)
    {
        $event = $this->eventService->updateEvent($request);
        return response()->json([
            'status' => 'success',
            'message' => 'Event Updated successfully!',
            'event' => $event
        ]);
    }

    public function deleteEvent(Request $request)
    {
        try {
            $event = Event::find($request->event_id);
            if ($event) {
                $event->delete();
            };
        } catch (\Throwable $th) {
            return response()->json(['message' => 'failed']);
        }
        return response()->json(['message' => 'success']);
    }

    public function eventStatus(Request $request)
    {
        $statuses = EventStatus::with(['user', 'event'])
            ->where('event_id', $request->event_id)
            ->orderBy('created_at')
            ->get()
            ->map(function ($status) {
                return [
                    'id' => $status->id,
                    'status_description' => $status->status_description,
                    'created_at' => $status->created_at ? $status->created_at->diffForHumans() : 'Just now',
                    'user' => $status->user,
                    'event' => $status->event
                ];
            });

        return response()->json(['data' => $statuses]);
    }

    public function saveStatus(Request $request)
    {
        try {
            EventStatus::create([
                'event_id' => $request->event_id,
                'user_id' => $request->user_id,
                'status_description' => $request->status_description,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json(['message' => 'success']);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'failed',
                'error' => $th->getMessage(),
            ]);
        }
    }


    public function deleteStatus(Request $request)
    {
        try {
            $event = EventStatus::find($request->event_id);
            if ($event) {
                $event->delete();
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'failed']);
        }
        return response()->json(['message' => 'success']);
    }
}
