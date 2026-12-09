<?php
namespace Core;

class AthloRoutes
{

    private $exerciseTable;
    private $authorTable;
    private $authentication;

    public function __construct()
    {
        // retrieve the connection
        $pdo = \Config\DatabaseConnection::getConnection();
        // build the database tables
        $this->exerciseTable = new \Config\DatabaseTable($pdo, 'esercizio', 'id');
        $this->authorTable = new \Config\DatabaseTable($pdo, 'utente', 'id');
        // get the authenticator
        $this->authentication = new \Core\Authentication($this->authorTable, 'email', 'password');
    }

    public function getRoutes()
    {
        // load the controllers
        $exerciseController = new \Controllers\ExerciseController($this->exerciseTable, $this->authorTable, $this->authentication);
        $registerController = new \Controllers\RegisterController($this->authorTable);
        $loginController = new \Controllers\LoginController($this->authentication);

        return [
            '' => [
                'GET' => [
                    'controller' => $exerciseController,
                    'action'     => 'home',
                ],
            ],
            'about' => [
                'GET' => [
                    'controller' => $exerciseController,
                    'action'     => 'about',
                ],
            ],
            'exercises/list' => [
                'GET' => [
                    'controller' => $exerciseController,
                    'action'     => 'listAllExercises',
                ],
            ],
            'exercise/edit' => [
                'GET' => [
                    'controller' => $exerciseController,
                    'action'     => 'showEdit',
                ],
                'POST' => [
                    'controller' => $exerciseController,
                    'action'     => 'saveEdit'
                ],
                'login' => 'true',
            ],
            'exercise/create' => [
                'GET'=> [
                    'controller' => $exerciseController,
                    'action'     => 'showCreate',
                ],
                'POST'=> [
                    'controller' => $exerciseController,
                    'action'     => 'saveCreate',
                ],
                'login' => 'true',
            ],
            'exercise/delete' => [
                'POST' => [
                    'controller' => $exerciseController,
                    'action'     => 'deleteExercise',
                ],
                'login' => 'true',
            ],
            // LOGINCONTROLLER
            'user/login' => [
                'GET' => [
                    'controller' => $loginController,
                    'action'     => 'showLogin',
                ],
                'POST' => [
                    'controller' => $loginController,
                    'action'     => 'processLogin',
                ],
            ],
            'user/logout' => [
                'GET' => [
                    'controller' => $loginController,
                    'action' => 'logout',
                ]
            ],
            // REGISTERCONTROLLER
            'user/create' => [
                'GET' => [
                    'controller' => $registerController,
                    'action'     => 'showRegisterForm',
                ],
                'POST' => [
                    'controller' => $registerController,
                    'action'     => 'saveUser',
                ],
            ],
            'user/list' => [
                'GET'=> [
                    'controller' => $registerController,
                    'action'     => 'listAllUsers',
                ],
            ],
        ];
    }

    public function getAuthentication()
    {
        return $this->authentication;
    }
}