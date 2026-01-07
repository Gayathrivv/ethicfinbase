<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (file_exists(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
/* $routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
 */
$routes->setAutoRoute(false);
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
//$routes->get('/', 'Home::index');

$routes->get('createproject', 'Project::createproject');
$routes->get('projects', 'Project::projects');
$routes->post('deleteproject', 'Project::deleteproject');
$routes->post('saveproject', 'Project::saveproject');
$routes->get('editproject', 'Project::editproject');
$routes->post('saveeditedproject', 'Project::saveeditedproject');


$routes->get('createworkers', 'Project::createworkers');
$routes->post('savecreateworkers', 'Project::savecreateworkers');
$routes->get('editcreateworkers', 'Project::editcreateworkers');
$routes->post('editsavecreateworkers', 'Project::saveeditcreateworkers');
$routes->get('manpowersupply', 'Project::manpowersupply');
$routes->post('deleteprojectworkers', 'Project::deleteprojectworkers');

$routes->get('fetchdata','Learnapi::fetchdata');
$routes->post('savedata','Learnapi::savedata');
$routes->get('editdata','Learnapi::editdata');
$routes->post('saveeditedData','Learnapi::saveeditedData');


$routes->get('fetchmop','Learnapi::fetchmop');
$routes->get('datas','Learnapi::datas');
$routes->get('fetchtransactions','Learnapi::fetchtransactions');
$routes->post('savemop','Learnapi::savemop');
$routes->post('savetransactions','Learnapi::savetransactions');


/////// project vehicles crud operations ////////////
$routes->get('editprojectvehicles', 'Project::editprojectvehicles');
$routes->post('saveeditedprojectvehicles', 'Project::saveeditedprojectvehicles');
$routes->post('deleteprojectvehicles', 'Project::deleteprojectvehicles');
$routes->post('deletevehicle', 'Project::deletevehicle');
$routes->post('releasevehicle', 'Project::releasevehicle');
$routes->post('reassignvehicle', 'Project::reassignvehicle');


/////// Ledgers crud operations ////////////
$routes->get('createledger', 'Finance::createledger');
$routes->post('saveledger', 'Finance::saveledger');
$routes->post('deleteledger', 'Finance::deleteledger');
$routes->get('branchprofile', 'Finance::branchprofile');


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
if (file_exists(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
