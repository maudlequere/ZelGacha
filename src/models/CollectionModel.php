<?php

declare(strict_types=1);

namespace App\models;

use PDO;
use PDOException;
use Exception;

class CollectionModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function createCollection(int $id, string $data): void
    {
        try {
            $sql = "INSERT INTO collection(collect_card_list, user_id) VALUES (:cards, :user_id)";
            $collectionStmt = $this->pdo->prepare($sql);
            $collectionStmt->bindValue(":cards", $data);
            $collectionStmt->bindValue(":user_id",$id);
            $collectionStmt->execute();
        } catch (PDOException $e) {
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage());
        }
    }

    public function getCollectionByUser(int $user_id): array| bool
    {
        try {
            $sql = "SELECT collect_card_list FROM collection WHERE user_id = :user_id";
            $collectionStmt = $this->pdo->prepare($sql);
            $collectionStmt->bindValue(":user_id", $user_id);
            $collectionStmt->execute();
            $collection = $collectionStmt->fetch();
            return $collection;
        } catch (PDOException $e) {
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage());
        }
    }

    public function modifyCollection(int $id,string $data): void
    {
        try {
            $sql = "UPDATE collection SET collect_card_list = :cards WHERE user_id = :user_id";
            $collectionStmt = $this->pdo->prepare($sql);
            $collectionStmt->bindValue(":cards",$data);
            $collectionStmt->bindValue(":user_id",$id);
            $collectionStmt->execute();
        } catch (PDOException $e) {
            var_dump($e);
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage());
        }
    }

    public function cardList(array $collection, array $cards) : array
    {
        $collection = json_decode($collection['collect_card_list'] ?? '[]',true) ?: [];
        foreach ($cards as $card) {
            $id = intval($card['card_id']);
            $copy = false;

            foreach($collection as &$data){
                if (intval($data['card_id'])==$id){
                    $data['nb_copy'] = $data['nb_copy'] + 1;
                    $copy = true;
                }
                unset($data);
            }
            if (!$copy) {
                $collection[] = [
                    'card_id' => intval($id),
                    'nb_copy' => 1
                ];
            }
        }
        return $collection;
    }
}
