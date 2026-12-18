<?php

declare(strict_types=1);

namespace App\controllers;

use App\models\CollectionModel;
use App\models\CardModel;
use App\utils\ViewRenderer;

class CollectionController
{
    private CollectionModel $collection;
    private CardModel $card;
    private ViewRenderer $renderer;

    public function __construct(CollectionModel $collection, CardModel $card, ViewRenderer $renderer)
    {
        $this->collection = $collection;
        $this->card = $card;
        $this->renderer = $renderer;
    }

    public function collection(): string
    {   
        if (($_GET['draw'] ?? "")=="true"){
                $data = $_SESSION['token'];
                $collection = $this->collection->getCollectionByUser($_SESSION['user_id']) ?: [];
                if (!$collection){
                    $collection = [];
                }
                $data = $this->collection->cardList($collection,$data);
                $data = json_encode($data);
                if ($collection != []){
                    $this->collection->modifyCollection($_SESSION['user_id'],$data);
                }
                else {
                    $this->collection->createCollection($_SESSION['user_id'],$data);
                } 
                $_SESSION['token'] = [];
                var_dump($_GET['replay']);
                if(($_GET['replay'] ?? "")=="true"){
                    header('Location:?page=booster');
                }
                else{
                    header('Location:?page=collection');
                }
        }
        if (isset($_SESSION['user_id'])){
            $data = [];
            $collection = $this->collection->getCollectionByUser($_SESSION['user_id']);
            if ($collection){
            $collection = json_decode($collection['collect_card_list']);
                foreach ($collection as $card){
                    $nb_copy = $card->nb_copy;
                    $getCard = $this->card->getCard($card->card_id);
                    $data[] = ["card"=>$getCard,"nb_copy"=>$nb_copy];  
                }
                usort($data, function($a, $b) {
                    return $a['card']['card_number'] <=> $b['card']['card_number'];
                });                
            }
            return $this->renderer->render('collection', ['data' => $data]);
        }
        return $this->renderer->render('collection',['data' => []]);
    }
}
