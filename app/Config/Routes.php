<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (is_file(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
// The Auto Routing (Legacy) is very dangerous. It is easy to create vulnerable apps
// where controller filters or CSRF protection are bypassed.
// If you don't want to define all routes, please use the Auto Routing (Improved).
// Set `$autoRoutesImproved` to true in `app/Config/Feature.php` and set the following to true.
// $routes->setAutoRoute(false);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
$routes->get('/', 'Auth::index');
$routes->get('auth/get_session', 'Auth::get_session');
$routes->post('register', 'Register::index');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::login');

$routes->get('home', 'Home::index', ['filter' => 'auth:administrator,user']);
$routes->get('home/get_data_chart', 'Home::get_data_chart', ['filter' => 'auth:administrator,user']);
$routes->get('home/get_data_chart_iuran', 'Home::get_data_chart_iuran', ['filter' => 'auth:administrator,user']);
$routes->get('home/get_data_chart_insentif', 'Home::get_data_chart_insentif', ['filter' => 'auth:administrator,user']);
// kantor_perisai
$routes->get('kantor_perisai', 'Kantor_perisai::index', ['filter' => 'auth:administrator']);
$routes->post('kantor_perisai/datatable', 'Kantor_perisai::datatable', ['filter' => 'auth:administrator']);
$routes->get('kantor_perisai/edit', 'Kantor_perisai::edit', ['filter' => 'auth:administrator']);
$routes->post('kantor_perisai/save', 'Kantor_perisai::save', ['filter' => 'auth:administrator']);
$routes->post('kantor_perisai/delete', 'Kantor_perisai::delete', ['filter' => 'auth:administrator']);
// perisai
$routes->get('perisai', 'Perisai::index', ['filter' => 'auth:administrator']);
$routes->post('perisai/datatable', 'Perisai::datatable', ['filter' => 'auth:administrator']);
$routes->get('perisai/edit', 'Perisai::edit', ['filter' => 'auth:administrator']);
$routes->post('perisai/save', 'Perisai::save', ['filter' => 'auth:administrator']);
$routes->post('perisai/delete', 'Perisai::delete', ['filter' => 'auth:administrator']);
$routes->get('perisai/get_by_kantor', 'Perisai::get_by_kantor', ['filter' => 'auth:administrator']);
$routes->get('perisai/get_perisai', 'Perisai::get_perisai', ['filter' => 'auth:administrator']);
// periode
$routes->get('periode', 'Periode::index', ['filter' => 'auth:administrator']);
$routes->post('periode/datatable', 'Periode::datatable', ['filter' => 'auth:administrator']);
$routes->get('periode/edit', 'Periode::edit', ['filter' => 'auth:administrator']);
$routes->post('periode/save', 'Periode::save', ['filter' => 'auth:administrator']);
$routes->post('periode/delete', 'Periode::delete', ['filter' => 'auth:administrator']);
$routes->get('periode/get_periode', 'Periode::get_periode', ['filter' => 'auth:administrator']);
// iuran
$routes->get('iuran', 'Iuran::index', ['filter' => 'auth:administrator']);
$routes->post('iuran/datatable', 'Iuran::datatable', ['filter' => 'auth:administrator']);
$routes->get('iuran/edit', 'Iuran::edit', ['filter' => 'auth:administrator']);
$routes->post('iuran/save', 'Iuran::save', ['filter' => 'auth:administrator']);
$routes->post('iuran/delete', 'Iuran::delete', ['filter' => 'auth:administrator']);
$routes->get('iuran/get_periode', 'Iuran::get_periode', ['filter' => 'auth:administrator']);
// akuisisi
$routes->get('akuisisi', 'Akuisisi::index', ['filter' => 'auth:administrator']);
$routes->post('akuisisi/datatable', 'Akuisisi::datatable', ['filter' => 'auth:administrator']);
$routes->get('akuisisi/edit', 'Akuisisi::edit', ['filter' => 'auth:administrator']);
$routes->post('akuisisi/save', 'Akuisisi::save', ['filter' => 'auth:administrator']);
$routes->post('akuisisi/delete', 'Akuisisi::delete', ['filter' => 'auth:administrator']);
$routes->get('akuisisi/get_periode', 'Akuisisi::get_periode', ['filter' => 'auth:administrator']);
// insentif
$routes->get('insentif', 'Insentif::index', ['filter' => 'auth:administrator']);
$routes->post('insentif/datatable', 'Insentif::datatable', ['filter' => 'auth:administrator']);
$routes->get('insentif/edit', 'Insentif::edit', ['filter' => 'auth:administrator']);
$routes->post('insentif/save', 'Insentif::save', ['filter' => 'auth:administrator']);
$routes->post('insentif/delete', 'Insentif::delete', ['filter' => 'auth:administrator']);
$routes->get('insentif/get_periode', 'Insentif::get_periode', ['filter' => 'auth:administrator']);
// users
$routes->get('users', 'Users::index', ['filter' => 'auth:administrator']);
$routes->post('users/datatable', 'Users::datatable', ['filter' => 'auth:administrator']);
$routes->get('users/edit', 'Users::edit', ['filter' => 'auth:administrator']);
$routes->post('users/save', 'Users::save', ['filter' => 'auth:administrator']);
$routes->post('users/delete', 'Users::delete', ['filter' => 'auth:administrator']);
// profil
$routes->get('profil', 'Profil::index', ['filter' => 'auth:administrator']);
$routes->get('profil/edit', 'Profil::edit', ['filter' => 'auth:administrator']);
$routes->post('profil/save', 'Profil::save', ['filter' => 'auth:administrator']);

$routes->get('logout', 'Auth::logout');

/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
