<?php

require_once __DIR__ . "../../models/User.php";

class UserController
{

    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }


    public function registerUser()
    {
        $user = new User();
        $user->username = $_POST['username'];
        $user->email = $_POST['email'];
        $user->password = $_POST['password'];


        if ($user->store()) {
            redirect("/user/login");
        } else {
            echo "there was an error";
        }
    }


    public function loginUser()
    {
       $this->userModel->email = $_POST['email'];
       $this->userModel->password = $_POST['password'];

       // models file  login function
       if($this->userModel->login()){
         $_SESSION['id'] = $this->userModel->id;
         $_SESSION['username'] = $this->userModel->username;
         $_SESSION['first_name'] = $this->userModel->first_name;
         $_SESSION['last_name'] = $this -> userModel->last_name;
         redirect('/dashboard');
         }else{
            echo "There was an error";
         }
    }

 


}
