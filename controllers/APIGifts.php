<?php

namespace Controllers;

use Model\Gift;
use Model\Registration;

class APIGifts {

    public static function index() {

        // Check if the user is an admin
        if(!is_admin()) {
            echo json_encode([]);
            return;
        }

        // Get all gifts
        $gifts = Gift::all();

        foreach($gifts as $gift) {
            // Count how many times this gift was selected by users with package 1
            $gift->total = Registration::totalArray(['gift_id' => $gift->id, 'package_id' => "1"]);
        }

        // Return the data as JSON
        echo json_encode($gifts);
        return;
    }
}
