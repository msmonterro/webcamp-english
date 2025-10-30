<?php

namespace Controllers;

use Classes\Pagination;
use MVC\Router;
use Model\Speaker;
use Model\Category;
use Model\Day;
use Model\Event;
use Model\Time;

class EventsController {

    public static function index(Router $router) {

        $current_page = $_GET['page'];
        $current_page = filter_var($current_page, FILTER_VALIDATE_INT);

        if(!$current_page || $current_page < 1) {
            header('Location: /admin/events?page=1');
        }

        $per_page = 10;
        $total = Event::total();
        $pagination = new Pagination($current_page, $per_page, $total);

        $events = Event::paginate($per_page, $pagination->offset());

        foreach($events as $event) {
            $event->category = Category::find($event->category_id);
            $event->day = Day::find($event->day_id);
            $event->time = Time::find($event->time_id);
            $event->speaker = Speaker::find($event->speaker_id);
        }

        $router->render('admin/events/index', [
            'title' => 'Conferences and Workshops',
            'events' => $events,
            'pagination' => $pagination->pagination()
        ]);
    }

    public static function create(Router $router) {
        if(!is_admin()) {
            header('Location: /login');
            return;
        }

        $alerts = [];

        $categories = Category::all('ASC');
        $days = Day::all('ASC');
        $times = Time::all('ASC'); 

        $event = new Event;

        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            if(!is_admin()) {
                header('Location: /login');
                return;
            }
            
            $event->sync($_POST);

            $alerts = $event->validate();

            if(empty($alerts)) {
                $result = $event->save();
                if($result) {
                    header('Location: /admin/events');
                    return;
                }
            }
        }

        $router->render('admin/events/create', [
            'title' => 'Register Events',
            'alerts' => $alerts,
            'categories' => $categories,
            'days' => $days,
            'times' => $times, 
            'event' => $event
        ]);
    }

    public static function edit(Router $router) {

        if(!is_admin()) {
            header('Location: /login');
            return;
        }

        $alerts = [];

        $id = $_GET['id'];
        $id = filter_var($id, FILTER_VALIDATE_INT);

        if(!$id) {
            header('Location: /admin/events');
            return;
        }

        $categories = Category::all('ASC');
        $days = Day::all('ASC');
        $times = Time::all('ASC'); 

        $event = Event::find($id);
        if(!$event) {
            header('Location: /admin/events');
            return;
        }

        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            if(!is_admin()) {
                header('Location: /login');
                return;
            }

            $event->sync($_POST);

            $alerts = $event->validate();

            if(empty($alerts)) {
                $result = $event->save();
                if($result) {
                    header('Location: /admin/events');
                    return;
                }
            }
        }

        $router->render('admin/events/edit', [
            'title' => 'Edit Event',
            'alerts' => $alerts,
            'categories' => $categories,
            'days' => $days,
            'times' => $times, 
            'event' => $event
        ]);
    }

    public static function delete() {

        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            if(!is_admin()) {
                header('Location: /login');
                return;
            }

            $id = $_POST['id'];
            $event = Event::find($id);
            if(!isset($event)) {
                header('Location: /admin/events');
                return;
            }

            $result = $event->delete();
            if($result) {
                header('Location: /admin/events');
                return;
            }
        }
    }
}
