<?php

namespace App\Http\Controllers\ticket;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\TicketService;
use App\Http\Requests\TicketRequest;
use App\Http\Requests\TicketTemplateRequest;
use App\Models\Event;
use App\Models\Ticket;
use App\Models\TicketPermission;
use App\Models\TicketTemplate;
use App\Models\WalletTemplate;
use App\Models\TimeZone;
use App\Models\Profession;
use App\Models\SessionTiming;
use App\Models\FormTemplate;
use SendGrid;
use SendGrid\Mail\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Mpdf\Mpdf;
use Illuminate\Support\Facades\Http;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Label\LabelAlignment;
use Endroid\QrCode\Label\Font\OpenSans;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;

class TicketController extends Controller
{
    private $ticketService;
    public function __construct(TicketService $ticketService)
    {
        $this->ticketService = $ticketService;
    }
    public function showQrCode()
    {
        $builder = new Builder(
            writer: new PngWriter(),
            writerOptions: [],
            validateResult: false,
            data: '1233',
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 1000,
            margin: 10,
            roundBlockSizeMode: RoundBlockSizeMode::Margin,
            logoPath: public_path('/300x300.jpg'),
            logoResizeToWidth: 150,
            logoPunchoutBackground: true,
            labelText: 'Name: Muhammed Abdullah',
            labelFont: new OpenSans(50),
            labelAlignment: LabelAlignment::Center
        );

        $result = $builder->build();

        // Return the image as a response
        return response($result->getString())
            ->header('Content-Type', 'image/png');
    }
    public function TestSendGrid(Request $request)
    {
        $fromEmail = 'info@zakgroup.com';
        $fromName = 'Ahad Ahmed';
        $subject = 'Implementing sendgrid in new panel';
        $to = 'kishore@zakconferences.com';
        $content = 'Hi Kishore, <br> SendGrid is Working fine.';
        $email = new Mail();
        $email->setFrom($fromEmail, $fromName);
        $email->setSubject($subject);
        $email->addTo($to);
        $email->addContent("text/html", $content);

        $sendgrid = new SendGrid(env('SENDGRID_SECRET_KEY'));

        try {
            $response = $sendgrid->send($email);
            return $response->statusCode(); // 202 means success
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
    public function WebhookSendGrid(Request $request)
    {
        Log::channel('custom_logs')->info(json_encode($request->all()));
        return response()->json(['status' => 'received']);
    }
    public function TestMpdf()
    {
        // return view('pdf');
        // Load your Blade view as HTML
        // $html = View::make('pdf')->render();
        $html = view('pdf')->render();
        // Create mPDF instance with A4 settings
        // $defaultConfig = (new ConfigVariables())->getDefaults();
        // $fontDirs = $defaultConfig['fontDir'];

        // $defaultFontConfig = (new FontVariables())->getDefaults();
        // $fontData = $defaultFontConfig['fontdata'];
        $mpdf = new Mpdf([
            'fontDir' => resource_path('fonts/montserrat'),
            'fontdata' => [
                'montserrat' => [
                    'R' => 'Montserrat-Regular.ttf',
                    'B' => 'Montserrat-SemiBold.ttf',
                    'I' => 'Montserrat-Italic.ttf',
                    'BI' => 'Montserrat-BoldItalic.ttf',
                ],
            ],
            'default_font' => 'montserrat',
            'format' => 'A4',
            'margin_top' => 0,
            'margin_bottom' => 0,
            'margin_left' => 0,
            'margin_right' => 0,
        ]);

        $mpdf->WriteHTML($html);

        // Output directly to browser or download
        return response($mpdf->Output('ticket.pdf', 'I')) // 'I' = inline; 'D' = download
            ->header('Content-Type', 'application/pdf');
    }
    public function index(Request $request)
    {
        $event_id = $request->event_id;
        $tickets = Ticket::where('event_id', $event_id)->get();
        return view('ticket.ticket-index', compact('event_id', 'tickets'));
    }
    public function CreateTicket(Request $request)
    {
        $event_id = $request->event_id;
        $event = Event::findOrFail($event_id);
        $time_zone = TimeZone::where('id', $event->timeZone)->first();
        $templates = FormTemplate::all();
        // echo $event_id;
        // exit;
        return view('ticket.ticket-create', compact('event_id', 'event', 'time_zone', 'templates'));
    }
    public function StoreTicketDetails(TicketRequest $request)
    {
        $ticket = $this->ticketService->createTicket($request);
        if ($ticket) {
            return response()->json([
                'status' => 'success',
                'message' => 'Ticket created successfully!',
                'ticket' => $ticket
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create ticket.'
            ], 400);
        }
    }
    public function EditTicket(Request $request)
    {
        $event_id = $request->event_id;
        $ticket_id = $request->ticket_id;
        $event = Event::findOrFail($event_id);
        $ticket = Ticket::where('id', $ticket_id)->where('event_id', $event_id)->first();
        $time_zone = TimeZone::where('id', $event->timeZone)->first();
        $templates = FormTemplate::all();
        // $ticket_permission = TicketPermission::where('ticket_id', $ticket_id)->where('event_id', $event_id)->first();

        $ticket_permission = TicketPermission::select('permission')->where('ticket_id', $ticket_id)->where('event_id', $event_id)->first();
        if ($ticket_permission) {
            $ticket_permission_array = json_decode($ticket_permission->permission, true);
        } else {
            $ticket_permission_array = [];
        }


        // echo $event_id;
        // exit;
        $converted_start_datetime = convertFromUTC($ticket->start_datetime, $time_zone->label);
        $converted_end_datetime = convertFromUTC($ticket->end_datetime, $time_zone->label);
        return view('ticket.ticket-edit', compact('event_id', 'ticket_id', 'ticket', 'converted_start_datetime', 'converted_end_datetime', 'ticket_permission_array', 'event', 'time_zone', 'templates'));
    }
    public function UpdateTicketDetails(TicketRequest $request)
    {
        $ticket = $this->ticketService->updateTicket($request);
        if ($ticket) {
            return response()->json([
                'status' => 'success',
                'message' => 'Ticket updated successfully!',
                'ticket' => $ticket
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update ticket.'
            ], 400);
        }
    }
    public function Template(Request $request)
    {
        $event_id = $request->event_id;
        $ticket_id = $request->ticket_id;
        $ticket = Ticket::where('id', $ticket_id)->where('event_id', $event_id)->first();
        $ticket_permission = TicketPermission::select('permission')->where('ticket_id', $ticket_id)->where('event_id', $event_id)->first();
        $ticket_template = TicketTemplate::where('ticket_id', $ticket_id)->where('event_id', $event_id)->first();
        $wallet_template = WalletTemplate::where('ticket_id', $ticket_id)->where('event_id', $event_id)->first();
        if ($ticket_permission) {
            $ticket_permission_array = json_decode($ticket_permission->permission, true);
        } else {
            $ticket_permission_array = [];
        }
        return view('ticket.template', compact('event_id', 'ticket_id', 'ticket', 'ticket_permission_array', 'ticket_template', 'wallet_template'));
    }
    public function StoreTemplateDetails(TicketTemplateRequest $request)
    {
        $ticket_template = $this->ticketService->StoreTicketTemplateDetails($request);
        if ($ticket_template) {
            return response()->json([
                'status' => 'success',
                'message' => 'Ticket Template updated successfully!',
                'ticket_template' => $ticket_template
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update Ticket Template.'
            ], 400);
        }
    }
    public function StoreWalletDetails(TicketTemplateRequest $request)
    {
        $ticket_template = $this->ticketService->StoreWalletTemplateDetails($request);
        if ($ticket_template) {
            return response()->json([
                'status' => 'success',
                'message' => 'Ticket Template updated successfully!',
                'ticket_template' => $ticket_template
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update Ticket Template.'
            ], 400);
        }
    }
    public function PreviewEmailTemplate(Request $request)
    {
        $ticket_template = '';
        $emailText = '';
        $headerText = '';
        $footerText = '';
        $headerImage = '';
        $footerImage = '';
        $calendar_code = '';
        $share_url = '';
        $headerImageS = '';
        $footerImageS = '';
        if ($request->permission == 'A2') {
            $ticket_template = TicketTemplate::where('ticket_id', $request->ticket_id)->where('event_id', $request->event_id)->select('ack_email_header_banner', 'ack_email_footer_image', 'ack_subject', 'ack_email_body', 'ack_email_footer')->first();
            $emailText = $ticket_template->ack_email_body;
            $footerText = $ticket_template->ack_email_footer;
            $headerImage = $ticket_template->ack_email_header_banner;
            $footerImage = $ticket_template->ack_email_footer_image;
            $headerImageS = asset('storage/ticket-template/' . $headerImage);
            $footerImageS = asset('storage/ticket-template/' . $footerImage);
        } else if ($request->permission == 'C2') {
            $ticket_template = TicketTemplate::where('ticket_id', $request->ticket_id)->where('event_id', $request->event_id)->select('con_email_header_banner', 'con_email_footer_image', 'con_subject', 'con_email_body', 'con_email_footer')->first();
            $emailText = $ticket_template->con_email_body;
            $footerText = $ticket_template->con_email_footer;
            $headerImage = $ticket_template->con_email_header_banner;
            $footerImage = $ticket_template->con_email_footer_image;
            $headerImageS = asset('storage/ticket-template/' . $headerImage);
            $footerImageS = asset('storage/ticket-template/' . $footerImage);
        } else if ($request->permission == 'R2') {
            $ticket_template = TicketTemplate::where('ticket_id', $request->ticket_id)->where('event_id', $request->event_id)->select('reg_email_header_banner', 'reg_email_footer_image', 'reg_subject', 'reg_email_body', 'reg_email_footer')->first();
            $emailText = $ticket_template->reg_email_body;
            $footerText = $ticket_template->reg_email_footer;
            $headerImage = $ticket_template->reg_email_header_banner;
            $footerImage = $ticket_template->reg_email_footer_image;
            $headerImageS = asset('storage/ticket-template/' . $headerImage);
            $footerImageS = asset('storage/ticket-template/' . $footerImage);
        }
        // $ticket_template = $ticket_template;
        if ($ticket_template) {
            return view('ticket/email_template', compact('emailText', 'footerText', 'headerImage', 'footerImage', 'headerImageS', 'footerImageS'));
        } else {
            echo 'no data found';
        }
    }
    public function profession(Request $request)
    {
        //         use App\Models\Profession;
        // use App\Models\SessionTiming;
        $event_id = $request->event_id;
        $professions = Profession::where('event_id', $event_id)->get();
        return view('prof_and_sess/profession-list', compact('event_id', 'professions'));
    }
    public function storeProfession(Request $request)
    {
        $event_id = $request->event_id;
        $data = array(
            'event_id' => $event_id,
            'name' => $request->profession_name,
            'sort_order' => $request->profession_order,
            'status' => 1
        );
        $profession = Profession::create($data);
        if ($profession) {
            $data['status'] = 'updated';
            // $data['token'] = $request->token;
            return response()->json($data);
        } else {
            $data['status'] = 'not-updated';
            // $data['token'] = $request->token;
            return response()->json($data);
        }
    }
    public function updateProfession(Request $request)
    {
        $event_id = $request->event_id;
        $id = $request->profession_id_edit;
        $data = array(
            'name' => $request->profession_name_edit,
            'sort_order' => $request->profession_order_edit,
        );
        $profession = Profession::where('id', $id)->update($data);
        if ($profession) {
            $data['status'] = 'updated';
            // $data['token'] = $request->token;
            return response()->json($data);
        } else {
            $data['status'] = 'not-updated';
            // $data['token'] = $request->token;
            return response()->json($data);
        }
    }

    public function Session(Request $request)
    {
        //         use App\Models\Profession;
        // use App\Models\SessionTiming;
        $event_id = $request->event_id;
        $session_timings = SessionTiming::where('event_id', $event_id)->get();
        return view('prof_and_sess/session-list', compact('event_id', 'session_timings'));
    }
    public function storeSession(Request $request)
    {
        if ($request->session_id_edit) {
            $event_id = $request->event_id;
            $id = $request->session_id_edit;
            $data = array(
                'name' => $request->session_name
            );
            $session = SessionTiming::where('id', $id)->update($data);
            if ($session) {
                $data['status'] = 'updated';
                // $data['token'] = $request->token;
                return response()->json($data);
            } else {
                $data['status'] = 'not-updated';
                // $data['token'] = $request->token;
                return response()->json($data);
            }
        } else {
            $event_id = $request->event_id;
            $data = array(
                'event_id' => $event_id,
                'name' => $request->session_name,
                'status' => 1
            );
            $session = SessionTiming::create($data);
            if ($session) {
                $data['status'] = 'updated';
                // $data['token'] = $request->token;
                return response()->json($data);
            } else {
                $data['status'] = 'not-updated';
                // $data['token'] = $request->token;
                return response()->json($data);
            }
        }
    }
    // public function updateSession(Request $request)
    // {
    //     $event_id = $request->event_id;
    //     $id = $request->session_id_edit;
    //     $data = array(
    //         'name' => $request->session_name_edit,
    //         'sort_order' => $request->session_order_edit,
    //     );
    //     $session = SessionTiming::where('id', $id)->update($data);
    //     if ($session) {
    //         $data['status'] = 'updated';
    //         // $data['token'] = $request->token;
    //         return response()->json($data);
    //     } else {
    //         $data['status'] = 'not-updated';
    //         // $data['token'] = $request->token;
    //         return response()->json($data);
    //     }
    // }
}
