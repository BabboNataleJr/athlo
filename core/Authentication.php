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

    public function login($username, $password) 
    {
        $utente = $this->utente->findByValue($this->usernameColumn, $username);

        if (!empty($utente) && password_verify($this->passwordColumn, $password))
        {
            session_regenerate_id(true);
            $_SESSION['username'] = $username;
            $_SESSION['password'] = $utente[$this->passwordColumn];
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