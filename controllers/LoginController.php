<?php 

namespace Controllers;

class LoginController
{
    private $user;
    
    public function __construct(\Config\DatabaseTable $author)
    {
        $this->user = $author;
    }

    public function showLogin()
    {
        $variables = [
            'message' => 'Effettua il login!',
        ];

        if (isset($_GET['error_message']) && !empty($_GET['error_message']))
        {
            $variables['error_message'] = $_GET['error_message'];
        }

        if (isset($_GET['success_message']) && !empty($_GET['success_message']))
        {
            $variables['success_message'] = $_GET['success_message'];
        }

        $page = [
            'title'     => "Effettua il login",
            'template'  => "login.html",
            'variables' => $variables,
        ];

        return $page;
    }

    public function processLogin()
    {
        if(!empty($_POST['user']))
        {
            $user_data = $_POST['user'];

            $isValid = true;
            if (empty($user_data['email']))
            {
                $isValid = false;
            }

            if(empty($user_data['password']))
            {
                $isValid = false;
            }

            if (!$isValid) 
            {
                $error_message = 'The email or the password is empty. Please, make sure to fill them in.';
                header('Location: /user/login?error_message=' . $error_message);
                exit;
            }

            if ($this->authentication->login($user_data))
            {
                header('Location: /');
                exit;
            }

        }
        else
        {
            $error_message = 'Please, fill in all the required fields.';
            header('Location: /user/login?error_message=' . $error_message);
            exit;
        }
    }
}