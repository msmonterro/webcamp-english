<?php

namespace Model;

class Category extends ActiveRecord {
    // Database table name and column names
    protected static $table = 'categories';
    protected static $dbColumns = ['id', 'name'];

    public $id;
    public $name;
}
