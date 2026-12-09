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

        session_start();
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

        if (!empty($utente) && password_verify($user['password'], $utente[$this->passwordColumn]))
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
        if (empty($_SESSION['user']['username'])) 
        {
            return false;
        }

        $utente = $this->utente->findByValue($_SESSION['user']['username'], $this->usernameColumn);

        if (!empty($utente) && $utente[$this->passwordColumn] == $_SESSION['user']['password'])
        {
            return true;
        }
        
        return false;
    }

    public function getUser()
    {
        if ($this->isLoggedIn())
        {
            $user = $this->utente->findByValue($_SESSION['user']['username'], 'email');
            return $user;
        }
        else
        {
            return false;
        }
    }
}