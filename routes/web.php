<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\dashboard\Analytics;
use App\Http\Controllers\dashboard\Crm;
use App\Http\Controllers\language\LanguageController;
use App\Http\Controllers\layouts\CollapsedMenu;
use App\Http\Controllers\layouts\ContentNavbar;
use App\Http\Controllers\layouts\ContentNavSidebar;
// use App\Http\Controllers\layouts\NavbarFull;
// use App\Http\Controllers\layouts\NavbarFullSidebar;
use App\Http\Controllers\layouts\Horizontal;
use App\Http\Controllers\layouts\Vertical;
use App\Http\Controllers\layouts\WithoutMenu;
use App\Http\Controllers\layouts\WithoutNavbar;
use App\Http\Controllers\layouts\Fluid;
use App\Http\Controllers\layouts\Container;
use App\Http\Controllers\layouts\Blank;
use App\Http\Controllers\apps\Email;
use App\Http\Controllers\apps\Chat;
use App\Http\Controllers\apps\Calendar;
use App\Http\Controllers\apps\UserList;
use App\Http\Controllers\apps\AccessRoles;
use App\Http\Controllers\apps\AccessPermission;



//main controllers
use App\Http\Controllers\events\EventController;
use App\Http\Controllers\form\FormEntriesController;
use App\Http\Controllers\form\FormBuilderController;
use App\Http\Controllers\ticket\TicketController;
use App\Http\Controllers\chat\ChatController;
use App\Http\Controllers\report\ReportController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\MarketingController;
use App\Http\Controllers\AttendeeController;



Route::get('/test-apple-wallet', [TestController::class, 'testAppleWallet'])->name('test-apple-wallet');
Route::get('/test-sendgrid', [TicketController::class, 'TestSendGrid'])->name('test-sendgrid');
Route::post('/webhook-sendgrid', [TicketController::class, 'WebhookSendGrid'])->name('webhook-sendgrid');
Route::get('/test-mpdf', [TicketController::class, 'TestMpdf'])->name('test-mpdf');
Route::get('/reg-form/{event_id}/{ticket_id}', [FormBuilderController::class, 'RegistrationForm'])->name('reg-form');
Route::get('/qr-code', [TicketController::class, 'showQrCode'])->name('qr.code');
Route::post('/import-sheets', [TestController::class, 'ImportSheets'])->name('import-sheets');
Route::get('/import-view', [TestController::class, 'ImportView'])->name('import-view');
Route::get('/report-view', [TestController::class, 'ReportView'])->name('report-view');
Route::post('/get-event-report', [TestController::class, 'GetEventReport'])->name('get-event-report');
Route::get('/get-event-emailunique-report/{zwof_event_id}', [TestController::class, 'GetEventWiseUniqueEmailReport'])->name('get-event-emailunique-report');

Route::get('/viewregdetails/{uni_code}', [AttendeeController::class, 'viewRegistrationDetails'])->name('viewregdetails');


Route::get('/getSendGridEmailDeliveryReport', [ReportController::class, 'getSendGridEmailDeliveryReport'])->name('getSendGridEmailDeliveryReport');
Route::get('/getSendGridEmailDeliveryReportFor_Accepted', [ReportController::class, 'getSendGridEmailDeliveryReportFor_Accepted'])->name('getSendGridEmailDeliveryReportFor_Accepted');
Route::get('/getSendGridEmailDeliveryReportFor_delivered', [ReportController::class, 'getSendGridEmailDeliveryReportFor_delivered'])->name('getSendGridEmailDeliveryReportFor_delivered');
Route::get('/getNettyfishSMSDeliveryReport', [ReportController::class, 'getNettyfishSMSDeliveryReport'])->name('getNettyfishSMSDeliveryReport');
Route::middleware([
    'auth:web',
    config('jetstream.auth_session'),
    'verified',
    'role.permission',
])->group(function () {
    // Route::get('/dashboard', function () {
    //     return view('/');
    // })->name('dashboard');

    //Events 
    Route::prefix('events')->group(function () {
        Route::get('/', [EventController::class, 'index'])->name('events-index');
        Route::get('/events-manage/{event_id}', [EventController::class, 'EventManageMent'])->name('events-manage');
        Route::get('/create', [EventController::class, 'Create'])->name('events-create');
        Route::post('/store', [EventController::class, 'Store'])->name('events-store');
        Route::put('/update/{event_id}', [EventController::class, 'update'])->name('events-update');
        Route::prefix('{event_id}/tickets')->group(function () {
            Route::get('/', [TicketController::class, 'index'])->name('ticket-index');
            Route::get('/create', [TicketController::class, 'CreateTicket'])->name('ticket-create');
            Route::post('/store', [TicketController::class, 'StoreTicketDetails'])->name('ticket-store');
            Route::get('/edit/{ticket_id}', [TicketController::class, 'EditTicket'])->name('ticket-edit');
            Route::post('/update/{ticket_id}', [TicketController::class, 'UpdateTicketDetails'])->name('ticket-update');
            Route::get('/template/{ticket_id}', [TicketController::class, 'Template'])->name('ticket-template');
            Route::post('/template/{ticket_id}/store-template', [TicketController::class, 'StoreTemplateDetails'])->name('ticket-store_template');
            Route::post('/template/{ticket_id}/store-wallet-template', [TicketController::class, 'StoreWalletDetails'])->name('ticket-store_wallet_template');
            Route::get('/template/{ticket_id}/preview-email/{permission}', [TicketController::class, 'PreviewEmailTemplate'])->name('ticket-preview_template');
        });
        Route::prefix('{event_id}/profession')->group(function () {
            Route::get('/', [TicketController::class, 'Profession'])->name('profession-index');
            Route::post('/store', [TicketController::class, 'storeProfession'])->name('profession-store');
            Route::post('/update', [TicketController::class, 'updateProfession'])->name('profession-update');
        });
        Route::prefix('{event_id}/session_timing')->group(function () {
            Route::get('/', [TicketController::class, 'Session'])->name('session-index');
            Route::post('/store', [TicketController::class, 'storeSession'])->name('session-store');
            Route::post('/update', [TicketController::class, 'updateSession'])->name('session-update');
        });
        Route::prefix('{event_id}/marketing')->group(function () {
            Route::get('/', [MarketingController::class, 'index'])->name('marketing-index');
            Route::get('/create', [MarketingController::class, 'CreateCampaign'])->name('marketing-create');
            Route::post('/store', [MarketingController::class, 'StoreCampaignDetails'])->name('marketing-store');
            Route::get('/edit/{marketing_id}', [MarketingController::class, 'EditCampaign'])->name('marketing-edit');
            Route::post('/update', [MarketingController::class, 'UpdateCampaignDetails'])->name('marketing-store');
            Route::get('/schedule_campaign/{marketing_id}', [MarketingController::class, 'ScheduleCampaign'])->name('marketing-schedule');
            Route::post('/preview_emails', [MarketingController::class, 'previewEmailCounts'])->name('marketing-previewemails');
            Route::post('/get_test_campaign_data', [MarketingController::class, 'getTestCampaignData'])->name('marketing-gettestcampaigndata');
            Route::post('/send_campaign', [MarketingController::class, 'sendCampaign'])->name('marketing-send_campaign');
            Route::post('/send_test_campaign', [MarketingController::class, 'sendTestCampaign'])->name('marketing-send_test_campaign');
            Route::get('/preview-email/{campaign_id}', [MarketingController::class, 'PreviewMarketingEmailTemplate'])->name('ticket-preview_marketingemail');
        });

        Route::prefix('formdata')->group(function () {
            Route::get('/{event_id}', [FormEntriesController::class, 'index'])->name('formdata-index');
            Route::post('/{event_id}/get-data', [FormEntriesController::class, 'GetFormData'])->name('formdata-get_data');
            Route::post('/actions', [FormEntriesController::class, 'FormDataAction'])->name('formdata-actions');
            Route::post('/get_report', [FormEntriesController::class, 'getNotificationReport'])->name('formdata-get_report');
            Route::post('/get-delegate-data', [FormEntriesController::class, 'GetDelegateData'])->name('formdata-get_delegate_data');
            Route::post('/update-delegate-data', [FormEntriesController::class, 'updateDelegateData'])->name('formdata-update_delegate_data');
        });
    });





    Route::prefix('form-builder')->group(function () {
        Route::get('/', [FormBuilderController::class, 'index'])->name('form-builder-index');
        Route::get('/create-new', [FormBuilderController::class, 'Create'])->name('form-builder-create-new');
    });


    Route::get('/chat', [ChatController::class, 'index'])->name('chat-index');

    Route::prefix('role')->group(function () {
        Route::get('/', [AccessRoles::class, 'index'])->name('role.index');
        Route::get('/assignpermissions/{role_id}', [AccessRoles::class, 'AssignPermissiontoRole'])->name('role.assignpermissions');
        Route::post('/update-role-permissions', [AccessRoles::class, 'UpdateRolePermissions'])->name('role.update-role-permissions');
    });

    Route::prefix('permission')->group(function () {
        Route::get('/', [AccessPermission::class, 'index'])->name('permission-index');
        Route::get('/get-routes', [AccessPermission::class, 'getRoutes'])->name('permission-get_routes');
        Route::post('/create', [AccessPermission::class, 'CreatePermission'])->name('permission-create');
        Route::get('/get-list', [AccessPermission::class, 'GetPermissionList'])->name('permission-get_list');
        Route::post('/get-permission', [AccessPermission::class, 'GetPermissionData'])->name('permission-get_permission');
        Route::post('/update', [AccessPermission::class, 'UpdatePermission'])->name('permission-update');
    });

    Route::prefix('user')->group(function () {
        Route::get('/', [UserList::class, 'index'])->name('user.index');
        Route::get('/user-role/{user_id}', [UserList::class, 'UserRoleManager'])->name('user.user_role');
        Route::post('/assign-role', [UserList::class, 'AssignRoleToUser'])->name('user.assign_role');
    });


    Route::get('/', [Analytics::class, 'index'])->name('dashboard');

    // locale
    Route::get('/lang/{locale}', [LanguageController::class, 'swap']);

    // layout
    Route::get('/layouts/collapsed-menu', [CollapsedMenu::class, 'index'])->name('layouts-collapsed-menu');
    Route::get('/layouts/content-navbar', [ContentNavbar::class, 'index'])->name('layouts-content-navbar');
    Route::get('/layouts/content-nav-sidebar', [ContentNavSidebar::class, 'index'])->name('layouts-content-nav-sidebar');
    // Route::get('/layouts/navbar-full', [NavbarFull::class, 'index'])->name('layouts-navbar-full');
    // Route::get('/layouts/navbar-full-sidebar', [NavbarFullSidebar::class, 'index'])->name('layouts-navbar-full-sidebar');
    Route::get('/layouts/horizontal', [Horizontal::class, 'index'])->name('dashboard-analytics');
    Route::get('/layouts/vertical', [Vertical::class, 'index'])->name('dashboard-analytics');
    Route::get('/layouts/without-menu', [WithoutMenu::class, 'index'])->name('layouts-without-menu');
    Route::get('/layouts/without-navbar', [WithoutNavbar::class, 'index'])->name('layouts-without-navbar');
    Route::get('/layouts/fluid', [Fluid::class, 'index'])->name('layouts-fluid');
    Route::get('/layouts/container', [Container::class, 'index'])->name('layouts-container');
    Route::get('/layouts/blank', [Blank::class, 'index'])->name('layouts-blank');


    // apps
    Route::get('/ap/email', [Email::class, 'index'])->name('app-email');
    Route::get('/ap/chat', [Chat::class, 'index'])->name('app-chat');
    Route::get('/ap/calendar', [Calendar::class, 'index'])->name('app-calendar');
});
