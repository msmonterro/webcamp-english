<?php

namespace Model;

class Day extends ActiveRecord {
    // Table name and column names in English
    protected static $table = 'days';
    protected static $dbColumns= ['id', 'name'];

    public $id;
    public $name;
}
