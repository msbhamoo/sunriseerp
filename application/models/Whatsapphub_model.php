<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Whatsapphub_model extends MY_Model
{
    public function __construct()
    {
        parent::__construct();
        if (!isset($this->db)) {
            $this->load->database();
        }
        $this->checkAndSetupTables();
    }

    public function checkAndSetupTables()
    {
        if (!$this->db->table_exists('whatsapp_hub_settings')) {
            $this->db->query("
                CREATE TABLE IF NOT EXISTS `whatsapp_hub_settings` (
                  `id` INT AUTO_INCREMENT PRIMARY KEY,
                  `waba_id` VARCHAR(100) DEFAULT '',
                  `phone_number_id` VARCHAR(100) DEFAULT '',
                  `display_phone` VARCHAR(50) DEFAULT '',
                  `business_name` VARCHAR(150) DEFAULT '',
                  `access_token` TEXT,
                  `app_secret` VARCHAR(255) DEFAULT '',
                  `verify_token` VARCHAR(120) DEFAULT '',
                  `api_version` VARCHAR(20) DEFAULT 'v21.0',
                  `currency_symbol` VARCHAR(10) DEFAULT '₹',
                  `rate_utility` DECIMAL(8,4) DEFAULT 0.1150,
                  `rate_marketing` DECIMAL(8,4) DEFAULT 0.7800,
                  `rate_authentication` DECIMAL(8,4) DEFAULT 0.1150,
                  `rate_service` DECIMAL(8,4) DEFAULT 0.0000,
                  `is_active` TINYINT(1) DEFAULT 0,
                  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");
        } else {
            $settingCols = array(
                'currency_symbol' => "VARCHAR(10) DEFAULT '₹'",
                'rate_utility' => "DECIMAL(8,4) DEFAULT 0.1150",
                'rate_marketing' => "DECIMAL(8,4) DEFAULT 0.7800",
                'rate_authentication' => "DECIMAL(8,4) DEFAULT 0.1150",
                'rate_service' => "DECIMAL(8,4) DEFAULT 0.0000",
            );
            foreach ($settingCols as $col => $def) {
                if (!$this->db->field_exists($col, 'whatsapp_hub_settings')) {
                    $this->db->query("ALTER TABLE `whatsapp_hub_settings` ADD `{$col}` {$def};");
                }
            }
        }

        if (!$this->db->table_exists('whatsapp_hub_templates')) {
            $this->db->query("
                CREATE TABLE IF NOT EXISTS `whatsapp_hub_templates` (
                  `id` INT AUTO_INCREMENT PRIMARY KEY,
                  `meta_template_id` VARCHAR(100) DEFAULT NULL,
                  `name` VARCHAR(150) NOT NULL,
                  `language` VARCHAR(30) DEFAULT 'en',
                  `category` VARCHAR(50) DEFAULT 'UTILITY',
                  `status` VARCHAR(40) DEFAULT 'PENDING',
                  `header_type` VARCHAR(30) DEFAULT 'NONE',
                  `header_text` VARCHAR(255) DEFAULT NULL,
                  `body_text` TEXT,
                  `footer_text` VARCHAR(255) DEFAULT NULL,
                  `buttons_json` TEXT,
                  `variables_count` INT DEFAULT 0,
                  `last_synced_at` DATETIME DEFAULT NULL,
                  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                  UNIQUE KEY `uniq_tpl_lang` (`name`, `language`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");
        }

        if (!$this->db->table_exists('whatsapp_hub_campaigns')) {
            $this->db->query("
                CREATE TABLE IF NOT EXISTS `whatsapp_hub_campaigns` (
                  `id` INT AUTO_INCREMENT PRIMARY KEY,
                  `title` VARCHAR(255) NOT NULL,
                  `template_name` VARCHAR(150) NOT NULL,
                  `template_language` VARCHAR(30) DEFAULT 'en',
                  `template_category` VARCHAR(30) DEFAULT 'UTILITY',
                  `audience_type` VARCHAR(50) DEFAULT 'scholarship',
                  `total_count` INT DEFAULT 0,
                  `sent_count` INT DEFAULT 0,
                  `delivered_count` INT DEFAULT 0,
                  `read_count` INT DEFAULT 0,
                  `failed_count` INT DEFAULT 0,
                  `total_cost` DECIMAL(10,4) DEFAULT 0.0000,
                  `status` VARCHAR(30) DEFAULT 'completed',
                  `created_by` INT DEFAULT NULL,
                  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");
        } else {
            if (!$this->db->field_exists('template_category', 'whatsapp_hub_campaigns')) {
                $this->db->query("ALTER TABLE `whatsapp_hub_campaigns` ADD `template_category` VARCHAR(30) DEFAULT 'UTILITY';");
            }
            if (!$this->db->field_exists('total_cost', 'whatsapp_hub_campaigns')) {
                $this->db->query("ALTER TABLE `whatsapp_hub_campaigns` ADD `total_cost` DECIMAL(10,4) DEFAULT 0.0000;");
            }
        }

        if (!$this->db->table_exists('whatsapp_hub_messages')) {
            $this->db->query("
                CREATE TABLE IF NOT EXISTS `whatsapp_hub_messages` (
                  `id` INT AUTO_INCREMENT PRIMARY KEY,
                  `campaign_id` INT DEFAULT NULL,
                  `wa_message_id` VARCHAR(150) DEFAULT NULL,
                  `contact_phone` VARCHAR(30) NOT NULL,
                  `contact_name` VARCHAR(150) DEFAULT '',
                  `direction` ENUM('outbound', 'inbound') DEFAULT 'outbound',
                  `message_type` VARCHAR(30) DEFAULT 'template',
                  `message_category` VARCHAR(30) DEFAULT 'UTILITY',
                  `template_name` VARCHAR(150) DEFAULT NULL,
                  `body_text` TEXT,
                  `media_url` VARCHAR(500) DEFAULT NULL,
                  `status` VARCHAR(30) DEFAULT 'sent',
                  `estimated_cost` DECIMAL(10,4) DEFAULT 0.0000,
                  `error_message` TEXT,
                  `is_read_by_admin` TINYINT(1) DEFAULT 1,
                  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                  INDEX `idx_wa_msg_id` (`wa_message_id`),
                  INDEX `idx_contact_phone` (`contact_phone`),
                  INDEX `idx_campaign_id` (`campaign_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");
        }

        if (!$this->db->table_exists('whatsapp_hub_conversations')) {
            $this->db->query("
                CREATE TABLE IF NOT EXISTS `whatsapp_hub_conversations` (
                  `id` INT AUTO_INCREMENT PRIMARY KEY,
                  `contact_phone` VARCHAR(30) NOT NULL,
                  `contact_name` VARCHAR(150) DEFAULT '',
                  `assigned_to` INT DEFAULT NULL,
                  `department` VARCHAR(40) DEFAULT 'General',
                  `status` ENUM('open', 'pending', 'closed') DEFAULT 'open',
                  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                  UNIQUE KEY `uniq_conv_phone` (`contact_phone`),
                  INDEX `idx_conv_assigned` (`assigned_to`),
                  INDEX `idx_conv_status` (`status`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");
        }

        if (!$this->db->table_exists('whatsapp_hub_notes')) {
            $this->db->query("
                CREATE TABLE IF NOT EXISTS `whatsapp_hub_notes` (
                  `id` INT AUTO_INCREMENT PRIMARY KEY,
                  `contact_phone` VARCHAR(30) NOT NULL,
                  `staff_id` INT DEFAULT NULL,
                  `staff_name` VARCHAR(150) DEFAULT '',
                  `note_text` TEXT NOT NULL,
                  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
                  INDEX `idx_note_phone` (`contact_phone`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");
        }

        if ($this->db->table_exists('whatsapp_hub_messages')) {
            if (!$this->db->field_exists('sent_by_staff_id', 'whatsapp_hub_messages')) {
                $this->db->query("ALTER TABLE `whatsapp_hub_messages` ADD `sent_by_staff_id` INT DEFAULT NULL;");
            }
            if (!$this->db->field_exists('sent_by_name', 'whatsapp_hub_messages')) {
                $this->db->query("ALTER TABLE `whatsapp_hub_messages` ADD `sent_by_name` VARCHAR(150) DEFAULT NULL;");
            }
        }

        if (!$this->db->table_exists('whatsapp_hub_automations')) {
            $this->db->query("
                CREATE TABLE IF NOT EXISTS `whatsapp_hub_automations` (
                  `id` INT AUTO_INCREMENT PRIMARY KEY,
                  `keyword` VARCHAR(120) NOT NULL,
                  `match_type` ENUM('exact', 'contains') DEFAULT 'contains',
                  `reply_text` TEXT NOT NULL,
                  `is_active` TINYINT(1) DEFAULT 1,
                  `hit_count` INT DEFAULT 0,
                  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");
            $this->db->insert_batch('whatsapp_hub_automations', array(
                array(
                    'keyword' => 'admit card',
                    'match_type' => 'contains',
                    'reply_text' => "Download your Admit Card here:\nhttps://sunriseschool.in/scholarshipregister/check_status\n(Enter your Roll Number or Registered Mobile Number)",
                    'is_active' => 0,
                ),
                array(
                    'keyword' => 'fees',
                    'match_type' => 'contains',
                    'reply_text' => "You can view & pay school fees online via the Student Portal:\nhttps://sunriseschool.in/site/userlogin\nFor fee help, call: 9783200821, 8696512821",
                    'is_active' => 0,
                ),
                array(
                    'keyword' => 'admission',
                    'match_type' => 'contains',
                    'reply_text' => "Admissions are open at Sunrise International Public School! Apply online:\nhttps://sunriseschool.in/onlineadmission\nHelpline: 9783200821, 8696512821",
                    'is_active' => 0,
                ),
            ));
        } else {
            if (!$this->db->field_exists('message_category', 'whatsapp_hub_messages')) {
                $this->db->query("ALTER TABLE `whatsapp_hub_messages` ADD `message_category` VARCHAR(30) DEFAULT 'UTILITY';");
            }
            if (!$this->db->field_exists('estimated_cost', 'whatsapp_hub_messages')) {
                $this->db->query("ALTER TABLE `whatsapp_hub_messages` ADD `estimated_cost` DECIMAL(10,4) DEFAULT 0.0000;");
            }
        }

        // Seed initial settings row (inheriting existing Meta config if present)
        $count = $this->db->count_all('whatsapp_hub_settings');
        if ($count == 0) {
            $legacy = $this->db->table_exists('whatsapp_config')
                ? $this->db->where('type', 'meta')->get('whatsapp_config')->row_array()
                : null;
            $this->db->insert('whatsapp_hub_settings', array(
                'waba_id' => '',
                'phone_number_id' => !empty($legacy['contact']) ? $legacy['contact'] : '',
                'access_token' => !empty($legacy['authkey']) ? $legacy['authkey'] : '',
                'verify_token' => 'sunrise_wa_' . substr(md5(uniqid((string) mt_rand(), true)), 0, 12),
                'api_version' => 'v21.0',
                'is_active' => !empty($legacy['is_active']) && $legacy['is_active'] === 'enabled' ? 1 : 0,
            ));
        }

        // Register granular permission categories under Communicate for Roles & Permissions
        $waPermissions = array(
            array('short_code' => 'whatsapp_hub_overview', 'name' => 'WhatsApp Hub Overview', 'enable_view' => 1, 'enable_add' => 0, 'enable_edit' => 0, 'enable_delete' => 0),
            array('short_code' => 'whatsapp_hub_inbox', 'name' => 'WhatsApp Hub Team Inbox', 'enable_view' => 1, 'enable_add' => 1, 'enable_edit' => 0, 'enable_delete' => 0),
            array('short_code' => 'whatsapp_hub_campaigns', 'name' => 'WhatsApp Hub Broadcasts', 'enable_view' => 1, 'enable_add' => 1, 'enable_edit' => 0, 'enable_delete' => 0),
            array('short_code' => 'whatsapp_hub_templates', 'name' => 'WhatsApp Hub Templates', 'enable_view' => 1, 'enable_add' => 1, 'enable_edit' => 1, 'enable_delete' => 1),
            array('short_code' => 'whatsapp_hub_automations', 'name' => 'WhatsApp Hub Auto-Bot', 'enable_view' => 1, 'enable_add' => 1, 'enable_edit' => 1, 'enable_delete' => 1),
            array('short_code' => 'whatsapp_hub_settings', 'name' => 'WhatsApp Hub Meta API Settings', 'enable_view' => 1, 'enable_edit' => 1, 'enable_add' => 0, 'enable_delete' => 0),
        );

        if ($this->db->table_exists('permission_group') && $this->db->table_exists('permission_category')) {
            $commGroup = $this->db->where('short_code', 'communicate')->get('permission_group')->row_array();
            $commGroupId = $commGroup ? intval($commGroup['id']) : 13;

            $adminRole = $this->db->table_exists('roles')
                ? $this->db->where('name', 'Admin')->get('roles')->row_array()
                : null;
            $adminRoleId = $adminRole ? intval($adminRole['id']) : 0;

            foreach ($waPermissions as $perm) {
                $cat = $this->db->where('short_code', $perm['short_code'])->get('permission_category')->row_array();
                if (!$cat) {
                    $this->db->insert('permission_category', array(
                        'perm_group_id' => $commGroupId,
                        'name' => $perm['name'],
                        'short_code' => $perm['short_code'],
                        'enable_view' => $perm['enable_view'],
                        'enable_add' => $perm['enable_add'],
                        'enable_edit' => $perm['enable_edit'],
                        'enable_delete' => $perm['enable_delete'],
                    ));
                    $catId = intval($this->db->insert_id());
                    // Grant newly created permissions to Admin role by default (Super Admin bypasses RBAC)
                    if ($catId > 0 && $adminRoleId > 0 && $this->db->table_exists('roles_permissions')) {
                        $this->db->insert('roles_permissions', array(
                            'role_id' => $adminRoleId,
                            'perm_cat_id' => $catId,
                            'can_view' => $perm['enable_view'],
                            'can_add' => $perm['enable_add'],
                            'can_edit' => $perm['enable_edit'],
                            'can_delete' => $perm['enable_delete'],
                        ));
                    }
                }
            }
        }

        // Register/update sidebar submenu under Communicate with granular RBAC permissions
        $waSidebarPerm = "('whatsapp_hub_overview', 'can_view') || ('whatsapp_hub_inbox', 'can_view') || ('whatsapp_hub_campaigns', 'can_view') || ('whatsapp_hub_templates', 'can_view') || ('whatsapp_hub_automations', 'can_view') || ('whatsapp_hub_settings', 'can_view')";
        if ($this->db->table_exists('sidebar_menus') && $this->db->table_exists('sidebar_sub_menus')) {
            $comm = $this->db->where('lang_key', 'communicate')->get('sidebar_menus')->row_array();
            if ($comm) {
                // Ensure Communicate top-level menu is visible to roles granted any WhatsApp Hub permission
                $currMenuPerm = (string) ($comm['access_permissions'] ?? '');
                if (strpos($currMenuPerm, 'whatsapp_hub_overview') === false) {
                    $updatedMenuPerm = trim($currMenuPerm) !== ''
                        ? $currMenuPerm . ' || ' . $waSidebarPerm
                        : $waSidebarPerm;
                    $this->db->where('id', $comm['id'])->update('sidebar_menus', array(
                        'access_permissions' => $updatedMenuPerm,
                    ));
                }

                $exists = $this->db->where('url', 'admin/whatsapphub')->get('sidebar_sub_menus')->row_array();
                $subData = array(
                    'sidebar_menu_id' => $comm['id'],
                    'menu' => 'WhatsApp Hub (Meta API)',
                    'key' => 'whatsapp_hub',
                    'lang_key' => 'whatsapp_hub',
                    'url' => 'admin/whatsapphub',
                    'level' => 12,
                    'access_permissions' => $waSidebarPerm,
                    'activate_controller' => 'whatsapphub',
                    'activate_methods' => 'index,inbox,campaigns,templates,automations,settings',
                    'is_active' => 1,
                );
                if (!$exists) {
                    $this->db->insert('sidebar_sub_menus', $subData);
                } elseif (strpos((string) ($exists['access_permissions'] ?? ''), 'whatsapp_hub_overview') === false || empty($exists['activate_controller'])) {
                    $this->db->where('id', $exists['id'])->update('sidebar_sub_menus', $subData);
                }

                // Hide legacy WhatsApp sidebar menus (replaced by WhatsApp Hub)
                $this->db->where_in('url', array(
                    'admin/mailsms/compose_whatsapp',
                    'admin/mailsms/whatsapp_template',
                    'admin/mailsms/whatsapp_log',
                ))->update('sidebar_sub_menus', array('is_active' => 0));
            }
        }
    }

    public function getSettings()
    {
        return $this->db->order_by('id', 'ASC')->limit(1)->get('whatsapp_hub_settings')->row_array();
    }

    public function saveSettings($data)
    {
        $row = $this->getSettings();
        if ($row) {
            $this->db->where('id', $row['id'])->update('whatsapp_hub_settings', $data);
            return true;
        }
        return $this->db->insert('whatsapp_hub_settings', $data);
    }

    public function normalizePhone($raw)
    {
        $digits = preg_replace('/\D+/', '', (string) $raw);
        if (strlen($digits) === 10) {
            $digits = '91' . $digits;
        }
        return $digits;
    }

    public function graphRequest($method, $endpoint, $payload = null, $settings = null)
    {
        if (!$settings) {
            $settings = $this->getSettings();
        }
        $token = trim((string) ($settings['access_token'] ?? ''));
        $ver = trim((string) ($settings['api_version'] ?? 'v21.0')) ?: 'v21.0';
        if ($token === '') {
            return array('ok' => false, 'code' => 0, 'error' => 'Meta Access Token is not configured.', 'data' => null);
        }

        $url = 'https://graph.facebook.com/' . $ver . '/' . ltrim($endpoint, '/');
        $ch = curl_init($url);
        $headers = array(
            'Authorization: Bearer ' . $token,
            'Content-Type: application/json',
        );
        $opts = array(
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_CUSTOMREQUEST => strtoupper($method),
        );
        if ($payload !== null && strtoupper($method) !== 'GET') {
            $opts[CURLOPT_POSTFIELDS] = json_encode($payload);
        }
        curl_setopt_array($ch, $opts);
        $raw = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        curl_close($ch);

        if ($curlErr) {
            return array('ok' => false, 'code' => $httpCode, 'error' => $curlErr, 'data' => null);
        }

        $decoded = json_decode((string) $raw, true);
        if ($httpCode >= 200 && $httpCode < 300 && empty($decoded['error'])) {
            return array('ok' => true, 'code' => $httpCode, 'error' => '', 'data' => $decoded);
        }

        $errMsg = $decoded['error']['error_user_msg']
            ?? $decoded['error']['message']
            ?? ('HTTP ' . $httpCode . ': ' . substr((string) $raw, 0, 250));
        return array('ok' => false, 'code' => $httpCode, 'error' => $errMsg, 'data' => $decoded);
    }

    public function testConnection()
    {
        $settings = $this->getSettings();
        $phoneId = trim((string) ($settings['phone_number_id'] ?? ''));
        if ($phoneId === '') {
            return array('ok' => false, 'error' => 'Phone Number ID is required.');
        }
        return $this->graphRequest('GET', $phoneId . '?fields=display_phone_number,verified_name,quality_rating', null, $settings);
    }

    public function getTemplates($onlyApproved = false)
    {
        if ($onlyApproved) {
            $this->db->where('status', 'APPROVED');
        }
        return $this->db->order_by('name', 'ASC')->get('whatsapp_hub_templates')->result_array();
    }

    public function getTemplateById($id)
    {
        return $this->db->where('id', intval($id))->get('whatsapp_hub_templates')->row_array();
    }

    public function syncTemplatesFromMeta()
    {
        $settings = $this->getSettings();
        $wabaId = trim((string) ($settings['waba_id'] ?? ''));
        if ($wabaId === '') {
            return array('ok' => false, 'error' => 'WhatsApp Business Account ID (WABA ID) is required to sync templates.');
        }

        $res = $this->graphRequest('GET', $wabaId . '/message_templates?limit=100', null, $settings);
        if (!$res['ok']) {
            return $res;
        }

        $list = $res['data']['data'] ?? array();
        $synced = 0;
        $now = date('Y-m-d H:i:s');

        foreach ($list as $tpl) {
            $name = $tpl['name'] ?? '';
            $lang = $tpl['language'] ?? 'en';
            if ($name === '') {
                continue;
            }

            $headerType = 'NONE';
            $headerText = '';
            $bodyText = '';
            $footerText = '';
            $buttons = array();

            foreach (($tpl['components'] ?? array()) as $comp) {
                $cType = strtoupper($comp['type'] ?? '');
                if ($cType === 'HEADER') {
                    $headerType = strtoupper($comp['format'] ?? 'TEXT');
                    $headerText = $comp['text'] ?? '';
                } elseif ($cType === 'BODY') {
                    $bodyText = $comp['text'] ?? '';
                } elseif ($cType === 'FOOTER') {
                    $footerText = $comp['text'] ?? '';
                } elseif ($cType === 'BUTTONS') {
                    $buttons = $comp['buttons'] ?? array();
                }
            }

            preg_match_all('/\{\{(\d+)\}\}/', $bodyText, $matches);
            $varCount = !empty($matches[1]) ? max(array_map('intval', $matches[1])) : 0;

            $row = array(
                'meta_template_id' => $tpl['id'] ?? null,
                'name' => $name,
                'language' => $lang,
                'category' => strtoupper($tpl['category'] ?? 'UTILITY'),
                'status' => strtoupper($tpl['status'] ?? 'PENDING'),
                'header_type' => $headerType,
                'header_text' => $headerText,
                'body_text' => $bodyText,
                'footer_text' => $footerText,
                'buttons_json' => !empty($buttons) ? json_encode($buttons) : null,
                'variables_count' => $varCount,
                'last_synced_at' => $now,
            );

            $existing = $this->db->where('name', $name)->where('language', $lang)->get('whatsapp_hub_templates')->row_array();
            if ($existing) {
                $this->db->where('id', $existing['id'])->update('whatsapp_hub_templates', $row);
            } else {
                $this->db->insert('whatsapp_hub_templates', $row);
            }
            $synced++;
        }

        return array('ok' => true, 'synced' => $synced);
    }

    public function createMetaTemplate($name, $category, $language, $headerText, $bodyText, $footerText = '', $bodyExamples = array())
    {
        $settings = $this->getSettings();
        $wabaId = trim((string) ($settings['waba_id'] ?? ''));
        if ($wabaId === '') {
            return array('ok' => false, 'error' => 'WABA ID is required in Settings before submitting templates.');
        }

        $cleanName = strtolower(preg_replace('/[^a-z0-9_]+/', '_', trim((string) $name)));
        $cleanName = trim($cleanName, '_');
        $bodyClean = trim((string) $bodyText);
        $headerClean = trim((string) $headerText);
        $footerClean = trim((string) $footerText);

        // Catch accidental non-numeric placeholders like {{name}}
        if (preg_match('/\{\{\s*[a-zA-Z_][a-zA-Z0-9_]*\s*\}\}/', $bodyClean)) {
            return array('ok' => false, 'error' => 'Meta requires numbered variables like {{1}}, {{2}}, {{3}} (not named variables like {{name}}). Please use the Tap to Insert Variable buttons.');
        }

        $components = array();
        if ($headerClean !== '') {
            $headerComp = array(
                'type' => 'HEADER',
                'format' => 'TEXT',
                'text' => $headerClean,
            );
            if (preg_match_all('/\{\{\s*(\d+)\s*\}\}/', $headerClean, $hMatches) && !empty($hMatches[1])) {
                $hMax = max(array_map('intval', $hMatches[1]));
                $hSamples = array();
                for ($i = 1; $i <= $hMax; $i++) {
                    $hSamples[] = 'Sunrise';
                }
                $headerComp['example'] = array('header_text' => $hSamples);
            }
            $components[] = $headerComp;
        }

        $bodyComp = array(
            'type' => 'BODY',
            'text' => $bodyClean,
        );
        preg_match_all('/\{\{\s*(\d+)\s*\}\}/', $bodyClean, $matches);
        $varCount = !empty($matches[1]) ? max(array_map('intval', $matches[1])) : 0;
        if ($varCount > 0) {
            $examples = array();
            for ($i = 1; $i <= $varCount; $i++) {
                $ex = '';
                if (is_array($bodyExamples) && isset($bodyExamples[$i - 1]) && trim((string) $bodyExamples[$i - 1]) !== '') {
                    $ex = trim((string) $bodyExamples[$i - 1]);
                } elseif (is_array($bodyExamples) && isset($bodyExamples[(string) $i]) && trim((string) $bodyExamples[(string) $i]) !== '') {
                    $ex = trim((string) $bodyExamples[(string) $i]);
                } else {
                    $ex = 'Sample ' . $i;
                }
                $examples[] = $ex;
            }
            $bodyComp['example'] = array('body_text' => array($examples));
        }
        $components[] = $bodyComp;

        if ($footerClean !== '') {
            $components[] = array(
                'type' => 'FOOTER',
                'text' => mb_substr(preg_replace('/\s+/', ' ', $footerClean), 0, 60),
            );
        }

        $payload = array(
            'name' => $cleanName,
            'language' => $language ?: 'en',
            'category' => strtoupper($category ?: 'UTILITY'),
            'components' => $components,
        );

        $res = $this->graphRequest('POST', $wabaId . '/message_templates', $payload, $settings);
        if ($res['ok']) {
            $existing = $this->db->where('name', $cleanName)->where('language', $language ?: 'en')->get('whatsapp_hub_templates')->row_array();
            $tplRow = array(
                'meta_template_id' => $res['data']['id'] ?? null,
                'name' => $cleanName,
                'language' => $language ?: 'en',
                'category' => strtoupper($category ?: 'UTILITY'),
                'status' => strtoupper($res['data']['status'] ?? 'PENDING'),
                'header_type' => $headerClean !== '' ? 'TEXT' : 'NONE',
                'header_text' => $headerClean,
                'body_text' => $bodyClean,
                'footer_text' => $footerClean,
                'variables_count' => $varCount,
                'last_synced_at' => date('Y-m-d H:i:s'),
            );
            if ($existing) {
                $this->db->where('id', $existing['id'])->update('whatsapp_hub_templates', $tplRow);
            } else {
                $this->db->insert('whatsapp_hub_templates', $tplRow);
            }
        }
        return $res;
    }

    public function deleteMetaTemplate($name)
    {
        $settings = $this->getSettings();
        $wabaId = trim((string) ($settings['waba_id'] ?? ''));
        $cleanName = trim((string) $name);
        if ($wabaId === '' || $cleanName === '') {
            return array('ok' => false, 'error' => 'WABA ID and template name are required.');
        }
        $res = $this->graphRequest('DELETE', $wabaId . '/message_templates?name=' . urlencode($cleanName), null, $settings);
        if ($res['ok']) {
            $this->db->where('name', $cleanName)->delete('whatsapp_hub_templates');
        }
        return $res;
    }

    public function getCategoryRate($category, $settings = null)
    {
        if (!$settings) {
            $settings = $this->getSettings();
        }
        $cat = strtoupper(trim((string) $category));
        if ($cat === 'MARKETING') {
            return floatval($settings['rate_marketing'] ?? 0.7800);
        }
        if ($cat === 'AUTHENTICATION') {
            return floatval($settings['rate_authentication'] ?? 0.1150);
        }
        if ($cat === 'SERVICE') {
            return floatval($settings['rate_service'] ?? 0.0000);
        }
        return floatval($settings['rate_utility'] ?? 0.1150);
    }

    public function sendTemplateMessage($toPhone, $contactName, $templateName, $language, $bodyParams = array(), $previewText = '', $campaignId = null, $category = 'UTILITY', $headerType = '', $headerMediaUrl = '', $headerFilename = '', $staffId = null, $staffName = null)
    {
        $settings = $this->getSettings();
        $phoneId = trim((string) ($settings['phone_number_id'] ?? ''));
        $to = $this->normalizePhone($toPhone);

        if ($phoneId === '' || $to === '') {
            return array('ok' => false, 'error' => 'Missing Phone Number ID or recipient phone.');
        }

        $components = array();
        $hType = strtoupper(trim((string) $headerType));
        $hUrl = trim((string) $headerMediaUrl);
        if (in_array($hType, array('IMAGE', 'VIDEO', 'DOCUMENT'), true) && $hUrl !== '') {
            $mediaKey = strtolower($hType);
            $mediaObj = array('link' => $hUrl);
            if ($mediaKey === 'document' && trim((string) $headerFilename) !== '') {
                $mediaObj['filename'] = trim((string) $headerFilename);
            }
            $components[] = array(
                'type' => 'header',
                'parameters' => array(
                    array('type' => $mediaKey, $mediaKey => $mediaObj),
                ),
            );
        }

        if (!empty($bodyParams)) {
            $params = array();
            foreach ($bodyParams as $val) {
                $params[] = array('type' => 'text', 'text' => (string) $val);
            }
            $components[] = array('type' => 'body', 'parameters' => $params);
        }

        $payload = array(
            'messaging_product' => 'whatsapp',
            'to' => $to,
            'type' => 'template',
            'template' => array(
                'name' => $templateName,
                'language' => array('code' => $language ?: 'en'),
            ),
        );
        if (!empty($components)) {
            $payload['template']['components'] = $components;
        }

        $res = $this->graphRequest('POST', $phoneId . '/messages', $payload, $settings);
        $wamid = $res['data']['messages'][0]['id'] ?? null;
        $cat = strtoupper(trim((string) $category)) ?: 'UTILITY';
        $cost = $res['ok'] ? $this->getCategoryRate($cat, $settings) : 0.0000;

        $this->db->insert('whatsapp_hub_messages', array(
            'campaign_id' => $campaignId,
            'wa_message_id' => $wamid,
            'contact_phone' => $to,
            'contact_name' => $contactName,
            'direction' => 'outbound',
            'message_type' => 'template',
            'message_category' => $cat,
            'template_name' => $templateName,
            'body_text' => $previewText ?: ('[Template: ' . $templateName . ']'),
            'media_url' => $hUrl !== '' ? $hUrl : null,
            'status' => $res['ok'] ? 'sent' : 'failed',
            'estimated_cost' => $cost,
            'error_message' => $res['ok'] ? null : $res['error'],
            'is_read_by_admin' => 1,
            'sent_by_staff_id' => $staffId ? intval($staffId) : null,
            'sent_by_name' => $staffName ? trim((string) $staffName) : null,
        ));
        $this->ensureConversationMeta($to, $contactName);

        $res['cost'] = $cost;
        return $res;
    }

    public function sendMediaMessage($toPhone, $contactName, $mediaType, $mediaUrl, $caption = '', $filename = '', $staffId = null, $staffName = null)
    {
        $settings = $this->getSettings();
        $phoneId = trim((string) ($settings['phone_number_id'] ?? ''));
        $to = $this->normalizePhone($toPhone);
        $type = strtolower(trim((string) $mediaType));
        $url = trim((string) $mediaUrl);

        if ($phoneId === '' || $to === '' || $url === '') {
            return array('ok' => false, 'error' => 'Missing Phone Number ID, recipient phone, or media URL.');
        }
        if (!in_array($type, array('image', 'video', 'document'), true)) {
            return array('ok' => false, 'error' => 'Invalid media type. Use image, video, or document.');
        }

        $mediaObj = array('link' => $url);
        if (trim((string) $caption) !== '') {
            $mediaObj['caption'] = trim((string) $caption);
        }
        if ($type === 'document' && trim((string) $filename) !== '') {
            $mediaObj['filename'] = trim((string) $filename);
        }

        $payload = array(
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $to,
            'type' => $type,
            $type => $mediaObj,
        );

        $res = $this->graphRequest('POST', $phoneId . '/messages', $payload, $settings);
        $wamid = $res['data']['messages'][0]['id'] ?? null;

        $this->db->insert('whatsapp_hub_messages', array(
            'wa_message_id' => $wamid,
            'contact_phone' => $to,
            'contact_name' => $contactName,
            'direction' => 'outbound',
            'message_type' => $type,
            'message_category' => 'SERVICE',
            'body_text' => trim((string) $caption) !== '' ? trim((string) $caption) : ('[' . ucfirst($type) . ']'),
            'media_url' => $url,
            'status' => $res['ok'] ? 'sent' : 'failed',
            'estimated_cost' => 0.0000,
            'error_message' => $res['ok'] ? null : $res['error'],
            'is_read_by_admin' => 1,
            'sent_by_staff_id' => $staffId ? intval($staffId) : null,
            'sent_by_name' => $staffName ? trim((string) $staffName) : null,
        ));
        $this->ensureConversationMeta($to, $contactName);

        return $res;
    }

    public function sendTextMessage($toPhone, $contactName, $text, $staffId = null, $staffName = null)
    {
        $settings = $this->getSettings();
        $phoneId = trim((string) ($settings['phone_number_id'] ?? ''));
        $to = $this->normalizePhone($toPhone);

        if ($phoneId === '' || $to === '') {
            return array('ok' => false, 'error' => 'Missing Phone Number ID or recipient phone.');
        }

        $payload = array(
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $to,
            'type' => 'text',
            'text' => array('preview_url' => true, 'body' => $text),
        );

        $res = $this->graphRequest('POST', $phoneId . '/messages', $payload, $settings);
        $wamid = $res['data']['messages'][0]['id'] ?? null;
        $cost = $res['ok'] ? $this->getCategoryRate('SERVICE', $settings) : 0.0000;

        $this->db->insert('whatsapp_hub_messages', array(
            'wa_message_id' => $wamid,
            'contact_phone' => $to,
            'contact_name' => $contactName,
            'direction' => 'outbound',
            'message_type' => 'text',
            'message_category' => 'SERVICE',
            'body_text' => $text,
            'status' => $res['ok'] ? 'sent' : 'failed',
            'estimated_cost' => $cost,
            'error_message' => $res['ok'] ? null : $res['error'],
            'is_read_by_admin' => 1,
            'sent_by_staff_id' => $staffId ? intval($staffId) : null,
            'sent_by_name' => $staffName ? trim((string) $staffName) : null,
        ));
        $this->ensureConversationMeta($to, $contactName);

        return $res;
    }

    public function getDashboardStats()
    {
        $settings = $this->getSettings();
        $sumByCat = function ($cat) {
            $r = $this->db->query(
                "SELECT COALESCE(SUM(estimated_cost), 0) AS total_cost FROM whatsapp_hub_messages WHERE direction = 'outbound' AND status != 'failed' AND message_category = ?",
                array($cat)
            )->row_array();
            return floatval($r['total_cost'] ?? 0);
        };
        $totalRow = $this->db->query(
            "SELECT COALESCE(SUM(estimated_cost), 0) AS total_cost FROM whatsapp_hub_messages WHERE direction = 'outbound' AND status != 'failed'"
        )->row_array();

        return array(
            'templates_approved' => $this->db->where('status', 'APPROVED')->count_all_results('whatsapp_hub_templates'),
            'templates_total' => $this->db->count_all('whatsapp_hub_templates'),
            'messages_sent' => $this->db->where('direction', 'outbound')->where('status !=', 'failed')->count_all_results('whatsapp_hub_messages'),
            'messages_delivered' => $this->db->where('direction', 'outbound')->where_in('status', array('delivered', 'read'))->count_all_results('whatsapp_hub_messages'),
            'messages_read' => $this->db->where('direction', 'outbound')->where('status', 'read')->count_all_results('whatsapp_hub_messages'),
            'messages_failed' => $this->db->where('direction', 'outbound')->where('status', 'failed')->count_all_results('whatsapp_hub_messages'),
            'unread_inbox' => $this->db->where('direction', 'inbound')->where('is_read_by_admin', 0)->count_all_results('whatsapp_hub_messages'),
            'campaigns_total' => $this->db->count_all('whatsapp_hub_campaigns'),
            'currency_symbol' => $settings['currency_symbol'] ?? '₹',
            'total_cost' => floatval($totalRow['total_cost'] ?? 0),
            'cost_utility' => $sumByCat('UTILITY'),
            'cost_marketing' => $sumByCat('MARKETING'),
            'cost_authentication' => $sumByCat('AUTHENTICATION'),
            'cost_service' => $sumByCat('SERVICE'),
        );
    }

    public function getCampaigns()
    {
        return $this->db->order_by('id', 'DESC')->limit(50)->get('whatsapp_hub_campaigns')->result_array();
    }

    public function createCampaign($title, $templateName, $templateLanguage, $audienceType, $totalCount, $createdBy = null, $templateCategory = 'UTILITY')
    {
        $this->db->insert('whatsapp_hub_campaigns', array(
            'title' => $title,
            'template_name' => $templateName,
            'template_language' => $templateLanguage,
            'template_category' => strtoupper($templateCategory ?: 'UTILITY'),
            'audience_type' => $audienceType,
            'total_count' => intval($totalCount),
            'status' => 'sending',
            'created_by' => $createdBy,
        ));
        return $this->db->insert_id();
    }

    public function updateCampaignCounters($campaignId, $sentDelta, $failedDelta, $markComplete = false, $costDelta = 0.0)
    {
        if (!$campaignId) {
            return;
        }
        $row = $this->db->where('id', intval($campaignId))->get('whatsapp_hub_campaigns')->row_array();
        if (!$row) {
            return;
        }
        $update = array(
            'sent_count' => intval($row['sent_count']) + intval($sentDelta),
            'failed_count' => intval($row['failed_count']) + intval($failedDelta),
            'total_cost' => floatval($row['total_cost'] ?? 0) + floatval($costDelta),
        );
        if ($markComplete) {
            $update['status'] = 'completed';
        }
        $this->db->where('id', intval($campaignId))->update('whatsapp_hub_campaigns', $update);
    }

    public function getAssignableStaff()
    {
        if (!$this->db->table_exists('staff')) {
            return array();
        }
        $this->db->select('staff.id, staff.name, staff.surname, staff.employee_id');
        $this->db->from('staff');
        $this->db->where('staff.is_active', 1);
        $this->db->order_by('staff.name', 'ASC');
        $rows = $this->db->get()->result_array();
        $out = array();
        foreach ($rows as $r) {
            $full = trim(($r['name'] ?? '') . ' ' . ($r['surname'] ?? ''));
            $out[] = array(
                'id' => intval($r['id']),
                'name' => $full !== '' ? $full : ('Staff #' . $r['id']),
                'employee_id' => $r['employee_id'] ?? '',
            );
        }
        return $out;
    }

    public function ensureConversationMeta($phone, $name = '', $reopenIfClosed = false)
    {
        $norm = $this->normalizePhone($phone);
        if ($norm === '' || !$this->db->table_exists('whatsapp_hub_conversations')) {
            return;
        }
        $existing = $this->db->where('contact_phone', $norm)->get('whatsapp_hub_conversations')->row_array();
        if (!$existing) {
            $this->db->insert('whatsapp_hub_conversations', array(
                'contact_phone' => $norm,
                'contact_name' => trim((string) $name),
                'assigned_to' => null,
                'department' => 'General',
                'status' => 'open',
            ));
        } else {
            $upd = array();
            if ($reopenIfClosed && ($existing['status'] ?? '') === 'closed') {
                $upd['status'] = 'open';
            }
            if (trim((string) $name) !== '' && empty($existing['contact_name'])) {
                $upd['contact_name'] = trim((string) $name);
            }
            if (!empty($upd)) {
                $this->db->where('id', $existing['id'])->update('whatsapp_hub_conversations', $upd);
            }
        }
    }

    public function getConversationMeta($phone)
    {
        $norm = $this->normalizePhone($phone);
        if ($norm === '' || !$this->db->table_exists('whatsapp_hub_conversations')) {
            return array('contact_phone' => $norm, 'assigned_to' => null, 'assigned_name' => '', 'department' => 'General', 'status' => 'open');
        }
        $this->ensureConversationMeta($norm);
        $row = $this->db->select('c.*, TRIM(CONCAT(COALESCE(s.name,""), " ", COALESCE(s.surname,""))) as assigned_name')
            ->from('whatsapp_hub_conversations c')
            ->join('staff s', 's.id = c.assigned_to', 'left')
            ->where('c.contact_phone', $norm)
            ->get()
            ->row_array();
        return $row ?: array('contact_phone' => $norm, 'assigned_to' => null, 'assigned_name' => '', 'department' => 'General', 'status' => 'open');
    }

    public function updateConversationMeta($phone, $assignedTo = null, $department = null, $status = null)
    {
        $norm = $this->normalizePhone($phone);
        if ($norm === '') {
            return false;
        }
        $this->ensureConversationMeta($norm);
        $upd = array();
        if ($assignedTo !== null) {
            $aid = intval($assignedTo);
            $upd['assigned_to'] = $aid > 0 ? $aid : null;
        }
        if ($department !== null) {
            $allowedDept = array('General', 'Admissions', 'Fees', 'Academics', 'Transport', 'Hostel');
            $upd['department'] = in_array($department, $allowedDept, true) ? $department : 'General';
        }
        if ($status !== null) {
            $allowedStatus = array('open', 'pending', 'closed');
            $st = strtolower(trim((string) $status));
            $upd['status'] = in_array($st, $allowedStatus, true) ? $st : 'open';
        }
        if (!empty($upd)) {
            $this->db->where('contact_phone', $norm)->update('whatsapp_hub_conversations', $upd);
        }
        return $this->getConversationMeta($norm);
    }

    public function addInternalNote($phone, $staffId, $staffName, $noteText)
    {
        $norm = $this->normalizePhone($phone);
        $text = trim((string) $noteText);
        if ($norm === '' || $text === '') {
            return false;
        }
        $this->ensureConversationMeta($norm);
        return $this->db->insert('whatsapp_hub_notes', array(
            'contact_phone' => $norm,
            'staff_id' => $staffId ? intval($staffId) : null,
            'staff_name' => trim((string) $staffName),
            'note_text' => $text,
        ));
    }

    public function getInternalNotes($phone)
    {
        $norm = $this->normalizePhone($phone);
        if ($norm === '' || !$this->db->table_exists('whatsapp_hub_notes')) {
            return array();
        }
        return $this->db->where('contact_phone', $norm)->order_by('id', 'ASC')->get('whatsapp_hub_notes')->result_array();
    }

    public function getConversations($search = '', $scope = 'all', $currentStaffId = 0, $statusFilter = '', $deptFilter = '')
    {
        $sql = "SELECT m.contact_phone,
                       MAX(NULLIF(m.contact_name, '')) as contact_name,
                       MAX(m.id) as last_msg_id,
                       MAX(m.created_at) as last_at,
                       SUM(CASE WHEN m.direction = 'inbound' AND m.is_read_by_admin = 0 THEN 1 ELSE 0 END) as unread_count,
                       MAX(CASE WHEN m.direction = 'inbound' THEN m.created_at ELSE NULL END) as last_inbound_at,
                       c.assigned_to,
                       TRIM(CONCAT(COALESCE(s.name, ''), ' ', COALESCE(s.surname, ''))) as assigned_name,
                       COALESCE(NULLIF(c.department, ''), 'General') as department,
                       COALESCE(NULLIF(c.status, ''), 'open') as chat_status
                FROM whatsapp_hub_messages m
                LEFT JOIN whatsapp_hub_conversations c ON c.contact_phone = m.contact_phone
                LEFT JOIN staff s ON s.id = c.assigned_to ";
        $where = array();
        $binds = array();
        if (trim($search) !== '') {
            $where[] = "(m.contact_phone LIKE ? OR m.contact_name LIKE ?)";
            $like = '%' . trim($search) . '%';
            $binds[] = $like;
            $binds[] = $like;
        }
        if ($scope === 'mine' && intval($currentStaffId) > 0) {
            $where[] = "c.assigned_to = ?";
            $binds[] = intval($currentStaffId);
        } elseif ($scope === 'unassigned') {
            $where[] = "(c.assigned_to IS NULL OR c.assigned_to = 0)";
        }
        if (in_array(strtolower($statusFilter), array('open', 'pending', 'closed'), true)) {
            $where[] = "COALESCE(NULLIF(c.status, ''), 'open') = ?";
            $binds[] = strtolower($statusFilter);
        }
        if (trim($deptFilter) !== '') {
            $where[] = "COALESCE(NULLIF(c.department, ''), 'General') = ?";
            $binds[] = trim($deptFilter);
        }
        if (!empty($where)) {
            $sql .= "WHERE " . implode(' AND ', $where) . " ";
        }
        $sql .= "GROUP BY m.contact_phone, c.assigned_to, s.name, s.surname, c.department, c.status ";
        if ($scope === 'unread') {
            $sql .= "HAVING unread_count > 0 ";
        }
        $sql .= "ORDER BY last_msg_id DESC LIMIT 150";
        $rows = $this->db->query($sql, $binds)->result_array();

        foreach ($rows as &$r) {
            $last = $this->db->select('body_text, direction, status')->where('id', $r['last_msg_id'])->get('whatsapp_hub_messages')->row_array();
            $r['last_body'] = $last['body_text'] ?? '';
            $r['last_direction'] = $last['direction'] ?? 'outbound';
            $r['last_status'] = $last['status'] ?? '';
            $r['window_open'] = !empty($r['last_inbound_at']) && (time() - strtotime($r['last_inbound_at'])) < 86400;
            $r['assigned_name'] = trim((string) ($r['assigned_name'] ?? ''));
        }
        return $rows;
    }

    public function getAutomations()
    {
        return $this->db->order_by('id', 'DESC')->get('whatsapp_hub_automations')->result_array();
    }

    public function saveAutomation($keyword, $matchType, $replyText, $id = 0)
    {
        $row = array(
            'keyword' => trim((string) $keyword),
            'match_type' => ($matchType === 'exact') ? 'exact' : 'contains',
            'reply_text' => trim((string) $replyText),
        );
        if ($id > 0) {
            return $this->db->where('id', intval($id))->update('whatsapp_hub_automations', $row);
        }
        $row['is_active'] = 1;
        return $this->db->insert('whatsapp_hub_automations', $row);
    }

    public function toggleAutomation($id)
    {
        $row = $this->db->where('id', intval($id))->get('whatsapp_hub_automations')->row_array();
        if (!$row) {
            return false;
        }
        $newState = $row['is_active'] ? 0 : 1;
        return $this->db->where('id', intval($id))->update('whatsapp_hub_automations', array('is_active' => $newState));
    }

    public function deleteAutomation($id)
    {
        return $this->db->where('id', intval($id))->delete('whatsapp_hub_automations');
    }

    public function getDailyAnalytics($days = 7)
    {
        $days = max(1, min(30, intval($days)));
        $start = date('Y-m-d 00:00:00', strtotime('-' . ($days - 1) . ' days'));
        $rows = $this->db->query(
            "SELECT DATE(created_at) as dt,
                    SUM(CASE WHEN direction='outbound' AND status != 'failed' THEN 1 ELSE 0 END) as sent_cnt,
                    SUM(CASE WHEN direction='outbound' AND status IN ('delivered','read') THEN 1 ELSE 0 END) as deliv_cnt,
                    SUM(CASE WHEN direction='outbound' AND status='read' THEN 1 ELSE 0 END) as read_cnt,
                    SUM(CASE WHEN direction='inbound' THEN 1 ELSE 0 END) as in_cnt
             FROM whatsapp_hub_messages
             WHERE created_at >= ?
             GROUP BY DATE(created_at)
             ORDER BY dt ASC",
            array($start)
        )->result_array();

        $map = array();
        foreach ($rows as $r) {
            $map[$r['dt']] = $r;
        }
        $out = array();
        for ($i = $days - 1; $i >= 0; $i--) {
            $d = date('Y-m-d', strtotime("-{$i} days"));
            $out[] = array(
                'date' => $d,
                'label' => date('d M', strtotime($d)),
                'sent' => intval($map[$d]['sent_cnt'] ?? 0),
                'delivered' => intval($map[$d]['deliv_cnt'] ?? 0),
                'read' => intval($map[$d]['read_cnt'] ?? 0),
                'inbound' => intval($map[$d]['in_cnt'] ?? 0),
            );
        }
        return $out;
    }

    public function getConversationMessages($phone)
    {
        $norm = $this->normalizePhone($phone);
        $this->db->where('contact_phone', $norm)->where('direction', 'inbound')->update('whatsapp_hub_messages', array('is_read_by_admin' => 1));
        return $this->db->where('contact_phone', $norm)->order_by('id', 'ASC')->limit(200)->get('whatsapp_hub_messages')->result_array();
    }

    public function handleWebhookPayload($rawBody)
    {
        $data = json_decode((string) $rawBody, true);
        if (empty($data['entry'])) {
            return;
        }

        foreach ($data['entry'] as $entry) {
            foreach (($entry['changes'] ?? array()) as $change) {
                $val = $change['value'] ?? array();

                // 1. Incoming messages
                if (!empty($val['messages'])) {
                    $contactsMap = array();
                    foreach (($val['contacts'] ?? array()) as $c) {
                        if (!empty($c['wa_id'])) {
                            $contactsMap[$c['wa_id']] = $c['profile']['name'] ?? '';
                        }
                    }

                    foreach ($val['messages'] as $msg) {
                        $wamid = $msg['id'] ?? null;
                        if ($wamid && $this->db->where('wa_message_id', $wamid)->count_all_results('whatsapp_hub_messages') > 0) {
                            continue;
                        }
                        $from = $this->normalizePhone($msg['from'] ?? '');
                        $type = $msg['type'] ?? 'text';
                        $body = '';
                        if ($type === 'text') {
                            $body = $msg['text']['body'] ?? '';
                        } elseif ($type === 'button') {
                            $body = $msg['button']['text'] ?? '[Button Reply]';
                        } elseif ($type === 'interactive') {
                            $body = $msg['interactive']['button_reply']['title'] ?? $msg['interactive']['list_reply']['title'] ?? '[Interactive Reply]';
                        } else {
                            $body = '[' . strtoupper($type) . ' message]';
                        }

                        $this->db->insert('whatsapp_hub_messages', array(
                            'wa_message_id' => $wamid,
                            'contact_phone' => $from,
                            'contact_name' => $contactsMap[$from] ?? '',
                            'direction' => 'inbound',
                            'message_type' => $type,
                            'body_text' => $body,
                            'status' => 'received',
                            'is_read_by_admin' => 0,
                        ));
                        $this->ensureConversationMeta($from, $contactsMap[$from] ?? '', true);

                        // Auto-Reply Keyword Bot
                        if ($from !== '' && trim($body) !== '') {
                            $rules = $this->db->where('is_active', 1)->get('whatsapp_hub_automations')->result_array();
                            $lowerBody = strtolower(trim($body));
                            foreach ($rules as $rule) {
                                $kw = strtolower(trim((string) $rule['keyword']));
                                if ($kw === '') {
                                    continue;
                                }
                                $matched = ($rule['match_type'] === 'exact')
                                    ? ($lowerBody === $kw)
                                    : (strpos($lowerBody, $kw) !== false);
                                if ($matched) {
                                    $this->sendTextMessage($from, $contactsMap[$from] ?? '', $rule['reply_text']);
                                    $this->db->set('hit_count', 'hit_count + 1', false)->where('id', $rule['id'])->update('whatsapp_hub_automations');
                                    break;
                                }
                            }
                        }
                    }
                }

                // 2. Delivery / Read / Failed status updates
                if (!empty($val['statuses'])) {
                    foreach ($val['statuses'] as $st) {
                        $wamid = $st['id'] ?? '';
                        $newStatus = strtolower($st['status'] ?? '');
                        if ($wamid === '' || $newStatus === '') {
                            continue;
                        }
                        $existing = $this->db->where('wa_message_id', $wamid)->get('whatsapp_hub_messages')->row_array();
                        if (!$existing) {
                            continue;
                        }

                        $errMsg = null;
                        if ($newStatus === 'failed' && !empty($st['errors'][0])) {
                            $errMsg = ($st['errors'][0]['title'] ?? 'Failed') . ' (' . ($st['errors'][0]['code'] ?? '') . ')';
                        }

                        $this->db->where('id', $existing['id'])->update('whatsapp_hub_messages', array(
                            'status' => $newStatus,
                            'error_message' => $errMsg,
                        ));

                        if (!empty($existing['campaign_id']) && $existing['status'] !== $newStatus) {
                            $cid = intval($existing['campaign_id']);
                            if ($newStatus === 'delivered') {
                                $this->db->set('delivered_count', 'delivered_count + 1', false)->where('id', $cid)->update('whatsapp_hub_campaigns');
                            } elseif ($newStatus === 'read') {
                                $this->db->set('read_count', 'read_count + 1', false)->where('id', $cid)->update('whatsapp_hub_campaigns');
                            }
                        }
                    }
                }
            }
        }
    }
}
