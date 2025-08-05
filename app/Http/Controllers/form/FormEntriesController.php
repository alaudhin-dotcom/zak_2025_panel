<?php

namespace App\Http\Controllers\Form;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FormData;
use App\Models\PreFillFormData;
use App\Models\Country;
use App\Models\Profession;
use App\Models\SessionTiming;
use App\Models\Ticket;
use App\Models\TicketPermission;
use App\Models\SmsEmailWhatsappReport;
use Illuminate\Bus\Batch;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;
use App\Jobs\SendEmailJob;
use App\Jobs\SendSmsJob;
use App\Jobs\SendWhatsAppJob;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\EventRegistrationDetails;
use Carbon\Carbon;

class FormEntriesController extends Controller
{
    public function index(Request $request)
    {
        $event_id = $request->event_id;
        $country = Country::all();
        $professions = Profession::where('event_id', $event_id)->get();
        $session_timings = SessionTiming::where('event_id', $event_id)->get();
        return view('forms.form-data', compact('event_id', 'country', 'professions', 'session_timings'));
    }
    public function GetFormData(Request $request)
    {
        $event_id = $request->event_id;
        $ticket = Ticket::where('event_id', $event_id)->first();
        // echo $event_id;
        $query = FormData::with(['professionRelation', 'sessionTiming', 'country_name'])->where('event_id', @$event_id)->where('ticket_id', @$ticket->id)->whereNotNull('serial_no');
        // echo '<pre>';
        // print_r($query->get());
        // exit;
        $totalData =  $query->count();              // total before search

        // Search (optional)
        if ($search = $request->input('search.value')) {
            $query->where(function ($q) use ($search) {
                $q->where('serial_no', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('designation', 'like', "%{$search}%")
                    ->orWhere('organization', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('country', 'like', "%{$search}%")
                    ->orWhere('pincode', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('landline', 'like', "%{$search}%")
                    ->orWhere('website', 'like', "%{$search}%")
                    ->orWhere('profession', 'like', "%{$search}%")
                    ->orWhere('session', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%");
                // Add more columns as needed
            });
        }
        if ($request->has('statuses') && is_array($request->statuses)) {
            $query->whereIn('status', $request->statuses);
        }
        $orderColumnIndex = $request->input('order.0.column'); // column index
        $orderDirection = $request->input('order.0.dir');      // asc or desc
        $orderColumnName = $request->input("columns.$orderColumnIndex.name");

        // Apply sorting
        if ($orderColumnName) {
            $query->orderBy($orderColumnName, $orderDirection);
        }


        $filteredData = $query->count();           // total after filtering

        // Pagination
        $data = $query->skip($request->start)
            ->take($request->length)
            ->orderBy('id', 'DESC')
            ->get()
            ->map(function ($item) {
                $profession = !empty($item->profession_custom)
                    ? $item->profession_custom
                    : $item->professionRelation?->name;

                return [
                    'id'       => $item->id,
                    'event_id'       => $item->event_id,
                    'ticket_id'       => $item->ticket_id,
                    'status'       => $item->status,
                    'serial_no'       => $item->serial_no,
                    'email'       => $item->email,
                    'title'       => $item->title,
                    'full_name'       => trim($item->first_name . ' ' . $item->last_name),
                    'designation'       => $item->designation,
                    'organization'       => $item->organization,
                    'address'       => $item->address,
                    'city'       => $item->city,
                    'country'       => $item->country_name?->name ?? '',
                    'pincode'       => $item->pincode,
                    'phone'       => $item->phone,
                    'landline'       => $item->landline,
                    'website'       => $item->website,
                    'aia_number'       => $item->aia_number,
                    'city_of_residance'       => $item->city_of_residance,
                    'registered_at'       => $item->registered_at,
                    'ip_address'       => $item->ip_address,
                    'comments'       => $item->comments,
                    'leads'       => $item->leads,
                    'profession_name' => $profession ?? '', // Related model
                    'session_name'    => $item->sessionTiming?->name ?? '',
                    'action'    => '<div class="btn-group">
            <button type="button" class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="bx bx-dots-vertical-rounded"></i></button>
            <ul class="dropdown-menu dropdown-menu-end" style="">
              <li><a class="dropdown-item view_delegate" href="javascript:void(0);" id="' . $item->id . '" >View</a></li>
              <li><a class="dropdown-item edit_delegate" href="javascript:void(0);" id="' . $item->id . '" >Edit</a></li>
            </ul>
          </div>',
                ];

                // return $data;
            });

        return response()->json([
            'draw' => intval($request->draw),
            'recordsTotal' => $totalData,
            'recordsFiltered' => $filteredData,
            'data' => $data,
        ]);
    }
    public function FormDataAction(Request $request)
    {
        $action_status = $request->action_status;
        $userIds  = $request->ids;
        $query = FormData::with(['professionRelation', 'sessionTiming', 'country_name'])->whereIn('id', $userIds);
        switch ($action_status) {
            case 'approve':
                $datas = $query->where('status', 1)->get();
                FormData::whereIn('id', $datas->pluck('id'))
                    ->update(['status' => 2]);
                $jobs = [];

                foreach ($datas as $user) {
                    generate_qr_image($user);
                    if ($request->boolean('sendSMS')) {
                        $jobs[] = new SendSmsJob($user);
                    }
                    if ($request->boolean('sendEmail')) {
                        $jobs[] = new SendEmailJob($user);
                    }
                    if ($request->boolean('sendWhatsapp')) {
                        $jobs[] = new SendWhatsAppJob($user);
                    }
                }

                $batch = Bus::batch($jobs)
                    ->name('Send Confirmation')
                    ->then(function ($batch) {
                        Log::info("Batch {$batch->id} completed successfully.");
                    })
                    ->catch(function ($batch, $e) {
                        Log::error("Batch {$batch->id} failed: " . $e->getMessage());
                    })
                    ->finally(function ($batch) {
                        Log::info("Batch {$batch->id} finished (success or failure).");
                    })
                    ->dispatch();

                return response()->json([
                    'message' => 'Users approved and jobs dispatched.',
                    'batch_id' => $batch->id,
                    'user_count' => $datas->count(),
                ]);


                break;
            case 'reject':
                $datas = $query->whereIn('status', [1, 2])->get();
                FormData::whereIn('id', $datas->pluck('id'))
                    ->update(['status' => 3]);
                $jobs = [];

                foreach ($datas as $user) {
                    if ($request->boolean('sendSMS')) {
                        $jobs[] = new SendSmsJob($user);
                    }
                    if ($request->boolean('sendEmail')) {
                        $jobs[] = new SendEmailJob($user);
                    }
                    if ($request->boolean('sendWhatsapp')) {
                        $jobs[] = new SendWhatsAppJob($user);
                    }
                }

                $batch = Bus::batch($jobs)
                    ->name('Send Reject')
                    ->then(function ($batch) {
                        Log::info("Batch {$batch->id} completed successfully.");
                    })
                    ->catch(function ($batch, $e) {
                        Log::error("Batch {$batch->id} failed: " . $e->getMessage());
                    })
                    ->finally(function ($batch) {
                        Log::info("Batch {$batch->id} finished (success or failure).");
                    })
                    ->dispatch();

                return response()->json([
                    'message' => 'Users Rejected and jobs dispatched.',
                    'batch_id' => $batch->id,
                    'user_count' => $datas->count(),
                ]);
                break;
            case 'resend-notification':
                $datas = $query->whereIn('status', [1, 2, 3])->get();
                $jobs = [];

                foreach ($datas as $user) {
                    if ($request->boolean('sendSMS')) {
                        $jobs[] = new SendSmsJob($user);
                    }
                    if ($request->boolean('sendEmail')) {
                        $jobs[] = new SendEmailJob($user);
                    }
                    if ($request->boolean('sendWhatsapp')) {
                        $jobs[] = new SendWhatsAppJob($user);
                    }
                }

                $batch = Bus::batch($jobs)
                    ->name('Resend Job')
                    ->then(function ($batch) {
                        Log::info("Batch {$batch->id} completed successfully.");
                    })
                    ->catch(function ($batch, $e) {
                        Log::error("Batch {$batch->id} failed: " . $e->getMessage());
                    })
                    ->finally(function ($batch) {
                        Log::info("Batch {$batch->id} finished (success or failure).");
                    })
                    ->dispatch();

                return response()->json([
                    'message' => 'Resend Notification and jobs dispatched.',
                    'batch_id' => $batch->id,
                    'user_count' => $datas->count(),
                ]);
                break;
            case 'delete':
                $datas = $query->delete();
                return response()->json(['message' => 'Selected users deleted successfully']);
                break;
            case 'regenerate-ticket-pass':
                break;
            case 'bulk-download-pass2':
                break;
            default:
                return response()->json([
                    'message' => 'Invalid action',
                ], 400);
        }
    }

    public function checkEmail(EventRegistrationDetails $request)
    {
        // if ($request->ajax()) {
        $event_id = $request->event_id;
        $ticket_id = $request->ticket_id;
        $email = $request->email;
        $formData = FormData::where('event_id', $event_id)->where('ticket_id', $ticket_id)->where('email', $email)->first();
        $prefill = PreFillFormData::where('email', $email)->first();
        $data = array();
        if ($formData && $formData->status !== 0) {
            $data['status'] = 'registered';
            return response()->json($data);
        }
        $current_date_time = Carbon::now();
        if ($formData === null) {
            $serial_no = generate_reg_number($event_id);
            $user = FormData::create([
                'event_id' => $event_id,
                'ticket_id' => $ticket_id,
                'serial_no' => $serial_no,
                'email' => $email,
                'status' => 0,
                'registered_at' => $current_date_time->toDateTimeString(),
            ]);
            $data['status'] = 'new';
            $encrypt_data = array(
                'user_id' => $user->id,
                'expires_at' => $current_date_time->addMinutes(15)->timestamp
            );
            $data['token'] = encrypt(json_encode($encrypt_data));
            // if ($prefill) {
            $pre_fill_data = array();
            $pre_fill_data['title'] = $formData->title ?? $prefill->title ?? null;
            $pre_fill_data['first_name'] = $formData->first_name ?? $prefill->first_name ?? null;
            $pre_fill_data['last_name'] = $formData->last_name ?? $prefill->last_name ?? null;
            $pre_fill_data['designation'] = $formData->designation ?? $prefill->designation ?? null;
            $pre_fill_data['organization'] = $formData->organization ?? $prefill->organization ?? null;
            $pre_fill_data['address'] = $formData->address ?? $prefill->address ?? null;
            $pre_fill_data['city'] = $formData->city ?? $prefill->city ?? null;
            $pre_fill_data['country'] = $formData->country ?? $prefill->country ?? null;
            $pre_fill_data['pincode'] = $formData->pincode ?? $prefill->pincode ?? null;
            $pre_fill_data['phone'] = $formData->phone ?? $prefill->phone ?? null;
            $pre_fill_data['landline'] = $formData->landline ?? $prefill->landline ?? null;
            $pre_fill_data['website'] = $formData->website ?? $prefill->website ?? null;
            $pre_fill_data['profession'] = $formData->profession ?? $prefill->profession ?? null;
            $pre_fill_data['profession_custom'] = $formData->profession_custom ?? $prefill->profession_custom ?? null;
            $pre_fill_data['session'] = $formData->session ?? $prefill->session ?? null;
            $data['pre_form_data'] = $pre_fill_data;
            // }
            return response()->json($data);
        } else if ($formData->status == 0) {
            $data['status'] = 'incomplete';
            $encrypt_data = array(
                'user_id' => $formData->id,
                'expires_at' => $current_date_time->addMinutes(15)->timestamp
            );
            $data['token'] = encrypt(json_encode($encrypt_data));
            // if ($prefill) {
            $pre_fill_data = array();
            $pre_fill_data['title'] = $formData->title ?? $prefill->title ?? null;
            $pre_fill_data['first_name'] = $formData->first_name ?? $prefill->first_name ?? null;
            $pre_fill_data['last_name'] = $formData->last_name ?? $prefill->last_name ?? null;
            $pre_fill_data['designation'] = $formData->designation ?? $prefill->designation ?? null;
            $pre_fill_data['organization'] = $formData->organization ?? $prefill->organization ?? null;
            $pre_fill_data['address'] = $formData->address ?? $prefill->address ?? null;
            $pre_fill_data['city'] = $formData->city ?? $prefill->city ?? null;
            $pre_fill_data['country'] = $formData->country ?? $prefill->country ?? null;
            $pre_fill_data['pincode'] = $formData->pincode ?? $prefill->pincode ?? null;
            $pre_fill_data['phone'] = $formData->phone ?? $prefill->phone ?? null;
            $pre_fill_data['landline'] = $formData->landline ?? $prefill->landline ?? null;
            $pre_fill_data['website'] = $formData->website ?? $prefill->website ?? null;
            $pre_fill_data['profession'] = $formData->profession ?? $prefill->profession ?? null;
            $pre_fill_data['profession_custom'] = $formData->profession_custom ?? $prefill->profession_custom ?? null;
            $pre_fill_data['session'] = $formData->session ?? $prefill->session ?? null;
            $data['pre_form_data'] = $pre_fill_data;
            // }
            return response()->json($data);
        }
        // }
    }
    public function saveDetails(EventRegistrationDetails $request)
    {
        try {
            $data = array();
            // if ($request->reg_id != '') {
            $decrypt_data = json_decode(decrypt($request->token), true);
            if (!isset($decrypt_data['user_id']) || !isset($decrypt_data['expires_at'])) {
                return response()->json(['error' => 'Invalid token structure'], 403);
            }
            if (Carbon::now()->timestamp > $decrypt_data['expires_at']) {
                return response()->json(['error' => 'Token expired'], 403);
            }
            $registration = FormData::where('id', $decrypt_data['user_id'])->where('status', 0)->first();

            if ($registration) {
                $fieldsToUpdate = [];
                if ($request->has('title')) {
                    $fieldsToUpdate['title'] = $request->input('title');
                }
                if ($request->has('first-name')) {
                    $fieldsToUpdate['first_name'] = $request->input('first-name');
                }
                if ($request->has('last-name')) {
                    $fieldsToUpdate['last_name'] = $request->input('last-name');
                }
                if ($request->has('designation')) {
                    $fieldsToUpdate['designation'] = $request->input('designation');
                }
                if ($request->has('organization')) {
                    $fieldsToUpdate['organization'] = $request->input('organization');
                }
                if ($request->has('address')) {
                    $fieldsToUpdate['address'] = $request->input('address');
                }
                if ($request->has('city')) {
                    $fieldsToUpdate['city'] = $request->input('city');
                }
                if ($request->has('country')) {
                    $fieldsToUpdate['country'] = $request->input('country');
                }
                if ($request->has('pincode')) {
                    $fieldsToUpdate['pincode'] = $request->input('pincode');
                }
                if ($request->has('mobile_number')) {
                    $fieldsToUpdate['phone'] = $request->input('telephone_code') . ' ' . $request->input('mobile_number');
                }
                if ($request->has('landline')) {
                    $fieldsToUpdate['landline'] = $request->input('landline');
                }
                if ($request->has('website')) {
                    $fieldsToUpdate['website'] = $request->input('website');
                }

                $data['profession_name'] = '';
                $data['session_name'] = '';

                if ($request->has('profession')) {
                    if ($request->input('profession') != 'Other') {
                        $fieldsToUpdate['profession_custom'] = Null;
                        $fieldsToUpdate['profession'] = $request->input('profession');
                        $profession = Profession::select('name')->where('id', $request->input('profession'))->first();
                        $data['profession_name'] = $profession->name;
                    } else {
                        $fieldsToUpdate['profession'] = Null;
                        $fieldsToUpdate['profession_custom'] = $request->input('other_profession');
                    }
                }
                if ($request->has('session')) {
                    $fieldsToUpdate['session'] = $request->input('session');
                    $session = SessionTiming::select('name')->where('id', $request->input('session'))->first();
                    $data['session_name'] = $session->name;
                }
                $user = $registration->update($fieldsToUpdate);
                $data['status'] = 'updated';
                $data['form_data'] = $fieldsToUpdate;
                // $data['token'] = $request->token;
                return response()->json($data);
            } else {
                $data['status'] = 'unauthorized';
                return response()->json($data);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid or tampered token'], 403);
        }
        // }
        // $data['status'] = 'unauthorized';
        // return response()->json($data);
    }
    public function fieldOnBlurSave(Request $request)
    {
        if ($request->reg_id != '') {
            $registration = FormData::where('id', $request->reg_id)->where('status', 0)->first();

            if ($registration) {
                $fieldsToUpdate = [];
                if ($request->has('title')) {
                    $fieldsToUpdate['title'] = $request->input('title');
                }
                if ($request->has('first-name')) {
                    $fieldsToUpdate['first_name'] = $request->input('first-name');
                }
                if ($request->has('last-name')) {
                    $fieldsToUpdate['last_name'] = $request->input('last-name');
                }
                if ($request->has('designation')) {
                    $fieldsToUpdate['designation'] = $request->input('designation');
                }
                if ($request->has('organization')) {
                    $fieldsToUpdate['organization'] = $request->input('organization');
                }
                if ($request->has('address')) {
                    $fieldsToUpdate['address'] = $request->input('address');
                }
                if ($request->has('city')) {
                    $fieldsToUpdate['city'] = $request->input('city');
                }
                if ($request->has('country')) {
                    $fieldsToUpdate['country'] = $request->input('country');
                }
                if ($request->has('pincode')) {
                    $fieldsToUpdate['pincode'] = $request->input('pincode');
                }
                if ($request->has('mobile_number')) {
                    $fieldsToUpdate['phone'] = $request->input('telephone_code') . ' ' . $request->input('mobile_number');
                }
                if ($request->has('landline')) {
                    $fieldsToUpdate['landline'] = $request->input('landline');
                }
                if ($request->has('website')) {
                    $fieldsToUpdate['website'] = $request->input('website');
                }
                if ($request->has('profession')) {
                    if ($request->input('profession') != 'Other') {
                        $fieldsToUpdate['profession_custom'] = Null;
                        $fieldsToUpdate['profession'] = $request->input('profession');
                    } else {
                        $fieldsToUpdate['profession'] = Null;
                        $fieldsToUpdate['profession_custom'] = $request->input('other_profession');
                    }
                }
                if ($request->has('session')) {
                    $fieldsToUpdate['session'] = $request->input('session');
                }
                $registration->update($fieldsToUpdate);
            }
        }
    }
    public function FinalSaveDetails(Request $request)
    {
        try {
            $decrypt_data = json_decode(decrypt($request->token), true);
            if (!isset($decrypt_data['user_id']) || !isset($decrypt_data['expires_at'])) {
                return response()->json(['error' => 'Invalid token structure'], 403);
            }
            if (Carbon::now()->timestamp > $decrypt_data['expires_at']) {
                return response()->json(['error' => 'Token expired'], 403);
            }
            $current_date_time = Carbon::now();
            // if ($request->reg_id != '') {
            $updated = FormData::where('id', $decrypt_data['user_id'])->update([
                'status' => 1,
                'registered_at' => $current_date_time->toDateTimeString(),
            ]);
            if (!$updated) {
                return response()->json(['status' => 'unauthorized']);
            }
            $user = FormData::where('id', $decrypt_data['user_id'])->first();
            if ($user && $user->status == 1) {
                $ticket = Ticket::where('id', $user->ticket_id)->first();
                // Log::info("ticket :\n" . print_r($ticket, true));
                if ($ticket && $ticket->ticket_type == 2 && $ticket->status == 1) {   //waitlist
                    $ticket_permission = TicketPermission::where('ticket_id', $ticket->id)->first();
                    $permissions = json_decode($ticket_permission->permission, true);
                    $jobs = [];
                    if (in_array("A1", $permissions)) {
                        $jobs[] = new SendSmsJob($user);
                    }
                    if (in_array("A2", $permissions)) {
                        $jobs[] = new SendEmailJob($user);
                    }
                    if (in_array("A3", $permissions)) {
                        $jobs[] = new SendWhatsAppJob($user);
                    }

                    $batch = Bus::batch($jobs)
                        ->name('Send Acknowledgement')
                        ->then(function ($batch) {
                            Log::info("Batch {$batch->id} completed successfully.");
                        })
                        ->catch(function ($batch, $e) {
                            Log::error("Batch {$batch->id} failed: " . $e->getMessage());
                        })
                        ->finally(function ($batch) {
                            Log::info("Batch {$batch->id} finished (success or failure).");
                        })
                        ->dispatch();
                }
                return response()->json(['status' => 'submitted']);
            } else {
                return response()->json(['status' => 'unauthorized']);
            }
        } catch (\Exception $e) {
            // Log::info("ticket :\n" . $e->getMessage());
            return response()->json(['error' => 'Invalid or tampered token'], 403);
        }
    }
    public function GetDelegateData(Request $request)
    {
        // echo '<pre>';
        $user['form_data'] = FormData::with(['professionRelation', 'sessionTiming', 'country_name'])->where('id', $request->form_data_id)->first();
        $user['status'] = $request->get_delegate_data_status;
        return $user;
    }
    public function updateDelegateData(EventRegistrationDetails $request)
    {
        $data = array();
        $registration = FormData::where('id', $request->user_form_id)->first();

        if ($registration) {
            $fieldsToUpdate = [];
            if ($request->has('title')) {
                $fieldsToUpdate['title'] = $request->input('title');
            }
            if ($request->has('first-name')) {
                $fieldsToUpdate['first_name'] = $request->input('first-name');
            }
            if ($request->has('last-name')) {
                $fieldsToUpdate['last_name'] = $request->input('last-name');
            }
            if ($request->has('designation')) {
                $fieldsToUpdate['designation'] = $request->input('designation');
            }
            if ($request->has('organization')) {
                $fieldsToUpdate['organization'] = $request->input('organization');
            }
            if ($request->has('address')) {
                $fieldsToUpdate['address'] = $request->input('address');
            }
            if ($request->has('city')) {
                $fieldsToUpdate['city'] = $request->input('city');
            }
            if ($request->has('country')) {
                $fieldsToUpdate['country'] = $request->input('country');
            }
            if ($request->has('pincode')) {
                $fieldsToUpdate['pincode'] = $request->input('pincode');
            }
            if ($request->has('mobile_number')) {
                $fieldsToUpdate['phone'] = $request->input('telephone_code') . ' ' . $request->input('mobile_number');
            }
            if ($request->has('landline')) {
                $fieldsToUpdate['landline'] = $request->input('landline');
            }
            if ($request->has('website')) {
                $fieldsToUpdate['website'] = $request->input('website');
            }
            if ($request->has('profession')) {
                if ($request->input('profession') != 'Other') {
                    $fieldsToUpdate['profession_custom'] = Null;
                    $fieldsToUpdate['profession'] = $request->input('profession');
                } else {
                    $fieldsToUpdate['profession'] = Null;
                    $fieldsToUpdate['profession_custom'] = $request->input('other_profession');
                }
            }
            if ($request->has('session')) {
                $fieldsToUpdate['session'] = $request->input('session');
            }
            $user = $registration->update($fieldsToUpdate);
            $data['status'] = 'updated';
            // $data['token'] = $request->token;
            return response()->json($data);
        } else {
            $data['status'] = 'not-updated';
            // $data['token'] = $request->token;
            return response()->json($data);
        }
    }
    public function getNotificationReport(Request $request)
    {
        $user_id = $request->user_id;
        $data['user'] = FormData::select('email', 'first_name', 'last_name', 'phone')->where('id', $user_id)->first();
        $data['reports'] = SmsEmailWhatsappReport::select('id', 'notification_type', 'channel', 'api', 'message_status', 'open_count', 'click_count', 'cron_run_times', 'created_at')->where('form_data_id', $user_id)->get();
        return response()->json($data);
    }
}
