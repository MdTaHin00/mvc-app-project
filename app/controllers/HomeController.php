<?php

// require_once __DIR__ . '/../middlewares/AutoMiddlewares.php';

class HomeController
{


    public function index()
    {
        // views folder file such
        //    require_once __DIR__ . '/../views/home/index.php'; 
        // //? another way
        $data = [
            'title' => 'Index Page',
            'message' => 'Welcome to the Index Page',
        ];
        render("layouts/hero_layouts", $data);
    }


    public function home()
    {
        $data = [
            'title' => "Home Page",
            'message' => "Welcome to the Home Page"
        ];
        render("home/index", $data);
    }


    public function about()
    {

        $data = [
            'title' => "About Page",
            'message' => 'Welcome to the About Page',
        ];
        render('about/about', $data);
    }


    public function contact()
    {
        $data = [
            'title' => 'Contact Page',
            'message' => 'welcome to the Contact Page',
        ];

        render('contact/contact', $data);
    }


    //! another way userController file 
    public function register()
    {
        $data = [
            'title' => 'Register Page',
            'message' => 'welcome to the Register Page',
        ];
        render("user/register", $data);
    }


    public function login()
    {

        $data = [
            'title' => 'Login Page',
            'message' => 'welcome to the Login Page',
        ];
        render("user/login", $data);
    }


    public function __construct()
    {
        //    AutoMiddlewares :: requiredLogin();
    }
    public function dashboard()
    {
        $data = [
            'title' => 'DashBoard Page',
            'message' => 'welcome to the DashBoard Page',
        ];
        render("layouts/admin_layout", $data);
    }
    
      public function admin()
    {
        $data = [
            'title' => 'admin Page',
            'message' => 'welcome to the DashBoard Page',
        ];
        render("admin/index", $data);
    }
    


    public function logout()
    {
        $_SESSION = [];
        session_destroy();
        redirect('/user/login');
    }
}
