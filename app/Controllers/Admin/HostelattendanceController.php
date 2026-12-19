<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

/**
 * HostelattendanceController
 *
 * Auto-generated CI4 controller migrating CI3 Hostelattendance.
 */
class HostelattendanceController extends BaseController
{
    public function index()
    {
        return $this->dispatchLegacy('Hostelattendance', 'index', func_get_args());
    }

    public function save()
    {
        return $this->dispatchLegacy('Hostelattendance', 'save', func_get_args());
    }

    public function monthly_report()
    {
        return $this->dispatchLegacy('Hostelattendance', 'monthly_report', func_get_args());
    }

    public function academic_year_report()
    {
        return $this->dispatchLegacy('Hostelattendance', 'academic_year_report', func_get_args());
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