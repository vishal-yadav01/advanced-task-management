<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('signup', 'User\Auth::signup');
$routes->post('signup','User\Auth::signup');
$routes->get('login', 'User\Auth::login');
$routes->post('login','User\Auth::login');
$routes->get('dashboard','Dashboard\Index::showData');
$routes->get('dashboard/tasks/(:num)','Dashboard\Index::commanList/$1');
// $routes->get('dashboard/list/(:num)','Dashboard\Index::commanList/$1');
$routes->get('dashboard/tasks/view/(:num)','Dashboard\Index::view/$1');
$routes->get('dashboard/tasks/edit/(:num)','Dashboard\Index::editTask/$1');
$routes->post('dashboard/tasks/edit/(:num)','Dashboard\Index::editTask/$1');
$routes->get('dashboard/tasks/delete/(:num)','Dashboard\Index::deleteTask/$1');
$routes->post('dashboard/tasks/subdone','Dashboard\Index::markDone');

$routes->get('dashboard/analytical','Dashboard\Index::analytical');

$routes->get('dashboard/activity-logs','Dashboard\Index::activityLogs');



$routes->match(['GET', 'POST'], 'dashboard/update-profile', 'User\Auth::updateProfile');

$routes->get("dashboard/logout",'User\Auth::logout');

$routes->match(['GET','POST'],'forgetpassword','User\Auth::forgetPassword');

$routes->post('verifyOtp','User\Auth::verifyOtp');

$routes->match(['GET','POST'],'new-password','User\Auth::newPassword');

$routes->get('dashboard/createtask','Dashboard\Index::createtask');
$routes->post('dashboard/createtask','Dashboard\Index::createtask');
$routes->get('dashboard/createsubtask','Dashboard\Index::createsubtask');
$routes->post('dashboard/createsubtask','Dashboard\Index::createsubtask');

$routes->get('dashboard/analytics', 'Dashboard\Index::analyticsApi');

$routes->post('overduetaskapi','Dashboard\Index::overDueApi');