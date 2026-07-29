<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

date_default_timezone_set('Asia/Kolkata');
$API_KEY = 'c251ec76-7f28-45e7-ae7a-e3a8fadebeac';

/*
* Mysql database class - only one connection alowed
*/
class Database {
  private $_connection;
  private static $_instance; //The single instance
  private $_host = "172.16.224.202";
  private $_username = "avgroup";
  private $_password = "Krypton@17";
  private $_database = "amdairy";

  /*
  Get an instance of the Database
  @return Instance
  */
  public static function getInstance() {
    if(!self::$_instance) { // If no instance then make one
      self::$_instance = new self();
    }
    return self::$_instance;
  }

  // Constructor
  private function __construct() {
    $this->_connection = new mysqli($this->_host, $this->_username, 
      $this->_password, $this->_database);
  
    // Error handling
    if(mysqli_connect_error()) {
      trigger_error("Failed to conencto to MySQL: " . mysql_connect_error(),
         E_USER_ERROR);
    }
  }

  // Magic method clone is empty to prevent duplication of connection
  private function __clone() { }

  // Get mysqli connection
  public function getConnection() {
    return $this->_connection;
  }
}

 $proc_db_conn = Database::getInstance();
 $mysqli = $proc_db_conn->getConnection();

// print_r($mysqli);

 $comp_code = 4;
?>