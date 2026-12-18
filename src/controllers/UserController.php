<?php

declare(strict_types=1);

namespace App\controllers;

use App\models\UserModel;
use App\utils\ViewRenderer;
use Exception;

class UserController
{
    private UserModel $user;
    private ViewRenderer $renderer;

    public function __construct(UserModel $user, ViewRenderer $renderer)
    {
        $this->user = $user;
        $this->renderer = $renderer;
    }

    public function login(): string
    {
        if ($_SERVER['REQUEST_METHOD']=="GET" && empty($_SESSION['user_id'])){
            return $this->renderer->render("authentification/login",[]);
        }
        else {
            $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
            $password = $_POST['password'] ?? "";
            if ($email && $password !== ""){
                try {
                    $user = $this->user->getUserByEmail($email);
                } 
                catch (Exception $e){
                    $error = $e->getMessage();
                }
                // if (isset($user) && password_verify($password,$user['password']))
                if (isset($user) && $password == $user['user_password']){
                    session_regenerate_id(true);
                    var_dump("ça passe ici");
                    $_SESSION['user_id'] = $user['user_id'];
                    $_SESSION['user_username'] = $user['user_username'];
                    $_SESSION['user_email'] = $user['user_email'];
                    $_SESSION['user_role'] = $user['user_role'];
                    header('Location:?page=accueil');
                }
                else {
                    $error="Mot de passe ou identifiant incorrect";
                    return $this->renderer->render("authentification/login",compact('error'));
                }
            }
            return $this->renderer->render('authentification/login', compact('error'));
        }
    }

    public function disconnection(): void
    {
        if ($_SERVER['REQUEST_METHOD']=="GET" && isset($_SESSION['user_id'])){
            session_destroy();
            session_reset();
            header('Location:?page=accueil');
        }
    }
}