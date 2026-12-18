<?php

declare(strict_types=1);

namespace App\models;

use PDO;
use PDOException;
use Exception;

class BoosterModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getBoosters(): array
    {
        try {
            $sql = "SELECT booster_code, booster_name, booster_image FROM booster";
            $boostersStmt = $this->pdo->prepare($sql);
            $boostersStmt->execute();
            $boosters = $boostersStmt->fetchAll();
            return $boosters;
        } catch (PDOException $e) {
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage());
        }
    }

    public function getBoosterByCode(string $booster_code): ?array
    {
        try {
            $sql = "SELECT booster_name, booster_image FROM booster WHERE booster_code = :code";
            $boosterStmt = $this->pdo->prepare($sql);
            $boosterStmt->bindValue(":code", $booster_code);
            $boosterStmt->execute();
            $booster = $boosterStmt->fetch();
            return $booster;
        } catch (PDOException $e) {
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage());
        }
    }
}
