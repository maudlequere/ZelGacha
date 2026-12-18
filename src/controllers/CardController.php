<?php

declare(strict_types=1);

namespace App\controllers;

use App\models\CardModel;
use App\utils\ViewRenderer;

class CardController
{
    private CardModel $card;
    private ViewRenderer $renderer;

    public function __construct(CardModel $card, ViewRenderer $renderer)
    {
        $this->card = $card;
        $this->renderer = $renderer;
    }

    public function wiki(): string
    {
        $data = $this->card->getCards();
        return $this->renderer->render('card/card_list', ['data' => $data]);
    }
}
