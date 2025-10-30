<?php

namespace Controllers;

use MVC\Router;
use Model\Registration;
use Classes\Pagination;
use Model\Package;
use Model\User;

class RegisteredController {

    public static function index(Router $router) {
        if(!is_admin()) {
            header('Location: /login');
        }

        $current_page = $_GET['page'];
        $current_page = filter_var($current_page, FILTER_VALIDATE_INT);

        if(!$current_page || $current_page < 1) {
            header('Location: /admin/registered?page=1');
        }

        $records_per_page = 10;
        $total = Registration::total();
        $pagination = new Pagination($current_page, $records_per_page, $total);

        if($pagination->total_pages() < $current_page) {
            header('Location: /admin/registered?page=1');
        } 

        $registrations = Registration::paginate($records_per_page, $pagination->offset());
        foreach($registrations as $registration) {
            $registration->user = User::find($registration->user_id);
            $registration->package = Package::find($registration->package_id);
        }

        $router->render('admin/registered/index', [
            'title' => 'Registered Users',
            'registrations' => $registrations,
            'pagination' => $pagination->pagination()
        ]);
    }
}
