<?php

require_once __DIR__ . '/Database.php';

class  User
{


    private $table = 'users';
    private $conn;


    public $id;
    public $username;
    public $password;
    public $email;
    public $first_name;
    public $last_name;
    public $phone;
    public $birthdate;
    public $organization;
    public $location;
    public $profile_image;
    public $created_at;
    public $update_at;


    public function __construct()
    {

        $this->conn = Database::getInstance()->getConnection();
    }

    public function store()
    {
        $query = "INSERT INTO $this->table(username,password,email,first_name,last_name) VALUES(:username,:password,:email,:first_name,:last_name)";
        $stmt = $this->conn->prepare($query);

        //* strip_tags -> html tag delete code count
        $username = $this->username = htmlspecialchars(strip_tags($this->username));
        $email = $this->email = htmlspecialchars((strip_tags($this->email)));
        $hashedPassword = password_hash($this->password, PASSWORD_BCRYPT);
        $first_name = $this->first_name = htmlspecialchars(strip_tags($this->first_name));
        $last_name = $this->last_name = htmlspecialchars(strip_tags($this->last_name));

        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':first_name',$first_name);
        $stmt->bindParam(':last_name',$last_name);


        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function login()
    {
        $query = "SELECT * FROM $this->table WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $this->email = sanitize($this->email);

        $stmt->bindParam(':email', $this->email);
        $stmt->execute();
        $bdUser = $stmt->fetch(PDO::FETCH_OBJ);

        if ($bdUser && password_verify($this->password, $bdUser->password)) {
            $this->id = $bdUser->id;
            $this->username = $bdUser->username;
            return true;
        }
        return false;
    }
}
