<?php

namespace Core;

class Authentication
{
    private $utente;
    private $usernameColumn;
    private $passwordColumn;

    public function __construct($utente, $usernameColumn, $passwordColumn)
    {
        $this->utente = $utente;
        $this->usernameColumn = $usernameColumn;
        $this->passwordColumn = $passwordColumn;
    }

    public function login($user)
    {
        if (empty($user)) 
        {
            $error_message = sprintf('No valid data to process.');
            header('Location: /login?error_message=' . rawurlencode($error_message));
            exit;
        }

        $utente = $this->utente->findByValue($user['email'], $this->usernameColumn);

        if (!empty($utente) && password_verify($this->passwordColumn, $user['password']))
        {
            session_regenerate_id(true);
            $_SESSION['user']['username'] = $user['email'];
            $_SESSION['user']['password'] = $utente[$this->passwordColumn];
            return true;
        }
        else 
        {
            return false;
        }
    }

    public function isLoggedIn()
    {
        if (empty($_SESSION['username'])) 
        {
            return false;
        }

        $utente = $this->utente->findByValue($this->usernameColumn, $_SESSION['username']);

        if (empty($utente) && $utente[$this->passwordColumn] == $_SESSION['password'])
        {
            return true;
        }
        
        return false;
    }
}