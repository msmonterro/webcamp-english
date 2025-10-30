<?php

namespace Controllers;

use Model\Day;
use Model\Time;
use MVC\Router;
use Model\Event;
use Model\Speaker;
use Model\Category;

class PagesController {

    public static function index(Router $router) {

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

        // Totals
        $total_speakers = Speaker::total();
        $total_conferences = Event::total('category_id', 1);
        $total_workshops = Event::total('category_id', 2);

        $speakers = Speaker::all();

        $router->render('pages/index', [
            'title' => 'Index',
            'events' => $formatted_events,
            'total_speakers' => $total_speakers,
            'total_conferences' => $total_conferences,
            'total_workshops' => $total_workshops,
            'speakers' => $speakers
        ]);
    }

    public static function event(Router $router) {
        $router->render('pages/devwebcamp', [
            'title' => 'About WebCamp'
        ]);
    }
    
    public static function packages(Router $router) {
        $router->render('pages/packages', [
            'title' => 'WebCamp Packages'
        ]);
    }

    public static function conferences(Router $router) {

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

        $router->render('pages/conferences', [
            'title' => 'Conferences and Workshops',
            'events' => $formatted_events
        ]);
    }

    public static function error(Router $router) {
        $router->render('pages/error', [
            'title' => 'Page not found'
        ]);
    }
}
