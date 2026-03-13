<?php

class Database{

  private static $instance = null;
  private $connection;

  public function __construct()
  {
    $config = require base_path('config/config.php');
    

    //?   config folder config file code
    //* config() -> helpers.php file function
    //* database name 
    $dbConfig = config('database');

    $host = config('database.host');
    $dbName = config('database.database');
    $username = config('database.username');
    $password = config('database.password');
    $port = config('database.port');
    $charest = config('database.chartset');
    
    $dsn = "mysql:host={$host};dbname={$dbName};charest={$charest};port={$port}";


    try {

      $this->connection = new PDO($dsn,$username,$password);
      $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    } catch (PDOException $e ) {
       die("Database failed. " . $e -> getMessage() );
    }
  }


  public static function getInstance(){
    if(self:: $instance == null){
      self:: $instance = new Database();
    }
    return self::$instance;
  }

  public function getConnection(){
    return $this->connection;
  }

  private function __clone(){}

  public function __Wakeup(){}


}





?>