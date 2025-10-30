<?php

namespace Controllers;

use Model\Day;
use Model\Time;
use MVC\Router;
use Model\Event;
use Model\Package;
use Model\Speaker;
use Model\User;
use Model\Registration;
use Model\Category;
use Model\EventsRegistrations;
use Model\Gift;

class RegisterController {

    public static function create(Router $router) {
        if(!is_auth()) {
            header('Location: /');
            return;
        }

        $registration = Registration::where('user_id', $_SESSION['id']);

        if(isset($registration) && ($registration->package_id === "3" || $registration->package_id === "2" )) {
            header('Location: /ticket?id=' . urlencode($registration->token));
            return;
        }

        if(isset($registration) && $registration->package_id === "1") {
            header('Location: /complete-registration/conferences');
            return;
        }

        $router->render('registration/create', [
            'title' => 'Complete Registration'
        ]);
    }

    public static function free(Router $router) {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            if(!is_auth()) {
                header('Location: /login');
                return;
            }

            $registration = Registration::where('user_id', $_SESSION['id']);
            if(isset($registration) && $registration->package_id === "3") {
                header('Location: /ticket?id=' . urlencode($registration->token));
                return;
            }

            $token = substr(md5(uniqid(rand(), true)), 0, 8);

            $data = [
                'package_id' => 3,
                'payment_id' => '',
                'token' => $token,
                'user_id' => $_SESSION['id']
            ];

            $registration = new Registration($data);
            $result = $registration->save();

            if($result) {
                header('Location: /ticket?id=' . urlencode($registration->token));
                return;
            }
        }
    }

    public static function ticket(Router $router) {
        $id = $_GET['id'];

        if(!$id || !strlen($id) === 8 ) {
            header('Location: /');
            return;
        }

        $registration = Registration::where('token', $id);
        if(!$registration) {
            header('Location: /');
            return;
        }

        $registration->user = User::find($registration->user_id);
        $registration->package = Package::find($registration->package_id);

        $router->render('registration/ticket', [
            'title' => 'DevWebCamp Ticket',
            'registration' => $registration
        ]);
    }

    public static function pay(Router $router) {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            if(!is_auth()) {
                header('Location: /login');
                return;
            }

            if(empty($_POST)) {
                echo json_encode([]);
                return;
            }

            $data = $_POST;
            $data['token'] = substr(md5(uniqid(rand(), true)), 0, 8);
            $data['user_id'] = $_SESSION['id'];
            
            try {
                $registration = new Registration($data);
                $result = $registration->save();
                echo json_encode($result);
            } catch (\Throwable $th) {
                echo json_encode([
                    'result' => 'error'
                ]);
            }
        }
    }

    public static function conferences(Router $router) {
        if(!is_auth()) {
            header('Location: /login');
            return;
        }

        $user_id = $_SESSION['id'];
        $registration = Registration::where('user_id', $user_id);

        if(isset($registration) && $registration->package_id === "2") {
            header('Location: /ticket?id=' . urlencode($registration->token));
            return;
        }

        if($registration->package_id !== "1") {
            header('Location: /');
            return;
        }

        if(isset($registration->gift_id) && $registration->package_id === "1") {
            header('Location: /ticket?id=' . urlencode($registration->token));
            return;
        }

        $events = Event::order('time_id', 'ASC');

        $formatted_events = [];
        foreach($events as $event) {
            $event->category = Category::find($event->category_id);
            $event->day = Day::find($event->day_id);
            $event->time = Time::find($event->time_id);
            $event->speaker = Speaker::find($event->speaker_id);
            
            if($event->day_id === "1" && $event->category_id === "1") {
                $formatted_events['conferences_fri'][] = $event;
            }

            if($event->day_id === "2" && $event->category_id === "1") {
                $formatted_events['conferences_sat'][] = $event;
            }

            if($event->day_id === "1" && $event->category_id === "2") {
                $formatted_events['workshops_fri'][] = $event;
            }

            if($event->day_id === "2" && $event->category_id === "2") {
                $formatted_events['workshops_sat'][] = $event;
            }
        }

        $gifts = Gift::all('ASC');

        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            if(!is_auth()) {
                header('Location: /login');
                return;
            }

            $event_ids = explode(',', $_POST['events']);
            if(empty($event_ids)) {
                echo json_encode(['result' => false]);
                return;
            }

            $registration = Registration::where('user_id', $_SESSION['id']);
            if(!isset($registration) || $registration->package_id !== "1") {
                echo json_encode(['result' => false]);
                return;
            }

            $event_objects = [];
            foreach($event_ids as $event_id) {
                $event = Event::find($event_id);
                if(!isset($event) || $event->available === "0") {
                    echo json_encode(['result' => false]);
                    return;
                }
                $event_objects[] = $event;
            }

            foreach($event_objects as $event) {
                $event->available -= 1;
                $event->save();

                $data = [
                    'event_id' => (int) $event->id,
                    'registration_id' => (int) $registration->id
                ];

                $user_registration = new EventsRegistrations($data);
                $user_registration->save();
            }

            $registration->sync(['gift_id' => $_POST['gift_id']]);
            $result = $registration->save();

            if($result) {
                echo json_encode([
                    'result' => $result, 
                    'token' => $registration->token
                ]);
            } else {
                echo json_encode(['result' => false]);
            }

            return;
        }

        $router->render('registration/conferences', [
            'title' => 'Select Workshops and Conferences',
            'events' => $formatted_events,
            'gifts' => $gifts
        ]);
    }
}
