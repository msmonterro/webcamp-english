<?php 

use Controllers\APISpeakers;

// At the beginning of index.php
error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);

require_once __DIR__ . '/../includes/app.php';

use MVC\Router;
use Controllers\AuthController;
use Controllers\DashboardController;
use Controllers\SpeakersController;
use Controllers\EventsController;
use Controllers\RegisteredController;
use Controllers\GiftsController;
use Controllers\APIEvents;
use Controllers\PagesController;
use Controllers\RegisterController;
use Controllers\APIGifts;

$router = new Router();

// Auth
$router->get('/login', [AuthController::class, 'login']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/logout', [AuthController::class, 'logout']);

// Create account
$router->get('/register', [AuthController::class, 'register']);
$router->post('/register', [AuthController::class, 'register']);

// Forgot password form
$router->get('/forgot', [AuthController::class, 'forgot']);
$router->post('/forgot', [AuthController::class, 'forgot']);

// Set new password
$router->get('/reset', [AuthController::class, 'reset']);
$router->post('/reset', [AuthController::class, 'reset']);

// Account confirmation
$router->get('/message', [AuthController::class, 'message']);
$router->get('/confirm-account', [AuthController::class, 'confirm']);

// Admin area
$router->get('/admin/dashboard', [DashboardController::class, 'index']);

$router->get('/admin/speakers', [SpeakersController::class, 'index']);
$router->get('/admin/speakers/create', [SpeakersController::class, 'create']);
$router->post('/admin/speakers/create', [SpeakersController::class, 'create']);
$router->get('/admin/speakers/edit', [SpeakersController::class, 'edit']);
$router->post('/admin/speakers/edit', [SpeakersController::class, 'edit']);
$router->post('/admin/speakers/delete', [SpeakersController::class, 'delete']);

$router->get('/admin/events', [EventsController::class, 'index']);
$router->get('/admin/events/create', [EventsController::class, 'create']);
$router->post('/admin/events/create', [EventsController::class, 'create']);
$router->get('/admin/events/edit', [EventsController::class, 'edit']);
$router->post('/admin/events/edit', [EventsController::class, 'edit']);
$router->post('/admin/events/delete', [EventsController::class, 'delete']);

// API routes
$router->get('/api/events', [APIEvents::class, 'index']);
$router->get('/api/speakers', [APISpeakers::class, 'index']);
$router->get('/api/speaker', [APISpeakers::class, 'speaker']);
$router->get('/api/gifts', [APIGifts::class, 'index']);

$router->get('/admin/registered', [RegisteredController::class, 'index']);
$router->get('/admin/gifts', [GiftsController::class, 'index']);

// User registration
$router->get('/complete-registration', [RegisterController::class, 'create']);
$router->post('/complete-registration/free', [RegisterController::class, 'free']);
$router->post('/complete-registration/pay', [RegisterController::class, 'pay']);
$router->get('/complete-registration/workshops', [RegisterController::class, 'workshops']);
$router->post('/complete-registration/workshops', [RegisterController::class, 'workshops']);

// Virtual ticket
$router->get('/ticket', [RegisterController::class, 'ticket']);

// Public area
$router->get('/', [PagesController::class, 'index']);
$router->get('/devwebcamp', [PagesController::class, 'event']);
$router->get('/packages', [PagesController::class, 'packages']);
$router->get('/workshops-conferences', [PagesController::class, 'conferences']);
$router->get('/404', [PagesController::class, 'error']);

// Execute router
$router->checkRoutes();
