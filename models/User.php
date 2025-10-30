<?php

namespace Model;

class User extends ActiveRecord {
    protected static $table = 'users';
    protected static $dbColumns = ['id', 'first_name', 'last_name', 'email', 'password', 'confirmed', 'token', 'admin'];

    public $id;
    public $first_name;
    public $last_name;
    public $email;
    public $password;
    public $password2;
    public $confirmed;
    public $token;
    public $admin;

    public $current_password;
    public $new_password;

    public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;
        $this->first_name = $args['first_name'] ?? '';
        $this->last_name = $args['last_name'] ?? '';
        $this->email = $args['email'] ?? '';
        $this->password = $args['password'] ?? '';
        $this->password2 = $args['password2'] ?? '';
        $this->confirmed = $args['confirmed'] ?? 0;
        $this->token = $args['token'] ?? '';
        $this->admin = $args['admin'] ?? 0; 
    }

    // Validate user login
    public function validateLogin() {
        if(!$this->email) {
            self::$alerts['error'][] = 'User email is required';
        }
        if(!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            self::$alerts['error'][] = 'Invalid email';
        }
        if(!$this->password) {
            self::$alerts['error'][] = 'Password cannot be empty';
        }
        return self::$alerts;
    }

    // Validate new account
    public function validateAccount() {
        if(!$this->first_name) {
            self::$alerts['error'][] = 'First name is required';
        }
        if(!$this->last_name) {
            self::$alerts['error'][] = 'Last name is required';
        }
        if(!$this->email) {
            self::$alerts['error'][] = 'Email is required';
        }
        if(!$this->password) {
            self::$alerts['error'][] = 'Password cannot be empty';
        }
        if(strlen($this->password) < 6) {
            self::$alerts['error'][] = 'Password must be at least 6 characters long';
        }
        if($this->password !== $this->password2) {
            self::$alerts['error'][] = 'Passwords do not match';
        }
        return self::$alerts;
    }

    // Validate email only
    public function validateEmail() {
        if(!$this->email) {
            self::$alerts['error'][] = 'Email is required';
        }
        if(!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            self::$alerts['error'][] = 'Invalid email';
        }
        return self::$alerts;
    }

    // Validate password only
    public function validatePassword() {
        if(!$this->password) {
            self::$alerts['error'][] = 'Password cannot be empty';
        }
        if(strlen($this->password) < 6) {
            self::$alerts['error'][] = 'Password must be at least 6 characters long';
        }
        return self::$alerts;
    }

    public function newPassword() : array {
        if(!$this->current_password) {
            self::$alerts['error'][] = 'Current password cannot be empty';
        }
        if(!$this->new_password) {
            self::$alerts['error'][] = 'New password cannot be empty';
        }
        if(strlen($this->new_password) < 6) {
            self::$alerts['error'][] = 'New password must be at least 6 characters long';
        }
        return self::$alerts;
    }

    // Check if the current password is correct
    public function verifyPassword() : bool {
        return password_verify($this->current_password, $this->password);
    }

    // Hash the password
    public function hashPassword() : void {
        $this->password = password_hash($this->password, PASSWORD_BCRYPT);
    }

    // Generate a unique token
    public function createToken() : void {
        $this->token = uniqid();
    }
}
