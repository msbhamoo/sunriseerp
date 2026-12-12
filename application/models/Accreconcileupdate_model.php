<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

/**
 * One-time automatic reconciliation fixer for fee collection vouchers.
 *
 * Runs automatically once after deployment (tracked in app_db_updates) when an
 * Accounts page is opened, reversing orphaned/stale fee vouchers caused by the
 * case-sensitive Accounts_integration path issue and re-syncing affected deposits.
 */
class Accreconcileupdate_model extends MY_Model
{
    const CODE = 'acc_fee_reconcile_2026_12';
    const TITLE = 'Reconcile orphaned, amount-mismatched, and mode-mismatched fee vouchers';
    const LOG_TABLE = 'app_db_updates';
    const MAX_AUTO_ATTEMPTS = 3;

    private static $current = null;
    private static $running = false;
    private $log = [];

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Run the reconciliation fix once if it has not succeeded yet.
     */
    public function ensure()
    {
        if (self::$running || $this->isCurrent()) {
            return;
        }
        if (!$this->db->table_exists('acc_vouchers') || !$this->db->table_exists('student_fees_deposite')) {
            return;
        }
        $row = $this->getRecord();
        if ($row && (int) $row['attempts'] >= self::MAX_AUTO_ATTEMPTS) {
            return;
        }
        $this->run('auto');
    }

    public function isCurrent()
    {
        if (self::$current === null) {
            self::$current = false;
            if ($this->db->table_exists(self::LOG_TABLE)) {
                $r = $this->db->where('code', self::CODE)->get(self::LOG_TABLE)->row_array();
                self::$current = $r && $r['status'] === 'done';
            }
        }
        return self::$current;
    }

    public function getRecord()
    {
        if (!$this->db->table_exists(self::LOG_TABLE)) {
            return null;
        }
        return $this->db->where('code', self::CODE)->get(self::LOG_TABLE)->row_array();
    }

    /**
     * Execute the one-time reconciliation cleanup under a MySQL advisory lock.
     */
    public function run($by = 'auto')
    {
        if (self::$running) {
            return ['status' => 'busy', 'log' => ['Already running in this request.']];
        }
        self::$running = true;
        $this->log = [];
        $debug = $this->db->db_debug;
        $this->db->db_debug = false;

        $lock = $this->db->query("SELECT GET_LOCK('acc_fee_reconcile_2026_12', 15) AS l")->row();
        if (!$lock || (int) $lock->l !== 1) {
            self::$running = false;
            $this->db->db_debug = $debug;
            return ['status' => 'busy', 'log' => ['Another reconciliation run is in progress.']];
        }

        try {
            $this->_ensureLogTable();
            self::$current = null;
            if ($this->isCurrent() && $by === 'auto') {
                return ['status' => 'done', 'log' => ['Already applied.']];
            }

            $this->_record([
                'status'     => 'running',
                'started_at' => date('Y-m-d H:i:s'),
                'run_by'     => (string) $by,
            ], true);

            $stats = $this->_reconcileFeeVouchers();

            $this->_record([
                'status'      => 'done',
                'finished_at' => date('Y-m-d H:i:s'),
            ]);
            self::$current = true;

            return ['status' => 'done', 'stats' => $stats, 'log' => $this->log];
        } catch (\Throwable $e) {
            $this->_log('FAILED: ' . $e->getMessage());
            $this->_record([
                'status'      => 'failed',
                'finished_at' => date('Y-m-d H:i:s'),
            ]);
            return ['status' => 'failed', 'log' => $this->log];
        } finally {
            $this->db->query("SELECT RELEASE_LOCK('acc_fee_reconcile_2026_12')");
            $this->db->db_debug = $debug;
            self::$running = false;
        }
    }

    /**
     * Reverse orphaned/mismatched fee vouchers and re-sync affected deposits.
     */
    private function _reconcileFeeVouchers()
    {
        $settings = $this->db->where('id', 1)->get('acc_settings')->row_array();
        if (empty($settings) || (int) ($settings['enable_fee_sync'] ?? 0) !== 1) {
            $this->_log('Skipped: fee sync is disabled in acc_settings.');
            return ['reversed_orphans' => 0, 'reversed_mismatches' => 0, 'resynced_deposits' => 0];
        }
        $receipt_lid = (int) ($settings['fee_receipt_ledger_id'] ?? 0);
        $income_lid = (int) ($settings['fee_income_ledger_id'] ?? 0);
        if (!$receipt_lid || !$income_lid
            || !$this->db->where('id', $receipt_lid)->get('acc_ledgers')->row()
            || !$this->db->where('id', $income_lid)->get('acc_ledgers')->row()) {
            throw new \RuntimeException('Required fee receipt/income ledgers are not configured in acc_settings.');
        }

        $this->load->model('accvoucher_model');
        $this->load->library('accounts_integration');

        // Load all fee deposits; track any malformed JSON so we never falsely treat them as deleted.
        $deposits = [];
        $decode_errors = [];
        $rows = $this->db->select('id, amount_detail')->get('student_fees_deposite')->result_array();
        foreach ($rows as $r) {
            $raw = trim((string) ($r['amount_detail'] ?? ''));
            if ($raw === '' || $raw === '[]' || $raw === '{}') {
                $deposits[(int) $r['id']] = [];
                continue;
            }
            $decoded = json_decode($raw, true);
            if (!is_array($decoded)) {
                $decode_errors[(int) $r['id']] = true;
                continue;
            }
            $deposits[(int) $r['id']] = $decoded;
        }

        // Scope automatic cleanup strictly to post-CI4-cutover vouchers (>= 2026-10-31)
        // so older historical books remain untouched unless fixed manually via the UI.
        $vouchers = $this->db->query(
            "SELECT v.id, v.voucher_no, v.voucher_date, v.reference_module, v.reference_id,
                    (SELECT COALESCE(SUM(vi.debit_amount), 0) FROM acc_voucher_items vi WHERE vi.voucher_id = v.id) AS dr,
                    (SELECT GROUP_CONCAT(DISTINCT g.system_name)
                       FROM acc_voucher_items vi
                       JOIN acc_ledgers l ON l.id = vi.ledger_id
                       LEFT JOIN acc_ledger_groups g ON g.id = l.group_id
                      WHERE vi.voucher_id = v.id AND vi.debit_amount > 0) AS dr_groups
               FROM acc_vouchers v
              WHERE v.status = 'posted'
                AND v.voucher_date >= '2026-10-31'
                AND v.reference_module IN ('fee_collection', 'fee_discount')
                AND v.reference_id IS NOT NULL
                AND v.reference_id NOT LIKE '%_rev'
              ORDER BY v.id ASC"
        )->result_array();

        $bank_modes = ['cheque', 'dd', 'upi', 'bank_transfer', 'bank transfer', 'net banking', 'net_banking'];
        $reversed_orphans = 0;
        $reversed_mismatches = 0;
        $resync_deposit_ids = [];

        foreach ($vouchers as $v) {
            $ref = (string) $v['reference_id'];
            $is_discount = ($v['reference_module'] === 'fee_discount');
            $base_ref = $is_discount ? preg_replace('/_disc$/', '', $ref) : $ref;

            if (strpos($base_ref, '_') === false) {
                continue; // Skip legacy truncated references; handled by accounts/repair
            }
            $parts = explode('_', $base_ref, 2);
            $deposit_id = (int) ($parts[0] ?? 0);
            $sub_inv = (string) ($parts[1] ?? '');

            if ($deposit_id <= 0 || $sub_inv === '' || isset($decode_errors[$deposit_id])) {
                continue;
            }

            $sub_exists = isset($deposits[$deposit_id]) && isset($deposits[$deposit_id][$sub_inv]);
            if (!$sub_exists) {
                if ($this->accvoucher_model->reverseAutoSyncVoucher((int) $v['id'])) {
                    $reversed_orphans++;
                    $this->_log("Reversed orphan {$v['reference_module']} voucher {$v['voucher_no']} ({$ref})");
                }
                continue;
            }

            if ($is_discount) {
                continue;
            }

            $fee = $deposits[$deposit_id][$sub_inv];
            $collected = floatval($fee['amount'] ?? 0) + floatval($fee['amount_fine'] ?? 0);
            if ($collected <= 0) {
                continue;
            }

            $amount_differs = abs((float) $v['dr'] - $collected) > 0.01;
            $mode = strtolower((string) ($fee['payment_mode'] ?? 'cash'));
            $groups = (string) ($v['dr_groups'] ?? '');
            $mode_differs = ($mode === 'cash' && strpos($groups, 'cash') === false)
                || (in_array($mode, $bank_modes, true) && strpos($groups, 'bank') === false);

            if ($amount_differs || $mode_differs) {
                $reason = $amount_differs ? 'amount mismatch' : 'payment mode mismatch';
                if ($this->accvoucher_model->reverseAutoSyncVoucher((int) $v['id'])) {
                    $reversed_mismatches++;
                    $resync_deposit_ids[$deposit_id] = true;
                    $this->_log("Reversed stale voucher {$v['voucher_no']} ({$ref}) due to {$reason}");
                }
            }
        }

        $resynced = 0;
        foreach (array_keys($resync_deposit_ids) as $dep_id) {
            if ($this->accounts_integration->sync_fee($dep_id)) {
                $resynced++;
                $this->_log("Re-synced fee deposit #{$dep_id}");
            }
        }

        $bulk = $this->accounts_integration->sync_all_fees();
        $this->_log('sync_all_fees: ' . ($bulk['message'] ?? 'done'));

        return [
            'reversed_orphans'    => $reversed_orphans,
            'reversed_mismatches' => $reversed_mismatches,
            'resynced_deposits'   => $resynced,
        ];
    }

    private function _ensureLogTable()
    {
        $this->db->query(
            "CREATE TABLE IF NOT EXISTS `" . self::LOG_TABLE . "` (
                `code` VARCHAR(64) NOT NULL,
                `title` VARCHAR(255) NOT NULL,
                `status` ENUM('pending','running','done','failed') NOT NULL DEFAULT 'pending',
                `attempts` INT NOT NULL DEFAULT 0,
                `backup_prefix` VARCHAR(32) DEFAULT NULL,
                `run_by` VARCHAR(64) DEFAULT NULL,
                `log` MEDIUMTEXT,
                `started_at` DATETIME DEFAULT NULL,
                `finished_at` DATETIME DEFAULT NULL,
                PRIMARY KEY (`code`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );
    }

    private function _record($fields, $bump_attempts = false)
    {
        $exists = $this->db->where('code', self::CODE)->get(self::LOG_TABLE)->row_array();
        $fields['log'] = implode("\n", $this->log);
        if ($exists) {
            if ($bump_attempts) {
                $fields['attempts'] = (int) $exists['attempts'] + 1;
            }
            $this->db->where('code', self::CODE)->update(self::LOG_TABLE, $fields);
        } else {
            $fields['code'] = self::CODE;
            $fields['title'] = self::TITLE;
            $fields['attempts'] = $bump_attempts ? 1 : 0;
            $this->db->insert(self::LOG_TABLE, $fields);
        }
    }

    private function _log($msg)
    {
        $this->log[] = '[' . date('H:i:s') . '] ' . $msg;
    }
}
