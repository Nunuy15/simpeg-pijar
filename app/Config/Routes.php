<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// Redirect root to login
$routes->get('/', 'Auth::login');
$routes->get('/login', 'Auth::login', ['as' => 'login']);

// Auth Routes
$routes->group('auth', function ($routes) {
    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::login');
    $routes->get('logout', 'Auth::logout', ['filter' => 'auth']);
    $routes->get('profile', 'Auth::profile', ['filter' => 'auth']);
    $routes->get('change-password', 'Auth::changePassword', ['filter' => 'auth']);
    $routes->post('change-password', 'Auth::changePassword', ['filter' => 'auth']);
});

// Dashboard Routes (Protected)
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth']);

// Master Data Routes (Protected)
$routes->group('master', ['filter' => 'auth'], function ($routes) {
    // Departments
    $routes->group('departments', function ($routes) {
        $routes->get('/', 'Master\Departments::index');
        $routes->get('create', 'Master\Departments::create');
        $routes->post('store', 'Master\Departments::store');
        $routes->get('edit/(:num)', 'Master\Departments::edit/$1');
        $routes->post('update/(:num)', 'Master\Departments::update/$1');
        $routes->get('delete/(:num)', 'Master\Departments::delete/$1');
    });
    
    // Positions
    $routes->group('positions', function ($routes) {
        $routes->get('/', 'Master\Positions::index');
        $routes->get('create', 'Master\Positions::create');
        $routes->post('store', 'Master\Positions::store');
        $routes->get('edit/(:num)', 'Master\Positions::edit/$1');
        $routes->post('update/(:num)', 'Master\Positions::update/$1');
        $routes->get('delete/(:num)', 'Master\Positions::delete/$1');
    });
    
    // Employees
    $routes->group('employees', function ($routes) {
        $routes->get('/', 'Master\Employees::index');
        $routes->get('create', 'Master\Employees::create');
        $routes->post('store', 'Master\Employees::store');
        $routes->get('show/(:num)', 'Master\Employees::show/$1');
        $routes->get('edit/(:num)', 'Master\Employees::edit/$1');
        $routes->post('update/(:num)', 'Master\Employees::update/$1');
        $routes->get('delete/(:num)', 'Master\Employees::delete/$1');
    });
    
    // Users
    $routes->group('users', function ($routes) {
        $routes->get('/', 'Master\Users::index');
        $routes->get('create', 'Master\Users::create');
        $routes->post('store', 'Master\Users::store');
        $routes->get('edit/(:num)', 'Master\Users::edit/$1');
        $routes->post('update/(:num)', 'Master\Users::update/$1');
        $routes->get('delete/(:num)', 'Master\Users::delete/$1');
    });
});

// Attendance Routes (Protected)
$routes->group('attendance', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'Attendance::index');
    $routes->post('checkin', 'Attendance::checkIn');
    $routes->post('checkout', 'Attendance::checkOut');
    $routes->get('history', 'Attendance::history');
    $routes->get('report', 'Attendance::report');
});

// Leave Routes (Protected)
$routes->group('leave', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'Leave::index');
    $routes->get('create', 'Leave::create');
    $routes->post('store', 'Leave::store');
    $routes->get('show/(:num)', 'Leave::show/$1');
    $routes->post('approve/(:num)', 'Leave::approve/$1');
    $routes->post('reject/(:num)', 'Leave::reject/$1');
    $routes->get('history', 'Leave::history');
});

// Payroll Routes (Protected - Admin/HR only)
$routes->group('payroll', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'Payroll::index');
    $routes->get('generate', 'Payroll::generate');
    $routes->post('generate', 'Payroll::processGenerate');
    $routes->get('show/(:num)', 'Payroll::show/$1');
    $routes->get('slip/(:num)', 'Payroll::slip/$1');
    $routes->get('history', 'Payroll::history');
});

// Performance Routes (Protected)
$routes->group('performance', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'Performance::index');
    $routes->get('create', 'Performance::create');
    $routes->post('store', 'Performance::store');
    $routes->get('show/(:num)', 'Performance::show/$1');
    $routes->get('edit/(:num)', 'Performance::edit/$1');
    $routes->post('update/(:num)', 'Performance::update/$1');
    $routes->get('history', 'Performance::history');
});

// Reports Routes (Protected)
$routes->group('reports', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'Reports::index');
    $routes->get('employees', 'Reports::employees');
    $routes->get('attendance', 'Reports::attendance');
    $routes->get('payroll', 'Reports::payroll');
    $routes->get('leave', 'Reports::leave');
    $routes->get('performance', 'Reports::performance');
    $routes->get('export/(:segment)/(:any)', 'Reports::export/$1/$2');
});
