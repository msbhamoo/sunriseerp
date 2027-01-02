<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class WhatsapphubController extends BaseController
{
    public function index()
    {
        return $this->dispatchLegacy('Whatsapphub', 'index', func_get_args());
    }

    public function settings()
    {
        return $this->dispatchLegacy('Whatsapphub', 'settings', func_get_args());
    }

    public function test_connection()
    {
        return $this->dispatchLegacy('Whatsapphub', 'test_connection', func_get_args());
    }

    public function templates()
    {
        return $this->dispatchLegacy('Whatsapphub', 'templates', func_get_args());
    }

    public function sync_templates()
    {
        return $this->dispatchLegacy('Whatsapphub', 'sync_templates', func_get_args());
    }

    public function create_template()
    {
        return $this->dispatchLegacy('Whatsapphub', 'create_template', func_get_args());
    }

    public function delete_template()
    {
        return $this->dispatchLegacy('Whatsapphub', 'delete_template', func_get_args());
    }

    public function campaigns()
    {
        return $this->dispatchLegacy('Whatsapphub', 'campaigns', func_get_args());
    }

    public function load_audience()
    {
        return $this->dispatchLegacy('Whatsapphub', 'load_audience', func_get_args());
    }

    public function get_sections_by_class()
    {
        return $this->dispatchLegacy('Whatsapphub', 'get_sections_by_class', func_get_args());
    }

    public function search_students()
    {
        return $this->dispatchLegacy('Whatsapphub', 'search_students', func_get_args());
    }

    public function start_campaign()
    {
        return $this->dispatchLegacy('Whatsapphub', 'start_campaign', func_get_args());
    }

    public function send_campaign_batch()
    {
        return $this->dispatchLegacy('Whatsapphub', 'send_campaign_batch', func_get_args());
    }

    public function upload_media()
    {
        return $this->dispatchLegacy('Whatsapphub', 'upload_media', func_get_args());
    }

    public function send_media_reply()
    {
        return $this->dispatchLegacy('Whatsapphub', 'send_media_reply', func_get_args());
    }

    public function campaign_logs($campaign_id)
    {
        return $this->dispatchLegacy('Whatsapphub', 'campaign_logs', func_get_args());
    }

    public function export_campaign_logs($campaign_id)
    {
        return $this->dispatchLegacy('Whatsapphub', 'export_campaign_logs', func_get_args());
    }

    public function send_test_template()
    {
        return $this->dispatchLegacy('Whatsapphub', 'send_test_template', func_get_args());
    }

    public function inbox()
    {
        return $this->dispatchLegacy('Whatsapphub', 'inbox', func_get_args());
    }

    public function fetch_conversations()
    {
        return $this->dispatchLegacy('Whatsapphub', 'fetch_conversations', func_get_args());
    }

    public function fetch_messages()
    {
        return $this->dispatchLegacy('Whatsapphub', 'fetch_messages', func_get_args());
    }

    public function send_reply()
    {
        return $this->dispatchLegacy('Whatsapphub', 'send_reply', func_get_args());
    }

    public function send_template_inbox()
    {
        return $this->dispatchLegacy('Whatsapphub', 'send_template_inbox', func_get_args());
    }

    public function assign_conversation()
    {
        return $this->dispatchLegacy('Whatsapphub', 'assign_conversation', func_get_args());
    }

    public function add_note()
    {
        return $this->dispatchLegacy('Whatsapphub', 'add_note', func_get_args());
    }

    public function automations()
    {
        return $this->dispatchLegacy('Whatsapphub', 'automations', func_get_args());
    }

    public function save_automation()
    {
        return $this->dispatchLegacy('Whatsapphub', 'save_automation', func_get_args());
    }

    public function toggle_automation($id)
    {
        return $this->dispatchLegacy('Whatsapphub', 'toggle_automation', func_get_args());
    }

    public function delete_automation($id)
    {
        return $this->dispatchLegacy('Whatsapphub', 'delete_automation', func_get_args());
    }

    protected function dispatchLegacy(string $controller, string $method, array $params)
    {
        $_SERVER['CI4_LEGACY_CONTROLLER'] = $controller;
        $_SERVER['CI4_LEGACY_METHOD'] = $method;
        $_SERVER['CI4_LEGACY_PARAMS'] = $params;

        require_once APPPATH . '../application/core/MY_Controller.php';
        $target = APPPATH . '../application/controllers/admin/' . $controller . '.php';
        if (file_exists($target)) {
            require_once $target;
            $instance = new $controller();
            return call_user_func_array([$instance, $method], $params);
        }

        return redirect()->to(base_url('admin/unauthorized'));
    }
}
