<?php

namespace Controllers;

use Model\Event;
use Model\Registration;
use Model\User;
use MVC\Router;

class DashboardController {

    public static function index(Router $router) {

        // Get the latest registrations
        $registrations = Registration::get(5);
        foreach($registrations as $registration) {
            $registration->user = User::find($registration->user_id);
        }

        // Calculate income
        $virtual = Registration::total('package_id', 2);
        $in_person = Registration::total('package_id', 1);

        $revenue = ($virtual * 46.41) + ($in_person * 189.54);

        // Get events with least and most availability
        $least_available = Event::orderLimit('available', 'ASC', 5);
        $most_available = Event::orderLimit('available', 'DESC', 5);

        $router->render('admin/dashboard/index', [
            'title' => 'Administration Panel',
            'registrations' => $registrations,
            'revenue' => $revenue,
            'least_available' => $least_available,
            'most_available' => $most_available
        ]);
    }
}
