<?php

declare(strict_types=1);

namespace App\models;

use PDO;
use PDOException;
use Exception;

class CardModel
{
    private PDO $pdo;
    private const chances = 
    [
        'divine' => 2,
        'legendaire' => 5,
        'commune' => 93
    ];


    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function createCard(array $data): void
    {
        try {
            $sql = "INSERT INTO card(card_name,card_point,card_images,card_description,card_game_name,card_number,card_rarity,booster_code,card_type) VALUES
            ( :card_name, :card_point, :card_images, :card_description, :card_game_name, :card_number, :card_rarity, :booster_code, :card_type)";
            $cardStmt = $this->pdo->prepare($sql);
            $cardStmt->execute($data);
        } catch (PDOException $e) {
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage());
        }
    }

    public function getCards(): array
    {
        try {
          $sql = "SELECT card_id, card_name, card_point, card_images, card_description, card_game_name, card_number, card_rarity, booster_code, card_type FROM card";
          $cardsStmt = $this->pdo->prepare($sql);
          $cardsStmt->execute();
          $cards = $cardsStmt->fetchAll();
          return $cards;
        } catch (PDOException $e) {
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage());
        }
    }

    public function getCard(int $id): ?array
    {
        try {
          $sql = "SELECT card_name, card_point, card_images, card_description, card_game_name, card_number, booster_code, card_rarity, booster_code, card_type FROM card WHERE card_id = :id";
          $cardStmt = $this->pdo->prepare($sql);
          $cardStmt->bindValue(":id",$id);
          $cardStmt->execute();
          $card = $cardStmt->fetch();
          return $card;
        } catch (PDOException $e) {
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage());
        }
    }

    public function getCardsByBooster(string $booster_code): ?array
    {
        try {
            $sql = "SELECT card_id, card_name, card_point, card_images, card_description, card_game_name, card_number, booster_code, card_rarity, booster_code, card_type FROM card INNER JOIN booster USING (booster_code) WHERE booster_code = :code";
            $cardsStmt = $this->pdo->prepare($sql);
            $cardsStmt->bindValue(":code",$booster_code);
            $cardsStmt->execute();
            $cards = $cardsStmt->fetchAll();
            return $cards;
        } catch (PDOException $e) {
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage());
        }
    }

    public function modifyCard(array $data): void
    {
        try {
            $sql = "UPDATE card SET card_name = :card_name, card_point = :card_point, card_images = :card_images, card_description = :card_description, card_game_name = :card_game_name, card_number = :card_number, card_rarity = :card_rarity, booster_code = :booster_code, card_type = :card_type WHERE card_id = :card_id";
            $cardStmt = $this->pdo->prepare($sql);
            $cardStmt->execute($data);
        } catch (PDOException $e) {
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage());
        }
    }

    public function deleteCard(int $id): void
    {
        try {
           $sql = "DELETE FROM card WHERE card_id = :id";
           $cardStmt = $this->pdo->prepare($sql);
           $cardStmt->bindValue(":id",$id);
           $cardStmt->execute();
        } catch (PDOException $e) {
            var_dump($e);
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage());
        }
    }

    public function sortCardsRarity(array $cards)
    {
        $data = [
            'divine'     => [],
            'legendaire' => [],
            'commune'    => [],
        ];

        foreach($cards as $card){
            $rarity = $card['card_rarity'];
            $data[$rarity][] = $card;
        }

        return $data;
    }

    public function randomRarity(): string
    {
        $roll  = random_int(1, 100);
        $cumul = 0;

        foreach (self::chances as $rarity => $percent) {
            $cumul = $cumul + $percent;
            if ($roll <= $cumul) {
                return $rarity;
            }
        }
        return 'commune';
    }

    public function drawCard(array $cards) 
    {
        $pool = $cards[$this->randomRarity()];

        if (empty($pool)) {
            $pool = $cards['commune'];
        }
        return $pool[array_rand($pool)];
    }

    public function openBooster(array $cards, int $size = 5): array
    {   
        $cardsByRarity = $this->sortCardsRarity($cards);

        $booster = [];
        for ($draw = 0; $draw < $size; $draw = $draw + 1) {
            $booster[] = $this->drawCard($cardsByRarity);
        }

        return $booster;
    }
}
