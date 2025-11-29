<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\EmployeeModel;
use App\Models\AttendanceModel;
use App\Models\LeaveModel;
use App\Models\PayrollModel;
use CodeIgniter\HTTP\ResponseInterface;

class Dashboard extends BaseController
{
    protected $employeeModel;
    protected $attendanceModel;
    protected $leaveModel;
    protected $payrollModel;

    public function __construct()
    {
        $this->employeeModel = new EmployeeModel();
        $this->attendanceModel = new AttendanceModel();
        $this->leaveModel = new LeaveModel();
        $this->payrollModel = new PayrollModel();
        helper('auth');
    }

    public function index()
    {
        if (!isLoggedIn()) {
            return redirect()->to('/auth/login');
        }

        $data = [
            'title' => 'Dashboard',
            'role' => userRole(),
        ];

        // Get statistics based on user role
        switch (userRole()) {
            case 'admin':
            case 'hr':
                $data['total_employees'] = $this->employeeModel->where('is_active', 1)->countAllResults(false);
                $data['total_attendance_today'] = $this->attendanceModel
                    ->where('attendance_date', date('Y-m-d'))
                    ->countAllResults(false);
                $data['pending_leaves'] = $this->leaveModel
                    ->where('status', 'pending')
                    ->countAllResults(false);
                $data['this_month_payroll'] = $this->payrollModel
                    ->where('period_month', date('m'))
                    ->where('period_year', date('Y'))
                    ->countAllResults(false);
                break;
                
            case 'manager':
                $data['team_attendance_today'] = $this->attendanceModel
                    ->join('employees', 'employees.id = attendances.employee_id')
                    ->where('employees.manager_id', employeeId())
                    ->where('attendance_date', date('Y-m-d'))
                    ->countAllResults(false);
                $data['pending_approvals'] = $this->leaveModel
                    ->join('employees', 'employees.id = leaves.employee_id')
                    ->where('employees.manager_id', employeeId())
                    ->where('status', 'pending')
                    ->countAllResults(false);
                break;
                
            case 'employee':
                $data['my_attendance_today'] = $this->attendanceModel
                    ->where('employee_id', employeeId())
                    ->where('attendance_date', date('Y-m-d'))
                    ->first();
                $data['my_leaves'] = $this->leaveModel
                    ->where('employee_id', employeeId())
                    ->orderBy('created_at', 'DESC')
                    ->limit(5)
                    ->findAll();
                break;
        }

        return view('dashboard/index', $data);
    }
}
