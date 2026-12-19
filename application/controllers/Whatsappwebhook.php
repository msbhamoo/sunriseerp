<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Whatsappwebhook extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('whatsapphub_model');
    }

    public function index()
    {
        // Meta Webhook Verification (GET)
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $mode = $this->input->get('hub_mode') ?: ($_GET['hub.mode'] ?? '');
            $token = $this->input->get('hub_verify_token') ?: ($_GET['hub.verify_token'] ?? '');
            $challenge = $this->input->get('hub_challenge') ?: ($_GET['hub.challenge'] ?? '');

            $settings = $this->whatsapphub_model->getSettings();
            if ($mode === 'subscribe' && !empty($settings['verify_token']) && hash_equals((string) $settings['verify_token'], (string) $token)) {
                header('Content-Type: text/plain');
                echo $challenge;
                return;
            }
            http_response_code(403);
            echo 'Verification failed';
            return;
        }

        // Meta Webhook Event (POST)
        $rawBody = file_get_contents('php://input');
        $settings = $this->whatsapphub_model->getSettings();

        if (!empty($settings['app_secret'])) {
            $sig = $_SERVER['HTTP_X_HUB_SIGNATURE_256'] ?? '';
            $expected = 'sha256=' . hash_hmac('sha256', $rawBody, $settings['app_secret']);
            if ($sig === '' || !hash_equals($expected, $sig)) {
                http_response_code(403);
                echo 'Invalid signature';
                return;
            }
        }

        $this->whatsapphub_model->handleWebhookPayload($rawBody);
        header('Content-Type: application/json');
        echo json_encode(array('status' => 'ok'));
    }
}
