<?php

namespace Model;

class Event extends ActiveRecord {
    protected static $table = 'events';
    protected static $dbColumns = [
        'id',
        'name',
        'description',
        'available',
        'category_id',
        'day_id',
        'time_id',
        'speaker_id'
    ];

    public $id;
    public $name;
    public $description;
    public $available;
    public $category_id;
    public $day_id;
    public $time_id;
    public $speaker_id;

    public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;
        $this->name = $args['name'] ?? '';
        $this->description = $args['description'] ?? '';
        $this->available_slots = $args['available'] ?? '';
        $this->category_id = $args['category_id'] ?? '';
        $this->day_id = $args['day_id'] ?? '';
        $this->time_id = $args['time_id'] ?? '';
        $this->speaker_id = $args['speaker_id'] ?? '';
    }

    // Validation messages for creating an event
    public function validate() {
        if(!$this->name) {
            self::$alerts['error'][] = 'The name is required';
        }
        if(!$this->description) {
            self::$alerts['error'][] = 'The description is required';
        }
        if(!$this->category_id || !filter_var($this->category_id, FILTER_VALIDATE_INT)) {
            self::$alerts['error'][] = 'Please select a category';
        }
        if(!$this->day_id || !filter_var($this->day_id, FILTER_VALIDATE_INT)) {
            self::$alerts['error'][] = 'Please select the day of the event';
        }
        if(!$this->time_id || !filter_var($this->time_id, FILTER_VALIDATE_INT)) {
            self::$alerts['error'][] = 'Please select the time of the event';
        }
        if(!$this->available_slots || !filter_var($this->available_slots, FILTER_VALIDATE_INT)) {
            self::$alerts['error'][] = 'Please specify how many slots are available';
        }
        if(!$this->speaker_id || !filter_var($this->speaker_id, FILTER_VALIDATE_INT)) {
            self::$alerts['error'][] = 'Please select the speaker responsible for the event';
        }

        return self::$alerts;
    }
}
