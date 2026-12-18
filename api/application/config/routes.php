<?php

defined('BASEPATH') OR exit('No direct script access allowed');

/*
  | -------------------------------------------------------------------------
  | URI ROUTING
  | -------------------------------------------------------------------------
  | This file lets you re-map URI requests to specific controller functions.
  |
  | Typically there is a one-to-one relationship between a URL string
  | and its corresponding controller class/method. The segments in a
  | URL normally follow this pattern:
  |
  |	example.com/class/method/id/
  |
  | In some instances, however, you may want to remap this relationship
  | so that a different class/function is called than the one
  | corresponding to the URL.
  |
  | Please see the user guide for complete details:
  |
  |	https://codeigniter.com/user_guide/general/routing.html
  |
  | -------------------------------------------------------------------------
  | RESERVED ROUTES
  | -------------------------------------------------------------------------
  |
  | There are three reserved routes:
  |
  |	$route['default_controller'] = 'welcome';
  |
  | This route indicates which controller class should be loaded if the
  | URI contains no data. In the above example, the "welcome" class
  | would be loaded.
  |
  |	$route['404_override'] = 'errors/page_missing';
  |
  | This route will tell the Router which controller/method to use if those
  | provided in the URL cannot be matched to a valid route.
  |
  |	$route['translate_uri_dashes'] = FALSE;
  |
  | This is not exactly a route, but allows you to automatically route
  | controller and method names that contain dashes. '-' isn't a valid
  | class or method name character, so it requires translation.
  | When you set this option to TRUE, it will replace ALL dashes in the
  | controller and method URI segments.
  |
  | Examples:	my-controller/index	-> my_controller/index
  |		my-controller/my-method	-> my_controller/my_method
 */
$route['default_controller'] = 'welcome';
$route['404_override'] = 'handler/show_404';
$route['translate_uri_dashes'] = FALSE;
$route['v1/register-student'] = 'students/register';
$route['v1/register_student'] = 'students/register';
$route['api/v1/register-student'] = 'students/register';
$route['api/v1/register_student'] = 'students/register';
$route['api/students/register'] = 'students/register';
$route['students/register'] = 'students/register';
$route['v1/update-student'] = 'students/update';
$route['v1/update_student'] = 'students/update';
$route['api/v1/update-student'] = 'students/update';
$route['api/v1/update_student'] = 'students/update';
$route['v1/edusoft/update-student'] = 'students/update';
$route['api/v1/edusoft/update-student'] = 'students/update';
$route['miki/update-student'] = 'students/update';
$route['api/miki/update-student'] = 'students/update';
$route['api/students/update'] = 'students/update';
$route['students/update'] = 'students/update';
$route['api/health/ping'] = 'api/health/ping';
$route['api/health/status'] = 'api/health/status';
$route['api/users'] = 'api/users/list_users';
$route['api/users/(:num)'] = 'api/users/show_user/$1';
$route['api/users/create'] = 'api/users/create_user';
$route['swagger'] = 'swagger';
$route['swagger/json'] = 'swagger/json';
$route['docs'] = 'swagger';
$route['docs/json'] = 'swagger/json';
$route['dashboard'] = 'dashboard/index';
$route['api/dashboard'] = 'dashboard/index';

// Auth routes — use existing top-level Auth controller
$route['auth/login'] = 'auth/login';
$route['auth/keys'] = 'auth/keys';
$route['apiauth/login'] = 'auth/login';
$route['apiauth/keys'] = 'auth/keys';
$route['api/auth/login'] = 'auth/login';
$route['api/auth/keys'] = 'auth/keys';
$route['api/apiauth/login'] = 'auth/login';
$route['api/apiauth/keys'] = 'auth/keys';

// Drivers routes
$route['drivers'] = 'drivers/index';
$route['drivers/details'] = 'drivers/details';
$route['drivers/add'] = 'drivers/add';
$route['drivers/edit'] = 'drivers/edit';
$route['drivers/delete'] = 'drivers/delete';

// Attenders routes
$route['attenders'] = 'attenders/index';
$route['attenders/details'] = 'attenders/details';
$route['attenders/add'] = 'attenders/add';
$route['attenders/edit'] = 'attenders/edit';
$route['attenders/delete'] = 'attenders/delete';

// Studentdetails routes
$route['studentdetails'] = 'studentdetails/index';
$route['studentdetails/details'] = 'studentdetails/details';
$route['studentdetails/latest_boarding_point'] = 'studentdetails/latest_boarding_point';
$route['studentdetails/search'] = 'studentdetails/search';
$route['studentdetails/register'] = 'studentdetails/register';
$route['studentdetails/status'] = 'studentdetails/status';

$route['api/studentdetails'] = 'studentdetails/index';
$route['api/studentdetails/details'] = 'studentdetails/details';
$route['api/studentdetails/latest_boarding_point'] = 'studentdetails/latest_boarding_point';
$route['api/studentdetails/search'] = 'studentdetails/search';
$route['api/studentdetails/register'] = 'studentdetails/register';
$route['api/studentdetails/status'] = 'studentdetails/status';
$route['api/students/register'] = 'api/students/register';

// Boardingpoint routes
$route['boardingpoint'] = 'boardingpoint/index';
$route['boardingpoint/details'] = 'boardingpoint/details';
$route['boardingpoint/add'] = 'boardingpoint/add';
$route['boardingpoint/update_status'] = 'boardingpoint/update_status';
$route['boardingpoint/delete'] = 'boardingpoint/delete';

$route['api/boardingpoint'] = 'boardingpoint/index';
$route['api/boardingpoint/details'] = 'boardingpoint/details';
$route['api/boardingpoint/add'] = 'boardingpoint/add';
$route['api/boardingpoint/update_status'] = 'boardingpoint/update_status';
$route['api/boardingpoint/delete'] = 'boardingpoint/delete';

// Pickup Points API (from /admin/pickuppoint)
$route['pickuppoint'] = 'pickuppoint/index';
$route['api/pickuppoint'] = 'pickuppoint/index';
$route['pickuppoints'] = 'pickuppoint/index';
$route['api/pickuppoints'] = 'pickuppoint/index';
$route['api/pickuppoint/by_route/(:num)'] = 'pickuppoint/by_route/$1';

// Routes API (Get routes corresponding to bus ID)
$route['routes'] = 'routes/index';
$route['routes/timeline'] = 'routes/timeline';
$route['routes/student_timeline'] = 'routes/student_timeline';
$route['routes/students'] = 'routes/students';
$route['routes/students/(:num)'] = 'routes/students/$1';
$route['routes/history'] = 'routes/history';
$route['routes/by_bus/(:num)'] = 'routes/by_bus/$1';
$route['routes/details'] = 'routes/details';

$route['api/routes'] = 'routes/index';
$route['api/routes/timeline'] = 'routes/timeline';
$route['api/routes/student_timeline'] = 'routes/student_timeline';
$route['api/routes/students'] = 'routes/students';
$route['api/routes/students/(:num)'] = 'routes/students/$1';
$route['api/routes/history'] = 'routes/history';
$route['api/routes/by_bus/(:num)'] = 'routes/by_bus/$1';
$route['api/routes/details'] = 'routes/details';

$route['route'] = 'routes/index';
$route['route/timeline'] = 'routes/timeline';
$route['route/student_timeline'] = 'routes/student_timeline';
$route['route/students'] = 'routes/students';
$route['route/students/(:num)'] = 'routes/students/$1';
$route['route/history'] = 'routes/history';
$route['route/by_bus/(:num)'] = 'routes/by_bus/$1';
$route['route/details'] = 'routes/details';

$route['api/route'] = 'routes/index';
$route['api/route/timeline'] = 'routes/timeline';
$route['api/route/student_timeline'] = 'routes/student_timeline';
$route['api/route/students'] = 'routes/students';
$route['api/route/students/(:num)'] = 'routes/students/$1';
$route['api/route/history'] = 'routes/history';
$route['api/route/by_bus/(:num)'] = 'routes/by_bus/$1';
$route['api/route/details'] = 'routes/details';

// Trip routes
$route['trip/start'] = 'trip/start';
$route['api/trip/start'] = 'trip/start';
$route['trip/end'] = 'trip/end';
$route['api/trip/end'] = 'trip/end';
$route['trip/status'] = 'trip/status';
$route['api/trip/status'] = 'trip/status';
$route['trip/active'] = 'trip/active';
$route['api/trip/active'] = 'trip/active';
$route['trip/timeline'] = 'trip/active';
$route['api/trip/timeline'] = 'trip/active';
$route['trip/current'] = 'trip/active';
$route['api/trip/current'] = 'trip/active';

// Bus Location routes
$route['bus/location'] = 'bus/location';
$route['api/bus/location'] = 'bus/location';

// Homework routes
$route['homework'] = 'homework/index';
$route['homework/list'] = 'homework/index';
$route['homework/details'] = 'homework/details';
$route['homework/details/(:num)'] = 'homework/details/$1';
$route['homework/daily'] = 'homework/daily';

$route['api/homework'] = 'homework/index';
$route['api/homework/list'] = 'homework/index';
$route['api/homework/details'] = 'homework/details';
$route['api/homework/details/(:num)'] = 'homework/details/$1';
$route['api/homework/daily'] = 'homework/daily';

// Fees routes
$route['fees'] = 'fees/index';
$route['fees/list'] = 'fees/index';
$route['fees/details'] = 'fees/details';
$route['api/fees'] = 'fees/index';
$route['api/fees/list'] = 'fees/index';
$route['api/fees/details'] = 'fees/details';

// Daily Assignment routes
$route['daily_assignment'] = 'dailyassignment/index';
$route['daily_assignment/list'] = 'dailyassignment/index';
$route['daily_assignment/details'] = 'dailyassignment/details';
$route['daily_assignment/details/(:num)'] = 'dailyassignment/details/$1';
$route['api/daily_assignment'] = 'dailyassignment/index';
$route['api/daily_assignment/list'] = 'dailyassignment/index';
$route['api/daily_assignment/details'] = 'dailyassignment/details';
$route['api/daily_assignment/details/(:num)'] = 'dailyassignment/details/$1';

// Bavo Parent Tracking routes
$route['bavo'] = 'bavo/index';
$route['bavo/tracking'] = 'bavo/index';
$route['api/bavo'] = 'bavo/index';
$route['api/bavo/tracking'] = 'bavo/index';

// Student Attendance routes
$route['attendance'] = 'attendance/index';
$route['attendance/details'] = 'attendance/details';
$route['api/attendance'] = 'attendance/index';
$route['api/attendance/details'] = 'attendance/details';

// Download Center routes
$route['download_center'] = 'downloadcenter/index';
$route['download_center/details'] = 'downloadcenter/details';
$route['download_center/details/(:num)'] = 'downloadcenter/details/$1';
$route['api/download_center'] = 'downloadcenter/index';
$route['api/download_center/details'] = 'downloadcenter/details';
$route['api/download_center/details/(:num)'] = 'downloadcenter/details/$1';

// Live Class routes
$route['live_class'] = 'liveclass/index';
$route['live_class/details'] = 'liveclass/details';
$route['api/live_class'] = 'liveclass/index';
$route['api/live_class/details'] = 'liveclass/details';

// Lesson Plan routes
$route['lesson-plan'] = 'lessonplan/index';
$route['lesson_plan'] = 'lessonplan/index';
$route['api/lesson-plan'] = 'lessonplan/index';
$route['api/lesson_plan'] = 'lessonplan/index';

// Class Timetable routes
$route['class-timetable'] = 'classtimetable/index';
$route['class_timetable'] = 'classtimetable/index';
$route['api/class-timetable'] = 'classtimetable/index';
$route['api/class_timetable'] = 'classtimetable/index';

// Examination routes
$route['examination'] = 'examination/index';
$route['api/examination'] = 'examination/index';

// Noticeboard routes
$route['noticeboard'] = 'noticeboard/index';
$route['api/noticeboard'] = 'noticeboard/index';

// Visitor Book routes
$route['visitor-book'] = 'visitorbook/index';
$route['visitor_book'] = 'visitorbook/index';
$route['api/visitor-book'] = 'visitorbook/index';
$route['api/visitor_book'] = 'visitorbook/index';

// Library routes
$route['library'] = 'library/index';
$route['library/issued'] = 'library/issued';
$route['api/library'] = 'library/index';
$route['api/library/issued'] = 'library/issued';





