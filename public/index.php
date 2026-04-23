<?php

define('APP_ROOT', dirname(__DIR__, 1));
define('URL_ROOT', 'http://localhost/CRUD%20website');

require_once APP_ROOT . '/app/config/config.php';
require_once APP_ROOT . '/app/Core/Router.php';
require_once APP_ROOT . '/app/Core/Controller.php';
require_once APP_ROOT . '/app/Core/Database.php';

session_start();

$router = new Router();

$router->add('GET', '', 'AuthController@login');
$router->add('GET', 'login', 'AuthController@login');
$router->add('POST', 'login', 'AuthController@postLogin');
$router->add('GET', 'register', 'AuthController@register');
$router->add('POST', 'register', 'AuthController@postRegister');
$router->add('GET', 'logout', 'AuthController@logout');

$router->add('GET', 'patient/dashboard', 'PatientController@dashboard');
$router->add('GET', 'patient/book', 'PatientController@book');
$router->add('POST', 'patient/book', 'PatientController@postBook');
$router->add('POST', 'patient/cancel', 'PatientController@cancelAppointment');

$router->add('GET', 'doctor/dashboard', 'DoctorController@dashboard');
$router->add('POST', 'doctor/update-appointment', 'DoctorController@updateAppointment');
$router->add('POST', 'doctor/delete-appointment', 'DoctorController@deleteAppointment');
$router->add('GET', 'doctor/patients', 'DoctorController@patients');
$router->add('POST', 'doctor/patients/delete', 'DoctorController@deletePatient');

$router->dispatch();
