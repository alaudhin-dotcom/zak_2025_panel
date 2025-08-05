<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Ticket;
use App\Models\TimeZone;
use App\Models\TicketPermission;
use App\Models\TicketTemplate;
use App\Models\WalletTemplate;
use Illuminate\Support\Facades\Storage;

class TicketService
{
    public function createTicket($request)
    {
        $time_zone = TimeZone::where('id', $request->ticket_timezone)->first();
        $start_datetime_utc = convertToUTC($request->ticket_start_date_time, $time_zone->label);
        $end_datetime_utc = convertToUTC($request->ticket_end_date_time, $time_zone->label);

        $ticket = new Ticket();
        $ticket->event_id = $request->event_id;
        $ticket->ticket_name = $request->ticket_name;
        $ticket->form_template_id = $request->form_template_id;
        $ticket->ticket_category = $request->ticket_category;
        $ticket->ticket_type = $request->ticket_type;
        $ticket->sms_sender_id = $request->sender_id;
        $ticket->from_email = $request->ticket_from_email;
        $ticket->from_name  = $request->ticket_from_name;
        $ticket->cc_email = $request->ticket_cc_email;
        $ticket->cc_name = $request->ticket_cc_name;
        $ticket->start_datetime = $start_datetime_utc;
        $ticket->end_datetime = $end_datetime_utc;

        $ticket->save();
        if ($request->has('permissions') && is_array($request->permissions)) {
            TicketPermission::create([
                'event_id' => $request->event_id,
                'ticket_id' => $ticket->id,
                'ticket_type' => $request->ticket_type,
                'permission' => json_encode($request->permissions)
            ]);
        }

        return $ticket;
    }

    public function updateTicket($request)
    {
        $time_zone = TimeZone::where('id', $request->ticket_timezone)->first();
        $start_datetime_utc = convertToUTC($request->ticket_start_date_time, $time_zone->label);
        $end_datetime_utc = convertToUTC($request->ticket_end_date_time, $time_zone->label);

        $ticket = Ticket::findOrFail($request->ticket_id);
        $ticket->update([
            'ticket_name'      => $request->ticket_name,
            'form_template_id'         => $request->form_template_id,
            'ticket_category'     => $request->ticket_category,
            'ticket_type'       => $request->ticket_type,
            'sms_sender_id' => $request->sender_id,
            'from_email' => $request->ticket_from_email,
            'from_name'        => $request->ticket_from_name,
            'cc_email'     => $request->ticket_cc_email,
            'cc_name'   => $request->ticket_cc_name,
            'start_datetime'      => $start_datetime_utc,
            'end_datetime'   => $end_datetime_utc
        ]);
        if ($request->has('permissions') && is_array($request->permissions)) {
            $ticketpermission = TicketPermission::where('ticket_id', $request->ticket_id)
                ->where('event_id', $request->event_id)
                ->first();
            if ($ticketpermission) {
                $ticketpermission->update([
                    'ticket_type' => $request->ticket_type,
                    'permission' => json_encode($request->permissions)
                ]);
            } else {
                TicketPermission::create([
                    'ticket_id' => $request->ticket_id,
                    'event_id' => $request->event_id,
                    'ticket_type' => $request->ticket_type,
                    'permission' => json_encode($request->permissions),
                ]);
            }
        }

        return $ticket;
    }
    public function StoreTicketTemplateDetails($request)
    {
        $form_status = $request->form_submission_status;
        switch ($form_status) {
            case 'ack_sms':
                $data = [
                    'ack_sms_content' => trim($request->ack_sms_body)
                ];
                break;
            case 'ack_email':
                $data = [
                    'ack_subject' => $request->ack_email_subject,
                    'ack_email_body' => $request->ack_email_body,
                    'ack_email_footer' => $request->ack_email_footer
                ];
                break;
            case 'ack_whatsapp':
                $data = [
                    'ack_whatsapp_content' => trim($request->ack_whatsapp_body)
                ];
                break;
            case 'con_sms':
                $data = [
                    'con_sms_content' => trim($request->con_sms_body)
                ];
                break;
            case 'con_email':
                $data = [
                    'con_subject' => $request->con_email_subject,
                    'calendar_code' => $request->add_to_event_code,
                    'share_url' => $request->share_url,
                    'con_email_body' => $request->con_email_body,
                    'con_email_footer' => $request->con_email_footer
                ];
                break;
            case 'con_whatsapp':
                $data = [
                    'con_whatsapp_content' => $request->con_whatsapp_body
                ];
                break;
            case 'reg_sms':
                $data = [
                    'reg_sms_content' => trim($request->reg_sms_body)
                ];
                break;
            case 'reg_email':
                $data = [
                    'reg_subject' => $request->reg_email_subject,
                    'reg_email_body' => $request->reg_email_body,
                    'reg_email_footer' => $request->reg_email_footer
                ];
                break;
            case 'reg_whatsapp':
                $data = [
                    'reg_whatsapp_content' => trim($request->reg_whatsapp_body)
                ];
                break;
            case 'pass_1':
                $data = [
                    'pass_1_file_name' => $request->pass_1_file_name,
                ];
                break;

            default:
                $data = [];
                break;
        }
        $ticket_template = TicketTemplate::updateOrCreate(
            [
                'event_id' => $request->event_id,
                'ticket_id' => $request->ticket_id
            ], // condition
            $data
        );
        if ($request->hasFile('ack_email_header_banner')) {

            if (@$ticket_template->ack_email_header_banner) {
                Storage::delete('public/ticket-template/' . @$ticket_template->ack_email_header_banner);
            }

            $imageName = 'ack_email_header_' . time() . '_' . $ticket_template->id . '.' . $request->ack_email_header_banner->extension();
            $request->ack_email_header_banner->storeAs('/public/ticket-template/', $imageName);
            $ticket_template->update(['ack_email_header_banner' => $imageName]);
        }
        if ($request->hasFile('ack_email_footer_image')) {

            if (@$ticket_template->ack_email_footer_image) {
                Storage::delete('public/ticket-template/' . @$ticket_template->ack_email_footer_image);
            }

            $imageName = 'ack_email_footer_' . time() . '_' . $ticket_template->id . '.' . $request->ack_email_footer_image->extension();
            $request->ack_email_footer_image->storeAs('/public/ticket-template/', $imageName);
            $ticket_template->update(['ack_email_footer_image' => $imageName]);
        }
        if ($request->hasFile('con_email_header_banner')) {

            if (@$ticket_template->con_email_header_banner) {
                Storage::delete('public/ticket-template/' . @$ticket_template->con_email_header_banner);
            }

            $imageName = 'con_email_header_' . time() . '_' . $ticket_template->id . '.' . $request->con_email_header_banner->extension();
            $request->con_email_header_banner->storeAs('/public/ticket-template/', $imageName);
            $ticket_template->update(['con_email_header_banner' => $imageName]);
        }
        if ($request->hasFile('con_email_footer_image')) {

            if (@$ticket_template->con_email_footer_image) {
                Storage::delete('public/ticket-template/' . @$ticket_template->con_email_footer_image);
            }

            $imageName = 'con_email_footer_' . time() . '_' . $ticket_template->id . '.' . $request->con_email_footer_image->extension();
            $request->con_email_footer_image->storeAs('/public/ticket-template/', $imageName);
            $ticket_template->update(['con_email_footer_image' => $imageName]);
        }
        if ($request->hasFile('reg_email_header_banner')) {

            if (@$ticket_template->reg_email_header_banner) {
                Storage::delete('public/ticket-template/' . @$ticket_template->reg_email_header_banner);
            }

            $imageName = 'reg_email_header_' . time() . '_' . $ticket_template->id . '.' . $request->reg_email_header_banner->extension();
            $request->reg_email_header_banner->storeAs('/public/ticket-template/', $imageName);
            $ticket_template->update(['reg_email_header_banner' => $imageName]);
        }
        if ($request->hasFile('reg_email_footer_image')) {

            if (@$ticket_template->reg_email_footer_image) {
                Storage::delete('public/ticket-template/' . @$ticket_template->reg_email_footer_image);
            }

            $imageName = 'reg_email_footer_' . time() . '_' . $ticket_template->id . '.' . $request->reg_email_footer_image->extension();
            $request->reg_email_footer_image->storeAs('/public/ticket-template/', $imageName);
            $ticket_template->update(['reg_email_footer_image' => $imageName]);
        }
        if ($request->hasFile('pass_1_header_banner')) {

            if (@$ticket_template->pass_1_header_banner) {
                Storage::delete('public/ticket-template/' . @$ticket_template->pass_1_header_banner);
            }

            $imageName = 'pass_1_header_' . time() . '_' . $ticket_template->id . '.' . $request->pass_1_header_banner->extension();
            $request->pass_1_header_banner->storeAs('/public/ticket-template/', $imageName);
            $ticket_template->update(['pass_1_header_image' => $imageName]);
        }
        if ($request->hasFile('pass_1_footer_image')) {

            if (@$ticket_template->pass_1_footer_image) {
                Storage::delete('public/ticket-template/' . @$ticket_template->pass_1_footer_image);
            }

            $imageName = 'pass_1_footer_' . time() . '_' . $ticket_template->id . '.' . $request->pass_1_footer_image->extension();
            $request->pass_1_footer_image->storeAs('/public/ticket-template/', $imageName);
            $ticket_template->update(['pass_1_footer_image' => $imageName]);
        }
        return $ticket_template;
    }
    public function StoreWalletTemplateDetails($request)
    {
        $form_status = $request->form_submission_status;
        switch ($form_status) {
            case 'apple_pass':
                $data = [
                    'text_color' => $request->text_color,
                    'event_description' => $request->event_description,
                    'agenda_url' => $request->latest_agenda,
                    'venue_link' => $request->venue_link,
                    'calendar_link' => $request->calendar_link,
                    'latitude_longitude' => $request->lat_lon,
                    'about_event' => $request->about_event,
                    'bgcolor' => $request->bgcolor,
                    'text_color' => $request->text_color,
                ];
                break;
            default:
                $data = [];
                break;
        }
        $wallet_template = WalletTemplate::updateOrCreate(
            [
                'event_id' => $request->event_id,
                'ticket_id' => $request->ticket_id
            ], // condition
            $data
        );
        if ($request->hasFile('apple_wallet_banner')) {

            if (@$wallet_template->apple_header_banner) {
                Storage::delete('public/ticket-template/' . @$wallet_template->apple_header_banner);
            }

            $imageName = 'apple_wallet_header_' . time() . '_' . $wallet_template->id . '.' . $request->apple_wallet_banner->extension();
            $request->apple_wallet_banner->storeAs('/public/ticket-template/', $imageName);
            $wallet_template->update(['apple_header_banner' => $imageName]);
        }
        return $wallet_template;
    }
}
