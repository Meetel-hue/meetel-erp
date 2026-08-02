<?php
/**
 * Route table: [HTTP method, URI pattern, Controller, action, middleware[]]
 * Patterns use {param} placeholders, e.g. /customers/{id}/edit
 */
return [
    // Auth
    ['GET',  '/login',  'AuthController', 'showLogin', []],
    ['POST', '/login',  'AuthController', 'login', []],
    ['POST', '/logout', 'AuthController', 'logout', ['auth']],

    // Dashboard
    ['GET', '/', 'DashboardController', 'index', ['auth']],
    ['GET', '/dashboard', 'DashboardController', 'index', ['auth']],
    ['GET', '/dashboard/chart-data', 'DashboardController', 'chartData', ['auth']],

    // Customers
    ['GET',  '/customers', 'CustomerController', 'index', ['auth']],
    ['GET',  '/customers/import', 'CustomerImportController', 'index', ['auth', 'role:super_admin,admin,sales_manager,crm_manager']],
    ['POST', '/customers/import', 'CustomerImportController', 'import', ['auth', 'role:super_admin,admin,sales_manager,crm_manager']],
    ['GET',  '/customers/import/template', 'CustomerImportController', 'template', ['auth', 'role:super_admin,admin,sales_manager,crm_manager']],
    ['GET',  '/customers/create', 'CustomerController', 'create', ['auth', 'role:super_admin,admin,sales_manager,crm_manager']],
    ['POST', '/customers', 'CustomerController', 'store', ['auth', 'role:super_admin,admin,sales_manager,crm_manager']],
    ['GET',  '/customers/{id}', 'CustomerController', 'show', ['auth']],
    ['GET',  '/customers/{id}/edit', 'CustomerController', 'edit', ['auth', 'role:super_admin,admin,sales_manager,crm_manager']],
    ['POST', '/customers/{id}', 'CustomerController', 'update', ['auth', 'role:super_admin,admin,sales_manager,crm_manager']],
    ['POST', '/customers/{id}/delete', 'CustomerController', 'destroy', ['auth', 'role:super_admin,admin']],
    ['GET',  '/customers/{id}/assign', 'CustomerController', 'assignForm', ['auth', 'role:super_admin,admin,sales_manager,crm_manager']],
    ['POST', '/customers/{id}/assign', 'CustomerController', 'assign', ['auth', 'role:super_admin,admin,sales_manager,crm_manager']],
    ['POST', '/customers/{id}/status', 'CustomerController', 'updateStatus', ['auth']],

    // Sales module
    ['GET',  '/sales', 'SalesController', 'index', ['auth', 'role:super_admin,admin,sales_manager,sales_executive']],
    ['GET',  '/sales/visits', 'SalesController', 'visits', ['auth', 'role:super_admin,admin,sales_manager,sales_executive']],
    ['GET',  '/sales/visits/create', 'SalesController', 'createVisit', ['auth', 'role:super_admin,admin,sales_manager,sales_executive']],
    ['POST', '/sales/visits', 'SalesController', 'storeVisit', ['auth', 'role:super_admin,admin,sales_manager,sales_executive']],
    ['POST', '/sales/visits/{id}/checkin', 'SalesController', 'checkin', ['auth', 'role:super_admin,admin,sales_manager,sales_executive']],
    ['POST', '/sales/visits/{id}/checkout', 'SalesController', 'checkout', ['auth', 'role:super_admin,admin,sales_manager,sales_executive']],
    ['GET',  '/sales/visits/{id}', 'SalesController', 'showVisit', ['auth']],

    // CRM module
    ['GET',  '/crm', 'CrmController', 'index', ['auth', 'role:super_admin,admin,crm_manager,crm_executive']],
    ['GET',  '/crm/followups', 'CrmController', 'followups', ['auth', 'role:super_admin,admin,crm_manager,crm_executive']],
    ['POST', '/crm/followups/{id}/complete', 'CrmController', 'completeFollowup', ['auth', 'role:super_admin,admin,crm_manager,crm_executive']],
    ['POST', '/crm/followups/{id}/reschedule', 'CrmController', 'rescheduleFollowup', ['auth', 'role:super_admin,admin,crm_manager,crm_executive']],
    ['GET',  '/crm/calls', 'CrmController', 'calls', ['auth', 'role:super_admin,admin,crm_manager,crm_executive']],
    ['POST', '/crm/calls', 'CrmController', 'logCall', ['auth', 'role:super_admin,admin,crm_manager,crm_executive']],

    // Orders
    ['GET',  '/orders', 'OrderController', 'index', ['auth']],
    ['GET',  '/orders/create', 'OrderController', 'create', ['auth']],
    ['POST', '/orders', 'OrderController', 'store', ['auth']],
    ['GET',  '/orders/{id}', 'OrderController', 'show', ['auth']],

    // Reports
    ['GET', '/reports', 'ReportController', 'index', ['auth']],
    ['GET', '/reports/data', 'ReportController', 'data', ['auth']],

    // Notifications (AJAX)
    ['GET',  '/notifications', 'NotificationController', 'index', ['auth']],
    ['POST', '/notifications/{id}/read', 'NotificationController', 'markRead', ['auth']],

    // Users (admin)
    ['GET',  '/users', 'UserController', 'index', ['auth', 'role:super_admin,admin']],
    ['GET',  '/users/create', 'UserController', 'create', ['auth', 'role:super_admin,admin']],
    ['POST', '/users', 'UserController', 'store', ['auth', 'role:super_admin,admin']],
    ['GET',  '/users/{id}/edit', 'UserController', 'edit', ['auth', 'role:super_admin,admin']],
    ['POST', '/users/{id}', 'UserController', 'update', ['auth', 'role:super_admin,admin']],
];
