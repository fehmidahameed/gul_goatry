<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
*/
$route['default_controller'] = 'welcome';
$route['404_override'] = 'errors/page_404';
$route['translate_uri_dashes'] = FALSE;

/*
| -------------------------------------------------------------------------
| FRONT CMS ROUTES
| -------------------------------------------------------------------------
*/
$route['welcome'] = 'welcome/index';
$route['welcome/about'] = 'welcome/about';
$route['welcome/products'] = 'welcome/products';
$route['welcome/product/(:num)'] = 'welcome/product/$1';
$route['welcome/animals'] = 'welcome/animals';
$route['welcome/contact'] = 'welcome/contact';
$route['welcome/search'] = 'welcome/search';
$route['welcome/logout'] = 'welcome/logout';

/*
| -------------------------------------------------------------------------
| AUTHENTICATION ROUTES
| -------------------------------------------------------------------------
*/
$route['login'] = 'auth/login';
$route['logout'] = 'auth/logout';
$route['register'] = 'auth/register';
$route['forgot-password'] = 'auth/forgot_password';
$route['reset-password/(:any)'] = 'auth/reset_password/$1';

/*
| -------------------------------------------------------------------------
| DASHBOARD ROUTES
| -------------------------------------------------------------------------
*/
$route['dashboard'] = 'dashboard/index';
$route['dashboard/stats'] = 'dashboard/get_stats';
$route['dashboard/chart-data'] = 'dashboard/get_chart_data';
$route['dashboard/recent-orders'] = 'dashboard/get_recent_orders';
$route['dashboard/low-stock'] = 'dashboard/get_low_stock';

/*
| -------------------------------------------------------------------------
| PRODUCT MANAGEMENT ROUTES
| -------------------------------------------------------------------------
*/
$route['products'] = 'products/index';
$route['products/add'] = 'products/add';
$route['products/edit/(:num)'] = 'products/edit/$1';
$route['products/delete/(:num)'] = 'products/delete/$1';
$route['products/view/(:num)'] = 'products/view/$1';
$route['products/category/(:num)'] = 'products/category/$1';
$route['products/stock'] = 'products/stock';
$route['products/update-stock'] = 'products/update_stock';
$route['products/search'] = 'products/search';
$route['products/export'] = 'products/export';
$route['products/low-stock'] = 'products/low_stock';
$route['products/out-of-stock'] = 'products/out_of_stock';
$route['products/bulk-upload'] = 'products/bulk_upload';
$route['products/print-barcode/(:num)'] = 'products/print_barcode/$1';

/*
| -------------------------------------------------------------------------
| CATEGORY MANAGEMENT ROUTES
| -------------------------------------------------------------------------
*/
$route['categories'] = 'categories/index';
$route['categories/add'] = 'categories/add';
$route['categories/edit/(:num)'] = 'categories/edit/$1';
$route['categories/delete/(:num)'] = 'categories/delete/$1';
$route['categories/view/(:num)'] = 'categories/view/$1';

/*
| -------------------------------------------------------------------------
| ANIMAL MANAGEMENT ROUTES
| -------------------------------------------------------------------------
*/
$route['animals'] = 'animals/index';
$route['animals/add'] = 'animals/add';
$route['animals/edit/(:num)'] = 'animals/edit/$1';
$route['animals/delete/(:num)'] = 'animals/delete/$1';
$route['animals/view/(:num)'] = 'animals/view/$1';
$route['animals/type/(:any)'] = 'animals/type/$1';
$route['animals/health'] = 'animals/health';
$route['animals/status/(:any)'] = 'animals/status/$1';
$route['animals/search'] = 'animals/search';
$route['animals/report'] = 'animals/report';
$route['animals/export'] = 'animals/export';
$route['animals/offspring/(:num)'] = 'animals/offspring/$1';
$route['animals/update-health'] = 'animals/update_health';
$route['animals/bulk-upload'] = 'animals/bulk_upload';
$route['animals/tag/(:any)'] = 'animals/get_by_tag/$1';

/*
| -------------------------------------------------------------------------
| ORDER MANAGEMENT ROUTES
| -------------------------------------------------------------------------
*/
$route['orders'] = 'orders/index';
$route['orders/add'] = 'orders/add';
$route['orders/edit/(:num)'] = 'orders/edit/$1';
$route['orders/delete/(:num)'] = 'orders/delete/$1';
$route['orders/view/(:num)'] = 'orders/view/$1';
$route['orders/invoice/(:num)'] = 'orders/invoice/$1';
$route['orders/status/(:num)/(:any)'] = 'orders/update_status/$1/$2';
$route['orders/payment/(:num)/(:any)'] = 'orders/update_payment/$1/$2';
$route['orders/report'] = 'orders/report';
$route['orders/export'] = 'orders/export';
$route['orders/pending'] = 'orders/pending';
$route['orders/today'] = 'orders/today';
$route['orders/print/(:num)'] = 'orders/print_invoice/$1';
$route['orders/email/(:num)'] = 'orders/email_invoice/$1';

/*
| -------------------------------------------------------------------------
| CUSTOMER MANAGEMENT ROUTES
| -------------------------------------------------------------------------
*/
$route['customers'] = 'customers/index';
$route['customers/add'] = 'customers/add';
$route['customers/edit/(:num)'] = 'customers/edit/$1';
$route['customers/delete/(:num)'] = 'customers/delete/$1';
$route['customers/view/(:num)'] = 'customers/view/$1';
$route['customers/search'] = 'customers/search';
$route['customers/top'] = 'customers/top';
$route['customers/export'] = 'customers/export';

/*
| -------------------------------------------------------------------------
| EXPENSE MANAGEMENT ROUTES
| -------------------------------------------------------------------------
*/
$route['expenses'] = 'expenses/index';
$route['expenses/add'] = 'expenses/add';
$route['expenses/edit/(:num)'] = 'expenses/edit/$1';
$route['expenses/delete/(:num)'] = 'expenses/delete/$1';
$route['expenses/report'] = 'expenses/report';
$route['expenses/category/(:any)'] = 'expenses/category/$1';
$route['expenses/export'] = 'expenses/export';
$route['expenses/monthly'] = 'expenses/monthly';

/*
| -------------------------------------------------------------------------
| HEALTH RECORDS ROUTES
| -------------------------------------------------------------------------
*/
$route['health'] = 'health/index';
$route['health/add'] = 'health/add';
$route['health/edit/(:num)'] = 'health/edit/$1';
$route['health/delete/(:num)'] = 'health/delete/$1';
$route['health/animal/(:num)'] = 'health/animal/$1';
$route['health/report'] = 'health/report';
$route['health/follow-up'] = 'health/follow_up';
$route['health/recovered/(:num)'] = 'health/mark_recovered/$1';

/*
| -------------------------------------------------------------------------
| BREEDING RECORDS ROUTES
| -------------------------------------------------------------------------
*/
$route['breeding'] = 'breeding/index';
$route['breeding/add'] = 'breeding/add';
$route['breeding/edit/(:num)'] = 'breeding/edit/$1';
$route['breeding/delete/(:num)'] = 'breeding/delete/$1';
$route['breeding/report'] = 'breeding/report';
$route['breeding/pregnant'] = 'breeding/pregnant';
$route['breeding/due'] = 'breeding/due';
$route['breeding/female/(:num)'] = 'breeding/female/$1';
$route['breeding/male/(:num)'] = 'breeding/male/$1';
$route['breeding/delivery/(:num)'] = 'breeding/record_delivery/$1';

/*
| -------------------------------------------------------------------------
| STAFF / USER MANAGEMENT ROUTES
| -------------------------------------------------------------------------
*/
$route['users'] = 'users/index';
$route['users/add'] = 'users/add';
$route['users/edit/(:num)'] = 'users/edit/$1';
$route['users/delete/(:num)'] = 'users/delete/$1';
$route['users/view/(:num)'] = 'users/view/$1';
$route['users/profile'] = 'users/profile';
$route['users/update-profile'] = 'users/update_profile';
$route['users/change-password'] = 'users/change_password';
$route['users/role/(:any)'] = 'users/role/$1';
$route['users/search'] = 'users/search';
$route['users/permissions'] = 'users/permissions';

/*
| -------------------------------------------------------------------------
| SUPPLIER MANAGEMENT ROUTES
| -------------------------------------------------------------------------
*/
$route['suppliers'] = 'suppliers/index';
$route['suppliers/add'] = 'suppliers/add';
$route['suppliers/edit/(:num)'] = 'suppliers/edit/$1';
$route['suppliers/delete/(:num)'] = 'suppliers/delete/$1';
$route['suppliers/view/(:num)'] = 'suppliers/view/$1';
$route['suppliers/type/(:any)'] = 'suppliers/type/$1';
$route['suppliers/search'] = 'suppliers/search';
$route['suppliers/top'] = 'suppliers/top';

/*
| -------------------------------------------------------------------------
| TASK MANAGEMENT ROUTES
| -------------------------------------------------------------------------
*/
$route['tasks'] = 'tasks/index';
$route['tasks/add'] = 'tasks/add';
$route['tasks/edit/(:num)'] = 'tasks/edit/$1';
$route['tasks/delete/(:num)'] = 'tasks/delete/$1';
$route['tasks/view/(:num)'] = 'tasks/view/$1';
$route['tasks/status/(:num)/(:any)'] = 'tasks/update_status/$1/$2';
$route['tasks/my-tasks'] = 'tasks/my_tasks';
$route['tasks/priority/(:any)'] = 'tasks/priority/$1';
$route['tasks/overdue'] = 'tasks/overdue';
$route['tasks/urgent'] = 'tasks/urgent';
$route['tasks/assign'] = 'tasks/assign';

/*
| -------------------------------------------------------------------------
| FEEDING MANAGEMENT ROUTES
| -------------------------------------------------------------------------
*/
$route['feeding'] = 'feeding/index';
$route['feeding/add'] = 'feeding/add';
$route['feeding/edit/(:num)'] = 'feeding/edit/$1';
$route['feeding/delete/(:num)'] = 'feeding/delete/$1';
$route['feeding/type/(:any)'] = 'feeding/type/$1';
$route['feeding/age/(:any)'] = 'feeding/age/$1';
$route['feeding/today'] = 'feeding/today';

/*
| -------------------------------------------------------------------------
| REPORTS ROUTES
| -------------------------------------------------------------------------
*/
$route['reports'] = 'reports/index';
$route['reports/daily'] = 'reports/daily';
$route['reports/weekly'] = 'reports/weekly';
$route['reports/monthly'] = 'reports/monthly';
$route['reports/yearly'] = 'reports/yearly';
$route['reports/financial'] = 'reports/financial';
$route['reports/production'] = 'reports/production';
$route['reports/sales'] = 'reports/sales';
$route['reports/animals'] = 'reports/animals';
$route['reports/expenses'] = 'reports/expenses';
$route['reports/health'] = 'reports/health';
$route['reports/breeding'] = 'reports/breeding';
$route['reports/download/(:any)'] = 'reports/download/$1';
$route['reports/export/(:any)'] = 'reports/export/$1';
$route['reports/custom'] = 'reports/custom';
$route['reports/generate'] = 'reports/generate';

/*
| -------------------------------------------------------------------------
| API ROUTES (AJAX / REST)
| -------------------------------------------------------------------------
*/
$route['api/products'] = 'api/products';
$route['api/products/(:num)'] = 'api/products/$1';
$route['api/animals'] = 'api/animals';
$route['api/animals/(:num)'] = 'api/animals/$1';
$route['api/orders'] = 'api/orders';
$route['api/orders/(:num)'] = 'api/orders/$1';
$route['api/customers'] = 'api/customers';
$route['api/expenses'] = 'api/expenses';
$route['api/dashboard'] = 'api/dashboard';
$route['api/search/(:any)'] = 'api/search/$1';
$route['api/search'] = 'api/search';
$route['api/notifications'] = 'api/notifications';
$route['api/notifications/read/(:num)'] = 'api/notification_read/$1';
$route['api/stats'] = 'api/stats';
$route['api/chart'] = 'api/chart';

/*
| -------------------------------------------------------------------------
| PROFILE ROUTES
| -------------------------------------------------------------------------
*/
$route['profile'] = 'profile/index';
$route['profile/edit'] = 'profile/edit';
$route['profile/update'] = 'profile/update';
$route['profile/change-password'] = 'profile/change_password';
$route['profile/avatar'] = 'profile/update_avatar';

/*
| -------------------------------------------------------------------------
| NOTIFICATION ROUTES
| -------------------------------------------------------------------------
*/
$route['notifications'] = 'notifications/index';
$route['notifications/read/(:num)'] = 'notifications/mark_read/$1';
$route['notifications/read-all'] = 'notifications/read_all';
$route['notifications/clear'] = 'notifications/clear';
$route['notifications/count'] = 'notifications/count_unread';

/*
| -------------------------------------------------------------------------
| SETTINGS ROUTES
| -------------------------------------------------------------------------
*/
$route['settings'] = 'settings/general';
$route['settings/general'] = 'settings/general';
$route['settings/farm'] = 'settings/farm';
$route['settings/invoice'] = 'settings/invoice';
$route['settings/system'] = 'settings/system';
$route['settings/email'] = 'settings/email';
$route['settings/backup'] = 'settings/backup';
$route['settings/download_backup'] = 'settings/download_backup';

/*
| -------------------------------------------------------------------------
| ERROR ROUTES
| -------------------------------------------------------------------------
*/
$route['error'] = 'errors/index';
$route['error/404'] = 'errors/page_404';
$route['error/403'] = 'errors/page_403';
$route['error/500'] = 'errors/page_500';

/*
| -------------------------------------------------------------------------
| EXPORT ROUTES
| -------------------------------------------------------------------------
*/
$route['export/products'] = 'export/products';
$route['export/animals'] = 'export/animals';
$route['export/orders'] = 'export/orders';
$route['export/customers'] = 'export/customers';
$route['export/expenses'] = 'export/expenses';
$route['export/health'] = 'export/health';
$route['export/breeding'] = 'export/breeding';

/*
| -------------------------------------------------------------------------
| PRINT ROUTES
| -------------------------------------------------------------------------
*/
$route['print/invoice/(:num)'] = 'print/invoice/$1';
$route['print/report/(:any)'] = 'print/report/$1';
$route['print/animals'] = 'print/animals';
$route['print/products'] = 'print/products';
$route['print/orders'] = 'print/orders';

/*
| -------------------------------------------------------------------------
| BULK OPERATIONS ROUTES
| -------------------------------------------------------------------------
*/
$route['bulk/products/delete'] = 'bulk/products_delete';
$route['bulk/products/update-status'] = 'bulk/products_update_status';
$route['bulk/animals/delete'] = 'bulk/animals_delete';
$route['bulk/animals/update-status'] = 'bulk/animals_update_status';
$route['bulk/orders/update-status'] = 'bulk/orders_update_status';

/*
| -------------------------------------------------------------------------
| HELP / DOCUMENTATION ROUTES
| -------------------------------------------------------------------------
*/
$route['help'] = 'help/index';
$route['help/faq'] = 'help/faq';
$route['help/guide'] = 'help/guide';
$route['help/contact'] = 'help/contact';

/*
| -------------------------------------------------------------------------
| REDIRECT ROUTES (For better URLs)
| -------------------------------------------------------------------------
*/
$route['admin'] = 'dashboard';
$route['home'] = 'welcome';
$route['main'] = 'dashboard';

// Product redirects
$route['product/(:num)'] = 'welcome/product/$1';
$route['product-list'] = 'welcome/products';

// Animal redirects
$route['animal/(:num)'] = 'animals/view/$1';
$route['animal-list'] = 'animals';

// Order redirects
$route['order/(:num)'] = 'orders/view/$1';
$route['order-list'] = 'orders';

/*
| -------------------------------------------------------------------------
| CATCH-ALL ROUTE (For 404)
| -------------------------------------------------------------------------
*/
// Any unmatched routes will go to the 404 error page