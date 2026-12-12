<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CertificateregisterModel;
use App\Models\ScholarregisterModel;
use App\Models\SettingModel;
use App\Models\StudentModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use Mpdf\Mpdf;

/**
 * CertificateregisterController
 *
 * Auto-generated CI4 controller migrating CI3 Certificateregister.
 */
class CertificateregisterController extends BaseController
{
    public function index()
    {
        return $this->dispatchLegacy('Certificateregister', 'index', func_get_args());
    }

    public function generate($student_id = null)
    {
        return $this->dispatchLegacy('Certificateregister', 'generate', func_get_args());
    }

    public function settings()
    {
        return $this->dispatchLegacy('Certificateregister', 'settings', func_get_args());
    }

    public function download($cert_id)
    {
        $certModel = new CertificateregisterModel();
        $cert = $certModel->get($cert_id);
        if (empty($cert)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $studentId = (int) $cert['student_id'];
        $studentModel = new StudentModel();
        $settingModel = new SettingModel();
        $scholarregisterModel = new ScholarregisterModel();

        $data = [
            'student_data'           => $studentModel->get($studentId),
            'cert'                   => $cert,
            'custom_data'            => json_decode($cert['custom_data'] ?? '{}', true) ?? [],
            'sch_setting_detail'     => $settingModel->getSetting(),
            'general_purpose_header' => $settingModel->get_general_purpose_header(),
            'academic_history'       => $scholarregisterModel->get_history_by_student($studentId),
        ];

        $html = view('admin/certificateregister/print_certificate', $data);

        if (!class_exists(Mpdf::class)) {
            $omnipayAutoload = APPPATH . 'third_party/omnipay/vendor/autoload.php';
            if (!file_exists($omnipayAutoload)) {
                $omnipayAutoload = ROOTPATH . 'application/third_party/omnipay/vendor/autoload.php';
            }
            require_once $omnipayAutoload;
        }

        @ini_set('pcre.backtrack_limit', '10000000');
        $mpdf = new Mpdf([
            'tempDir'       => WRITEPATH . 'cache',
            'mode'          => 'utf-8',
            'default_font'  => 'roboto',
            'margin_left'   => 2,
            'margin_right'  => 2,
            'margin_top'    => 2,
            'margin_bottom' => 2,
            'format'        => 'Legal',
        ]);
        $mpdf->SetDisplayMode('fullpage');
        $mpdf->showWatermarkImage = true;
        $mpdf->WriteHTML($html);

        $filename = ($cert['certificate_number'] ?: 'certificate') . '.pdf';
        $pdfContent = $mpdf->Output($filename, 'S');

        return $this->response
            ->setStatusCode(200)
            ->setContentType('application/pdf', '')
            ->setHeader('Content-Disposition', 'inline; filename="' . $filename . '"')
            ->setBody($pdfContent);
    }

    public function revert($id)
    {
        return $this->dispatchLegacy('Certificateregister', 'revert', func_get_args());
    }

    public function search_student_ajax()
    {
        return $this->dispatchLegacy('Certificateregister', 'search_student_ajax', func_get_args());
    }

    public function get_student_fee_summary_ajax()
    {
        return $this->dispatchLegacy('Certificateregister', 'get_student_fee_summary_ajax', func_get_args());
    }

    public function get_cert_number_ajax()
    {
        return $this->dispatchLegacy('Certificateregister', 'get_cert_number_ajax', func_get_args());
    }

    public function save_scholar_history_ajax()
    {
        return $this->dispatchLegacy('Certificateregister', 'save_scholar_history_ajax', func_get_args());
    }

    public function generate_cert_ajax()
    {
        return $this->dispatchLegacy('Certificateregister', 'generate_cert_ajax', func_get_args());
    }

    protected function dispatchLegacy(string $controller, string $method, array $params)
    {
        // Set up compatibility environment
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