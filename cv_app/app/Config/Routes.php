<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Cv::index');

$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], function ($routes) {
    $routes->get('/', 'AdminController::index');

    // Personal Details
    $routes->get('personal-details', 'PersonalDetailsController::edit');
    $routes->post('personal-details/update', 'PersonalDetailsController::update');

    // Work Experience
    $routes->get('work-experience', 'WorkExperienceController::index');
    $routes->get('work-experience/new', 'WorkExperienceController::new');
    $routes->post('work-experience/create', 'WorkExperienceController::create');
    $routes->get('work-experience/edit/(:num)', 'WorkExperienceController::edit/$1');
    $routes->post('work-experience/update/(:num)', 'WorkExperienceController::update/$1');
    $routes->post('work-experience/delete/(:num)', 'WorkExperienceController::delete/$1');

    // Key Skills
    $routes->get('key-skills', 'KeySkillsController::index');
    $routes->get('key-skills/new', 'KeySkillsController::new');
    $routes->post('key-skills/create', 'KeySkillsController::create');
    $routes->get('key-skills/edit/(:num)', 'KeySkillsController::edit/$1');
    $routes->post('key-skills/update/(:num)', 'KeySkillsController::update/$1');
    $routes->post('key-skills/delete/(:num)', 'KeySkillsController::delete/$1');

    // Education
    $routes->get('education', 'EducationController::index');
    $routes->get('education/new', 'EducationController::new');
    $routes->post('education/create', 'EducationController::create');
    $routes->get('education/edit/(:num)', 'EducationController::edit/$1');
    $routes->post('education/update/(:num)', 'EducationController::update/$1');
    $routes->post('education/delete/(:num)', 'EducationController::delete/$1');
});
