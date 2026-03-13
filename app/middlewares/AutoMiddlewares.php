<?php

class AutoMiddlewares{
   
  public function isAuthentication(){
    if(session_status() == PHP_SESSION_NONE){
        session_start();
    }
    return isset($_SESSION['id'])  && !empty($_SESSION['id']);
  }


  public static function requiredLogin(){
    if(!self::isAuthentication()){
        redirect('/user/login');
    }
  }



}



?>