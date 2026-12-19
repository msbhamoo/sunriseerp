<?php

namespace App\Controllers;

class WhatsappwebhookController extends BaseController
{
    public function index()
    {
        $_SERVER['CI4_LEGACY_CONTROLLER'] = 'Whatsappwebhook';
        $_SERVER['CI4_LEGACY_METHOD'] = 'index';
        $_SERVER['CI4_LEGACY_PARAMS'] = func_get_args();

        $target = APPPATH . '../application/controllers/Whatsappwebhook.php';
        if (file_exists($target)) {
            require_once $target;
            $instance = new \Whatsappwebhook();
            return call_user_func_array([$instance, 'index'], func_get_args());
        }
        return $this->response->setStatusCode(404)->setBody('Not found');
    }
}
