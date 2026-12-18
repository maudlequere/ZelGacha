<?php

declare(strict_types=1);

namespace App\controllers;

use App\models\BoosterModel;
use App\models\CardModel;
use App\utils\ViewRenderer;

class BoosterController
{
    private BoosterModel $booster;
    private CardModel $card;
    private ViewRenderer $renderer;

    public function __construct(BoosterModel $booster, CardModel $card, ViewRenderer $renderer)
    {
        $this->booster = $booster;
        $this->card = $card;
        $this->renderer = $renderer;
    }

    public function index(): string
    {
        $data['boosters'] = $this->booster->getBoosters();
        $data['cards'] = $this->card->getCards();
        return $this->renderer->render('home', ['data' => $data]);
    }

    public function boosters(): string
    {
        $data = $this->booster->getBoosters();
        return $this->renderer->render('booster/boosters',['data' => $data]);
    }

    public function openBooster() : string 
    {
        $data['booster'] = $this->booster->getBoosterbyCode($_GET['booster']);

        if ($_SERVER['REQUEST_METHOD']=='POST'){
            $cards=$this->card->getCardsByBooster($_GET['booster']);
            if(empty($cards)){
                header('Location:?page=booster');
            }
            else {
                $data['cards'] = $this->card->openBooster($cards,5); 
                $_SESSION['token'] = $data['cards'];              
            }
        }
        return $this->renderer->render('booster/booster_open',['data' => $data]);
    } 
}
