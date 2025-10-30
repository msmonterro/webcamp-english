<?php

namespace Controllers;

use Classes\Email;
use Model\User;
use MVC\Router;

class AuthController {
    public static function login(Router $router) {

        $alerts = [];

        if($_SERVER['REQUEST_METHOD'] === 'POST') {

            $user = new User($_POST);
            $alerts = $user->validateLogin();
            
            if(empty($alerts)) {
                // Check if user exists
                $user = User::where('email', $user->email);

                if(!$user || !$user->confirmed ) {
                    User::setAlert('error', 'User does not exist or is not confirmed');
                } else {
                    // User exists
                    if(password_verify($_POST['password'], $user->password)) {
                        
                        // Start session
                        session_start();    
                        $_SESSION['id'] = $user->id;
                        $_SESSION['first_name'] = $user->first_name;
                        $_SESSION['last_name'] = $user->last_name;
                        $_SESSION['email'] = $user->email;
                        $_SESSION['admin'] = $user->admin ?? null;

                        // Redirect
                        if($user->admin) {
                            header('Location: /admin/dashboard');
                        } else {
                            header('Location: /complete-registration');
                        }
                    } else {
                        User::setAlert('error', 'Incorrect password');
                    }
                }
            }
        }

        $alerts = User::getAlerts();
        
        $router->render('auth/login', [
            'title' => 'Log in',
            'alerts' => $alerts
        ]);
    }

    public static function logout() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            session_start();
            $_SESSION = [];
            header('Location: /');
        }
    }

    public static function register(Router $router) {
        $alerts = [];
        $user = new User;

        if($_SERVER['REQUEST_METHOD'] === 'POST') {

            $user->sync($_POST);
            $alerts = $user->validateAccount();

            if(empty($alerts)) {
                $existingUser = User::where('email', $user->email);

                if($existingUser) {
                    User::setAlert('error', 'User is already registered');
                    $alerts = User::getAlerts();
                } else {
                    $user->hashPassword();
                    unset($user->password2);
                    $user->createToken();

                    $result = $user->save();

                    // Send confirmation email
                    $email = new Email($user->email, $user->first_name, $user->token);
                    $email->sendConfirmation();

                    if($result) {
                        header('Location: /message');
                    }
                }
            }
        }

        $router->render('auth/register', [
            'title' => 'Create your Webcamp account',
            'user' => $user, 
            'alerts' => $alerts
        ]);
    }

    public static function forgot(Router $router) {
        $alerts = [];
        
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user = new User($_POST);
            $alerts = $user->validateEmail();

            if(empty($alerts)) {
                $user = User::where('email', $user->email);

                if($user && $user->confirmed) {

                    $user->createToken();
                    unset($user->password2);
                    $user->save();

                    $email = new Email($user->email, $user->first_name, $user->token);
                    $email->sendInstructions();

                    $alerts['success'][] = 'We have sent the instructions to your email';
                } else {
                    $alerts['error'][] = 'User does not exist or is not confirmed';
                }
            }
        }

        $router->render('auth/forgot', [
            'title' => 'Forgot my Password',
            'alerts' => $alerts
        ]);
    }

    public static function reset(Router $router) {

        $token = s($_GET['token']);
        $token_valid = true;

        if(!$token) header('Location: /');

        $user = User::where('token', $token);

        if(empty($user)) {
            User::setAlert('error', 'Invalid Token, please try again');
            $token_valid = false;
        }

        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user->sync($_POST);
            $alerts = $user->validatePassword();

            if(empty($alerts)) {
                $user->hashPassword();
                $user->token = null;

                $result = $user->save();

                if($result) {
                    header('Location: /login');
                }
            }
        }

        $alerts = User::getAlerts();
        
        $router->render('auth/reset', [
            'title' => 'Reset Password',
            'alerts' => $alerts,
            'token_valid' => $token_valid
        ]);
    }

    public static function message(Router $router) {
        $router->render('auth/message', [
            'title' => 'Account Created Successfully'
        ]);
    }

    public static function confirm(Router $router) {
        $token = s($_GET['token']);
        if(!$token) header('Location: /');

        $user = User::where('token', $token);

        if(empty($user)) {
            User::setAlert('error', 'Invalid Token');
        } else {
            $user->confirmed = 1;
            $user->token = '';
            unset($user->password2);
            $user->save();

            User::setAlert('success', 'Account successfully verified');
        }

        $router->render('auth/confirm', [
            'title' => 'Confirm your Webcamp account',
            'alerts' => User::getAlerts()
        ]);
    }
}
