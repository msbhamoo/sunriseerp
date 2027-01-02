<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->match(['GET', 'POST'], '/', 'WelcomeController::index');
$routes->get('ci4-status', 'Home::index');

// Front CMS & Public Website Routes (parity with legacy application/config/routes.php)
$routes->match(['GET', 'POST'], 'frontend', 'WelcomeController::index');
$routes->match(['GET', 'POST'], 'page/(:any)', 'WelcomeController::page/$1');
$routes->match(['GET', 'POST'], 'read/(:any)', 'WelcomeController::read/$1');
$routes->match(['GET', 'POST'], 'online_admission', 'WelcomeController::admission');
$routes->match(['GET', 'POST'], 'examresult', 'WelcomeController::examresult');
$routes->match(['GET', 'POST'], 'cbseexam', 'WelcomeController::cbseexam');
$routes->match(['GET', 'POST'], 'annual_calendar', 'WelcomeController::annual_calendar');
$routes->match(['GET', 'POST'], 'cbse_disclosure', 'WelcomeController::cbse_disclosure');
$routes->match(['GET', 'POST'], 'contact-submit', 'WelcomeController::contact_submit');
$routes->match(['GET', 'POST'], 'download-receipt/(:any)', 'SiteController::download_fee_receipt_token/$1');
$routes->match(['GET', 'POST'], 'download-marksheet/(:any)', 'SiteController::download_cbseexam_marksheet_token/$1');
$routes->match(['GET', 'POST'], 'download-exam-marksheet/(:any)', 'SiteController::download_marksheet_token/$1');
$routes->match(['GET', 'POST'], 'user/resetpassword/(:alpha)/(:any)', 'SiteController::resetpassword/$1/$2');
$routes->match(['GET', 'POST'], 'admin/resetpassword/(:any)', 'SiteController::admin_resetpassword/$1');
$routes->get('theme.css', 'ThemeController::css');
$routes->get('fronttheme.css', 'FrontThemeController::css');
$routes->match(['GET', 'POST'], 'cron/(:any)', 'CronController::index/$1');

$routes->group('api/v2', ['namespace' => 'App\Controllers\Api'], static function ($routes) {
    // Classes & Sections
    $routes->get('classes', 'StudentController::classes');

    // Students
    $routes->get('students', 'StudentController::index');
    $routes->get('students/(:num)', 'StudentController::show/$1');
    $routes->post('students', 'StudentController::create');
    $routes->put('students/(:num)', 'StudentController::update/$1');
    $routes->delete('students/(:num)', 'StudentController::disable/$1');

    // PTM API
    $routes->get('ptm', 'PtmController::index');
    $routes->get('ptm/(:num)', 'PtmController::show/$1');
    $routes->get('ptm/(:num)/attendances', 'PtmController::attendances/$1');
    $routes->post('ptm/attendance', 'PtmController::saveAttendance');
});

// Admin Web Routes (Full Module Migration)
$routes->group('admin/ptm', ['namespace' => 'App\Controllers\Admin', 'filter' => 'admin_auth'], static function ($routes) {
    $routes->match(['GET', 'POST'], '/', 'PtmController::index');
    $routes->match(['GET', 'POST'], 'index', 'PtmController::index');
    $routes->match(['GET', 'POST'], 'edit/(:num)', 'PtmController::edit/$1');
    $routes->get('delete/(:num)', 'PtmController::delete/$1');
    $routes->get('attendance/(:num)', 'PtmController::attendance/$1');
    $routes->post('get_ptm_detail/(:num)', 'PtmController::get_ptm_detail/$1');
    $routes->post('get_sections_multi', 'PtmController::get_sections_multi');
});

// Classes Web Routes
$routes->group('classes', ['namespace' => 'App\Controllers\Admin', 'filter' => 'admin_auth'], static function ($routes) {
    $routes->match(['GET', 'POST'], '/', 'ClassesController::index');
    $routes->match(['GET', 'POST'], 'index', 'ClassesController::index');
    $routes->match(['GET', 'POST'], 'edit/(:num)', 'ClassesController::edit/$1');
    $routes->get('delete/(:num)', 'ClassesController::delete/$1');
    $routes->get('get_section/(:num)', 'ClassesController::get_section/$1');
});

// Sections Web Routes
$routes->group('sections', ['namespace' => 'App\Controllers\Admin', 'filter' => 'admin_auth'], static function ($routes) {
    $routes->match(['GET', 'POST'], '/', 'SectionsController::index');
    $routes->match(['GET', 'POST'], 'index', 'SectionsController::index');
    $routes->get('view/(:num)', 'SectionsController::view/$1');
    $routes->match(['GET', 'POST'], 'edit/(:num)', 'SectionsController::edit/$1');
    $routes->get('delete/(:num)', 'SectionsController::delete/$1');
    $routes->get('getByClass', 'SectionsController::getByClass');
    $routes->get('getClassTeacherSection', 'SectionsController::getClassTeacherSection');
});

// Student Attendance Web Routes
$routes->group('admin/stuattendence', ['namespace' => 'App\Controllers\Admin', 'filter' => 'admin_auth'], static function ($routes) {
    $routes->match(['GET', 'POST'], '/', 'StuattendenceController::index');
    $routes->match(['GET', 'POST'], 'index', 'StuattendenceController::index');
});

// Fee Groups Web Routes
$routes->group('admin/feegroup', ['namespace' => 'App\Controllers\Admin', 'filter' => 'admin_auth'], static function ($routes) {
    $routes->match(['GET', 'POST'], '/', 'FeegroupController::index');
    $routes->match(['GET', 'POST'], 'index', 'FeegroupController::index');
    $routes->match(['GET', 'POST'], 'edit/(:num)', 'FeegroupController::edit/$1');
    $routes->get('delete/(:num)', 'FeegroupController::delete/$1');
});

// Fee Types Web Routes
$routes->group('admin/feetype', ['namespace' => 'App\Controllers\Admin', 'filter' => 'admin_auth'], static function ($routes) {
    $routes->match(['GET', 'POST'], '/', 'FeetypeController::index');
    $routes->match(['GET', 'POST'], 'index', 'FeetypeController::index');
    $routes->match(['GET', 'POST'], 'edit/(:num)', 'FeetypeController::edit/$1');
    $routes->get('delete/(:num)', 'FeetypeController::delete/$1');
});

// Fee Masters Web Routes
$routes->group('admin/feemaster', ['namespace' => 'App\Controllers\Admin', 'filter' => 'admin_auth'], static function ($routes) {
    $routes->match(['GET', 'POST'], '/', 'FeemasterController::index');
    $routes->match(['GET', 'POST'], 'index', 'FeemasterController::index');
    $routes->get('delete/(:num)', 'FeemasterController::delete/$1');
    $routes->get('deletegrp/(:num)', 'FeemasterController::deletegrp/$1');
});

// Student Call Log Web Routes
$routes->group('admin/studentcall', ['namespace' => 'App\Controllers\Admin', 'filter' => 'admin_auth'], static function ($routes) {
    $routes->match(['GET', 'POST'], '/', 'StudentcallController::index');
    $routes->match(['GET', 'POST'], 'index', 'StudentcallController::index');
    $routes->match(['GET', 'POST'], 'assigned_to_me', 'StudentcallController::assigned_to_me');
    $routes->post('search_student', 'StudentcallController::search_student');
    $routes->post('search_ajax', 'StudentcallController::search_ajax');
    $routes->post('add_call', 'StudentcallController::add_call');
    $routes->get('get_siblings/(:num)', 'StudentcallController::get_siblings/$1');
    $routes->get('get_recent_history/(:num)', 'StudentcallController::get_recent_history/$1');
    $routes->match(['GET', 'POST'], 'follow_up/(:num)', 'StudentcallController::follow_up/$1');
    $routes->post('add_follow_up_task', 'StudentcallController::add_follow_up_task');
    $routes->post('edit_follow_up_task', 'StudentcallController::edit_follow_up_task');
    $routes->post('update_followup', 'StudentcallController::update_followup');
    $routes->post('students_status_ajax', 'StudentcallController::students_status_ajax');
    $routes->post('quick_resolve_followup', 'StudentcallController::quick_resolve_followup');
    $routes->post('quick_update_assignee_ajax', 'StudentcallController::quick_update_assignee_ajax');
    $routes->post('quick_update_followup_status_ajax', 'StudentcallController::quick_update_followup_status_ajax');
    $routes->post('quick_reschedule_followup', 'StudentcallController::quick_reschedule_followup');
    $routes->get('get_call_details_ajax/(:num)', 'StudentcallController::get_call_details_ajax/$1');
    $routes->match(['GET', 'POST'], 'get_call_logs_ajax', 'StudentcallController::get_call_logs_ajax');
    $routes->match(['GET', 'POST'], 'get_pending_reminders_ajax', 'StudentcallController::get_pending_reminders_ajax');
    $routes->post('quick_log_reminder_ajax', 'StudentcallController::quick_log_reminder_ajax');
    $routes->post('quick_reschedule_reminder_ajax', 'StudentcallController::quick_reschedule_reminder_ajax');
});

// Student Fee Collection Routes
$routes->group('studentfee', ['namespace' => 'App\Controllers\Admin', 'filter' => 'admin_auth'], static function ($routes) {
    $routes->match(['GET', 'POST'], '/', 'StudentfeeController::index');
    $routes->match(['GET', 'POST'], 'index', 'StudentfeeController::index');
    $routes->match(['GET', 'POST'], 'dashboard', 'StudentfeeController::dashboard');
    $routes->post('search', 'StudentfeeController::search');
    $routes->post('ajaxSearch', 'StudentfeeController::ajaxSearch');
});

// Permanent short link printed on the SSAT QR code; target is configurable in admin
$routes->get('ssat', 'ScholarshipregisterController::go');

// Public Privacy Policy & Data Deletion page (used by Meta App Settings)
$routes->get('privacy-policy', 'PrivacyPolicyController::index');
$routes->get('terms-of-service', 'TermsOfServiceController::index');

// Official Meta WhatsApp Cloud API Webhook & Admin Hub
$routes->match(['GET', 'POST'], 'whatsappwebhook', 'WhatsappwebhookController::index');
$routes->group('admin/whatsapphub', ['namespace' => 'App\Controllers\Admin', 'filter' => 'admin_auth'], static function ($routes) {
    $routes->match(['GET', 'POST'], '/', 'WhatsapphubController::index');
    $routes->match(['GET', 'POST'], '(:segment)', 'WhatsapphubController::$1');
    $routes->match(['GET', 'POST'], '(:segment)/(:any)', 'WhatsapphubController::$1/$2');
});

// Load all explicit module routes generated from migrated controllers
if (file_exists(APPPATH . 'Config/GeneratedRoutes.php')) {
    require APPPATH . 'Config/GeneratedRoutes.php';
}








