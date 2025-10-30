<?php 

namespace Model;

class Speaker extends ActiveRecord {
    protected static $table = 'speakers';
    protected static $dbColumns = ['id', 'first_name', 'last_name', 'city', 'country', 'image', 'tags', 'social'];

    public $id;
    public $first_name;
    public $last_name;
    public $city;
    public $country;
    public $image;
    public $tags;
    public $social;

    public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;
        $this->first_name = $args['first_name'] ?? '';
        $this->last_name = $args['last_name'] ?? '';
        $this->city = $args['city'] ?? '';
        $this->country = $args['country'] ?? '';
        $this->image = $args['image'] ?? '';
        $this->tags = $args['tags'] ?? '';
        $this->social = $args['social'] ?? '';
    }

    public function validate() {
        if(!$this->first_name) {
            self::$alerts['error'][] = 'First name is required';
        }
        if(!$this->last_name) {
            self::$alerts['error'][] = 'Last name is required';
        }
        if(!$this->city) {
            self::$alerts['error'][] = 'City field is required';
        }
        if(!$this->country) {
            self::$alerts['error'][] = 'Country field is required';
        }
        if(!$this->image) {
            self::$alerts['error'][] = 'Image is required';
        }
        if(!$this->tags) {
            self::$alerts['error'][] = 'Areas field is required';
        }
    
        return self::$alerts;
    }
}
