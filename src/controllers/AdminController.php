<?php

declare(strict_types=1);

namespace App\controllers;

use App\models\UserModel;
use App\models\CardModel;
use App\utils\ViewRenderer;
use Exception;

class AdminController
{
    private UserModel $user;
    private CardModel $card;
    private ViewRenderer $renderer;

    public function __construct(UserModel $user, CardModel $card, ViewRenderer $renderer)
    {
        $this->user = $user;
        $this->card = $card;
        $this->renderer = $renderer;
    }

    public function admin(): string
    {
        if (isset($_SESSION['user_id']) && $_SESSION['user_role']=="ADMIN" && empty($_GET['action'])){
            $data = [];
            $data['cards'] = $this->card->getCards();
            $data['users'] = $this->user->getUsers();
            return $this->renderer->render('admin/admin_home', ['data' => $data]);
        }
        else if ($_GET['action']=="modifyCard" || $_GET['action']=="createCard"){
            if (isset($_GET['id'])){
                $id = intval($_GET['id']);
                $data = $this->card->getCard($id);
            }
            else {
                $data = [];
            }
            return $this->renderer->render('admin/card_management', ['data' => $data]);
        }
        else if ($_GET['action']=="modifyUser"){
            $id = intval($_GET['id']);
            $data = $this->user->getUserById($id);
            return $this->renderer->render('admin/user_management', ['data' => $data]);
        }
        else if ($_GET['action']=="deleteCard"){
            $id = intval($_GET['id']);
            var_dump($id);
            $this->card->deleteCard($id);
            header('Location:?page=admin');
        }
        else if ($_GET['action']=="deleteUser"){
            $id = intval($_GET['id']);
            $this->user->deleteUser($id);
            header('Location:?page=admin');
        }
        else {
            $error = "Vous n'avez pas les droits pour aller sur cet onglet !";
            return $this->renderer->render('admin/admin_home', compact('error'));
        }
    }

    public function validateData(array $data) : array
    {
        if (($_GET['modify'] ?? "")=="card" || ($_GET['action'] ?? "")=="create"){
                $logo = $data['card_logo'];
                $image = $data['card_image'];
                unset($data['card_logo']);
                unset($data['card_image']);
                $images = json_encode(['logo' => $logo,'card' => $image]);
                $data['card_images']=$images;
            return $data;
        }
        else {
            $data = $_POST;
            return $data;
        }
    }

    public function management()
    {
        if ($_SERVER['REQUEST_METHOD'] == "POST" ){
                $data = $_POST;
                $data = self::validateData($data);
            if (isset($_GET['modify'])){
                if ($_GET['modify']=="card"){
                    var_dump("ça passe ici");
                    $this->card->modifyCard($data);
                    header('Location:?page=admin');
                }
                else {
                    $this->user->modifyUser($data);
                    header('Location:?page=admin');
                }
            }
            else {
                $this->card->createCard($data);
                header('Location:?page=admin');
            }
        }
    }
}