<?php

declare(strict_types=1);

namespace App\models;

use PDO;
use PDOException;
use Exception;

class UserModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function createUser(array $data): void
    {
        try {
            $data['user_password'] = password_hash($data['user_password'], PASSWORD_DEFAULT);
            var_dump($data);
            $sql = "INSERT INTO user (user_username, user_email, user_password) VALUES (:user_username, :user_email, :user_password)";
            $userStmt = $this->pdo->prepare($sql);
            $userStmt->execute($data);
        } catch (PDOException $e) {
            var_dump($e);
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage());
        }
    }

    public function getUsers(): array
    {
        try {
            $sql = "SELECT * FROM user";
            $usersStmt = $this->pdo->prepare($sql);
            $usersStmt->execute();
            $users = $usersStmt->fetchAll();
            return $users;
        } catch (PDOException $e) {
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage());
        }
    }

    public function getUserById(int $id): ?array
    {
        try {
            $sql = "SELECT * FROM user WHERE user_id = :id";
            $userStmt = $this->pdo->prepare($sql);
            $userStmt->bindValue(":id",$id);
            $userStmt->execute();
            $user = $userStmt->fetch();
            return $user; 
        } catch (PDOException $e) {
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage());
        }
    }

    public function getUserByEmail(string $email) : array
    {
        try {
            $sql = "SELECT * FROM user WHERE user_email = :email";
            $userStmt = $this->pdo->prepare($sql);
            $userStmt->bindValue(":email",$email);
            $userStmt->execute();
            $user = $userStmt->fetch();
            return $user;    
        } catch (PDOException $e) {
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage());
        }

    }

    public function modifyUser(array $data): void
    {
        try {
            $sql = "UPDATE user SET user_username = :user_username, user_email = :user_email, user_role = :user_role WHERE user_id = :user_id";
            $userStmt = $this->pdo->prepare($sql);
            $userStmt->execute($data);
        } catch (PDOException $e) {
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage());
        }
    }

    public function deleteUser(int $id): void
    {
        try {
           $sql = "DELETE FROM user WHERE user_id = :id";
           $userStmt = $this->pdo->prepare($sql);
           $userStmt->bindValue(":id",$id);
           $userStmt->execute();
        } catch (PDOException $e) {
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage());
        }
    }
}
