<?php

namespace Model;

class Time extends ActiveRecord {
    protected static $table = 'times';
    protected static $dbColumns = ['id', 'time'];

    public $id;
    public $time;
}
