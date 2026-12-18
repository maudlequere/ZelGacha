<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../vendor/autoload.php';

use App\utils\Database;
use App\utils\ViewRenderer;
use App\models\UserModel;
use App\models\CardModel;
use App\models\BoosterModel;
use App\models\CollectionModel;
use App\controllers\UserController;
use App\controllers\AdminController;
use App\controllers\CardController;
use App\controllers\BoosterController;
use App\controllers\CollectionController;
// use Exception;

try {
    $pdo = Database::getInstance()->getConnection();
    $renderer = new ViewRenderer();
    $userModel = new UserModel($pdo);
    $cardModel = new CardModel($pdo);
    $boosterModel = new BoosterModel($pdo);
    $collectionModel = new CollectionModel($pdo);
    $userController = new UserController($userModel, $renderer);
    $adminController = new AdminController($userModel,$cardModel,$renderer);
    $cardController = new CardController($cardModel, $renderer);
    $boosterController = new BoosterController($boosterModel, $cardModel, $renderer);
    $collectionController = new CollectionController($collectionModel, $cardModel,$renderer);

    $page = $_GET['page'] ?? 'accueil';

    echo match ($page) {
        'accueil' => $boosterController->index(),
        'wiki' => $cardController->wiki(),
        'connexion' => $userController->login(),
        'creation' => $userController->create(),
        'deconnexion' => $userController->disconnection(),
        'collection' => $collectionController->collection(),
        'booster' => $boosterController->boosters(),
        'ouvrir' => $boosterController->openBooster(),
        'admin' => $adminController->admin(),
        'gestion' => $adminController->management(),
        default => '<h1>404 - Page introuvable</h1>',
    };
} catch (Exception $e) {
    http_response_code(500);
    echo 'Erreur critique du serveur.';
}
