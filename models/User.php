<?php
require_once __DIR__ . '/../config/database.php';

class User
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function findByEmail(string $email): array|false
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, email, password, created_at FROM users WHERE email = :email LIMIT 1'
        );
        $stmt->execute([':email' => $email]);
        return $stmt->fetch();
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, email, created_at FROM users WHERE id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function create(string $email, string $password): bool
    {
        /**
         * password_hash() で平文パスワードを保存しない。
         * 認証情報を雑に保存するのは、セキュリティではなく願掛けです。
         */
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->pdo->prepare(
            'INSERT INTO users (email, password) VALUES (:email, :password)'
        );

        return $stmt->execute([
            ':email' => $email,
            ':password' => $passwordHash
        ]);
    }
}
?>
