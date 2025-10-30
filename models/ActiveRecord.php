<?php
namespace Model;

class ActiveRecord {

    // DATABASE
    protected static $db;
    protected static $table = '';
    protected static $dbColumns = [];

    // Alerts and Messages
    protected static $alerts = [];

    // Set the database connection - includes/database.php
    public static function setDB($database) {
        self::$db = $database;
    }

    // Set an alert
    public static function setAlert($type, $message) {
        static::$alerts[$type][] = $message;
    }

    // Get alerts
    public static function getAlerts() {
        return static::$alerts;
    }

    // Validation method (should be overridden in child models)
    public function validate() {
        static::$alerts = [];
        return static::$alerts;
    }

    // Execute an SQL query and create objects in memory (Active Record pattern)
    public static function executeSQL($query) {
        $result = self::$db->query($query);

        $array = [];
        while($record = $result->fetch_assoc()) {
            $array[] = static::createObject($record);
        }

        $result->free();
        return $array;
    }

    // Create an object in memory that matches the DB record
    protected static function createObject($record) {
        $object = new static;

        foreach($record as $key => $value) {
            if(property_exists($object, $key)) {
                $object->$key = $value;
            }
        }
        return $object;
    }

    // Identify and join DB attributes
    public function attributes() {
        $attributes = [];
        foreach(static::$dbColumns as $column) {
            if($column === 'id') continue;
            $attributes[$column] = $this->$column;
        }
        return $attributes;
    }

    // Sanitize data before saving to DB
    public function sanitizeAttributes() {
        $attributes = $this->attributes();
        $sanitized = [];
        foreach($attributes as $key => $value) {
            $sanitized[$key] = self::$db->escape_string($value);
        }
        return $sanitized;
    }

    // Sync DB data with object in memory
    public function sync($args = []) {
        foreach($args as $key => $value) {
            if(property_exists($this, $key) && !is_null($value)) {
                $this->$key = $value;
            }
        }
    }

    // CRUD Methods
    public function save() {
        $result = '';
        if(!is_null($this->id)) {
            // Update
            $result = $this->update();
        } else {
            // Create
            $result = $this->create();
        }
        return $result;
    }

    // Get all records
    public static function all($order = 'DESC') {
        $query = "SELECT * FROM " . static::$table . " ORDER BY id ${order}";
        return self::executeSQL($query);
    }

    // Find a record by ID
    public static function find($id) {
        $query = "SELECT * FROM " . static::$table . " WHERE id = ${id}";
        $result = self::executeSQL($query);
        return array_shift($result);
    }

    // Get a limited number of records
    public static function get($limit) {
        $query = "SELECT * FROM " . static::$table . " ORDER BY id DESC LIMIT ${limit}";
        return self::executeSQL($query);
    }

    // Pagination
    public static function paginate($per_page, $offset) {
        $query = "SELECT * FROM " . static::$table . " ORDER BY id DESC LIMIT ${per_page} OFFSET ${offset}";
        return self::executeSQL($query);
    }

    // Filter by a single column
    public static function where($column, $value) {
        $query = "SELECT * FROM " . static::$table . " WHERE ${column} = '${value}'";
        $result = self::executeSQL($query);
        return array_shift($result);
    }

    // Return records ordered by a column
    public static function order($column, $direction = 'ASC') {
        $query = "SELECT * FROM " . static::$table . " ORDER BY ${column} ${direction}";
        return self::executeSQL($query);
    }

    // Return ordered and limited records
    public static function orderLimit($column, $direction, $limit) {
        $query = "SELECT * FROM " . static::$table . " ORDER BY ${column} ${direction} LIMIT ${limit}";
        return self::executeSQL($query);
    }

    // Filter with multiple conditions
    public static function whereArray($array = []) {
        $query = "SELECT * FROM " . static::$table . " WHERE ";
        foreach($array as $key => $value) {
            $query .= " ${key} = '${value}'";
            if($key !== array_key_last($array)) {
                $query .= " AND";
            }
        }
        return self::executeSQL($query);
    }

    // Count total records
    public static function total($column = '', $value = '') {
        $query = "SELECT COUNT(*) FROM " . static::$table;
        if($column) {
            $query .= " WHERE ${column} = ${value}";
        }
        $result = self::$db->query($query);
        $total = $result->fetch_array();
        return array_shift($total);
    }

    // Count total records with multiple conditions
    public static function totalArray($array = []) {
        $query = "SELECT COUNT(*) FROM " . static::$table . " WHERE ";
        foreach($array as $key => $value) {
            $query .= " ${key} = '${value}'";
            if($key !== array_key_last($array)) {
                $query .= " AND";
            }
        }
        $result = self::$db->query($query);
        $total = $result->fetch_array();
        return array_shift($total);
    }

    // ✅ Create a new record
    public function create() {
        $attributes = $this->sanitizeAttributes();

        $query = "INSERT INTO " . static::$table . " (";
        $query .= join(', ', array_keys($attributes));
        $query .= ") VALUES ('";
        $query .= join("', '", array_values($attributes));
        $query .= "')";

        $result = self::$db->query($query);
        return [
           'result' =>  $result,
           'id' => self::$db->insert_id
        ];
    }

    // Update a record
    public function update() {
        $attributes = $this->sanitizeAttributes();

        $values = [];
        foreach($attributes as $key => $value) {
            $values[] = "{$key}='{$value}'";
        }

        $query = "UPDATE " . static::$table . " SET ";
        $query .= join(', ', $values);
        $query .= " WHERE id = '" . self::$db->escape_string($this->id) . "' ";
        $query .= " LIMIT 1";

        return self::$db->query($query);
    }

    // Delete a record by ID
    public function delete() {
        $query = "DELETE FROM " . static::$table . " WHERE id = " . self::$db->escape_string($this->id) . " LIMIT 1";
        return self::$db->query($query);
    }
}
