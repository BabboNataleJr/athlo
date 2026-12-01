<?php
namespace Controllers;

class RegisterController
{
    private $user;

    public function __construct($author)
    {
        $this->user = $author;
    }

    public function showRegisterForm()
    {
        $variables = [
            'message' => 'Registra qui il tuo account',
        ];

        if (isset($_GET['error_message']) && !empty($_GET['error_message']))
        {
            $variables['error_message'] = $_GET['error_message'];
        }

        $page = [
            'title'    => 'Registrati!',
            'template' => 'register.html',
            'variables' => $variables,
        ];

        return $page;
    }

    public function saveUser() 
    {
        if (isset($_POST['user']) && !empty($_POST['user']))
        {
            $user_data = $_POST['user'];

            if (empty($user_data['email']))
            {
                $error_message = 'Email is empty. Please, fill it in.';
                header('Location: /user/create?error_message=' . $error_message);
                exit;
            }

            if(empty($user_data['password']))
            {
                $error_message = 'Password is empty. Please, fill it in.';
                header('Location: /user/create?error_message=' . $error_message);
                exit;
            }

            $user = $this->user->findByValue($user_data['email'], 'email');

            if (!$user)
            {
                // TODO: sanitize and verify every user field
                $user_data['password'] = password_hash($user_data['password'], PASSWORD_DEFAULT);
                $this->user->save($user_data);
            }
            else
            {
                $error_message = 'Cannot save the user. The email is already taken.';
                header('Location: /user/create?error_message=' . $error_message);
                exit;
            }
        }
        else
        {
            $error_message = 'Please, fill in the required fileds.';
            header('Location: /user/create?error_message=' . $error_message);
            exit;
        }

        $success_message = 'La registrazione è avvenuta con successo. Effettuare il login!';
        header('Location: /user/login?success_message=' . $success_message);
        exit;
    }
}