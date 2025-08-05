<?php

namespace App\Services;

use App\Models\Event;
use App\Models\TimeZone;
use Illuminate\Support\Facades\Storage;

class EventService
{
    public function createEvent($request)
    {
        $time_zone = TimeZone::where('id', $request->timezone)->first();
        $event = new Event();
        $event->eventName = $request->event_name;
        $event->eventEmail = $request->email;
        $event->startDate = $request->event_start;
        $event->endDate = $request->event_end;
        $event_date_time = convertToUTC($request->event_date_time, $time_zone->label);
        $event->eventDateTime = $event_date_time;
        $event->timeZone = $request->timezone;
        $event->venue = $request->event_venue;
        $event->country  = $request->event_country;
        $event->city = $request->event_city;
        $event->website = $request->event_website;
        $event->alert_type = $request->alert_type;
        $event->colour_code = $request->colour_code;
        $event->eventStatus = $request->event_status;

        $event->save();

        if (isset($request->event_banner)) {
            $imageName = 'image_' . time() . '_' . $event->id . '.' . $request->event_banner->extension();
            $request->event_banner->storeAs('/public/event_images/', $imageName);
            $event->eventImage = $imageName;
            $event->save();
        }
        return $event;
    }

    public function updateEvent($request)
    {
        $event = Event::findOrFail($request->event_id);
        $time_zone = TimeZone::where('id', $request->timezone)->first();
        $event_date_time = convertToUTC($request->event_date_time, $time_zone->label);
        $event->update([
            'eventName'      => $request->event_name,
            'eventEmail'           => $request->email,
            'startDate'     => $request->event_start,
            'endDate'       => $request->event_end,
            'eventDateTime' => $event_date_time,
            'timeZone'        => $request->timezone,
            'venue'     => $request->event_venue,
            'country'   => $request->event_country,
            'city'      => $request->event_city,
            'website'   => $request->event_website,
            'alert_type' => $request->alert_type,
            'colour_code' => $request->colour_code,
            'eventStatus'    => $request->event_status,
        ]);

        if ($request->hasFile('event_banner')) {

            if ($event->eventImage) {
                Storage::delete('public/event_images/' . $event->eventImage);
            }

            $imageName = 'image_' . time() . '_' . $event->id . '.' . $request->event_banner->extension();
            $request->event_banner->storeAs('/public/event_images/', $imageName);
            $event->eventImage = $imageName;
            $event->update(['eventImage' => $imageName]);
        }
        return $event;
    }
}
