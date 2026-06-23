<?php
require_once __DIR__ . '/../config/database.php';

class Post
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function all(?int $loginUserId = null): array
    {
        $sql = '
            SELECT
                posts.id,
                posts.user_id,
                posts.title,
                posts.body,
                posts.image_path,
                posts.delete_flag,
                posts.created_at,
                posts.updated_at,
                users.email,
                COUNT(post_likes.id) AS like_count,
                MAX(CASE WHEN post_likes.user_id = :login_user_id THEN 1 ELSE 0 END) AS liked_by_me
            FROM posts
            INNER JOIN users ON posts.user_id = users.id
            LEFT JOIN post_likes ON posts.id = post_likes.post_id
            WHERE posts.delete_flag = 0
            GROUP BY
                posts.id,
                posts.user_id,
                posts.title,
                posts.body,
                posts.image_path,
                posts.delete_flag,
                posts.created_at,
                posts.updated_at,
                users.email
            ORDER BY posts.created_at DESC
        ';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':login_user_id' => $loginUserId ?? 0
        ]);

        return $stmt->fetchAll();
    }

    /**
     * mypage用：
     * ログインユーザー本人の投稿一覧と、各投稿のいいね数を取得します。
     *
     * WHERE posts.user_id = :user_id を指定することで、
     * 他人の投稿がmypageに表示されないようにしています。
     * これは不適切なアクセス制御への対策です。
     */
    public function findByUserIdWithLikeCount(int $userId): array
    {
        $sql = '
            SELECT
                posts.id,
                posts.title,
                posts.body,
                posts.image_path,
                posts.created_at,
                posts.updated_at,
                COUNT(post_likes.id) AS like_count
            FROM posts
            LEFT JOIN post_likes ON posts.id = post_likes.post_id
            WHERE posts.user_id = :user_id
              AND posts.delete_flag = 0
            GROUP BY
                posts.id,
                posts.title,
                posts.body,
                posts.image_path,
                posts.created_at,
                posts.updated_at
            ORDER BY posts.created_at DESC
        ';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':user_id' => $userId
        ]);

        return $stmt->fetchAll();
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->pdo->prepare(
            'SELECT posts.*, users.email
             FROM posts
             INNER JOIN users ON posts.user_id = users.id
             WHERE posts.id = :id AND posts.delete_flag = 0
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function create(int $userId, string $title, string $body, ?string $imagePath): bool
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO posts (user_id, title, body, image_path)
             VALUES (:user_id, :title, :body, :image_path)'
        );

        return $stmt->execute([
            ':user_id' => $userId,
            ':title' => $title,
            ':body' => $body,
            ':image_path' => $imagePath
        ]);
    }

    public function update(int $postId, int $userId, string $title, string $body, ?string $imagePath, bool $replaceImage): bool
    {
        if ($replaceImage) {
            $sql = 'UPDATE posts
                    SET title = :title, body = :body, image_path = :image_path
                    WHERE id = :id AND user_id = :user_id AND delete_flag = 0';
            $params = [
                ':title' => $title,
                ':body' => $body,
                ':image_path' => $imagePath,
                ':id' => $postId,
                ':user_id' => $userId
            ];
        } else {
            $sql = 'UPDATE posts
                    SET title = :title, body = :body
                    WHERE id = :id AND user_id = :user_id AND delete_flag = 0';
            $params = [
                ':title' => $title,
                ':body' => $body,
                ':id' => $postId,
                ':user_id' => $userId
            ];
        }

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    public function logicalDelete(int $postId, int $userId): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE posts
             SET delete_flag = 1
             WHERE id = :id AND user_id = :user_id'
        );

        return $stmt->execute([
            ':id' => $postId,
            ':user_id' => $userId
        ]);
    }

    public function toggleLike(int $postId, int $userId): array
    {
        $this->pdo->beginTransaction();

        try {
            $postStmt = $this->pdo->prepare(
                'SELECT id FROM posts WHERE id = :id AND delete_flag = 0 LIMIT 1'
            );
            $postStmt->execute([':id' => $postId]);

            if (!$postStmt->fetch()) {
                $this->pdo->rollBack();
                return [
                    'success' => false,
                    'message' => '投稿が見つかりません。',
                    'liked' => false,
                    'count' => 0
                ];
            }

            $checkStmt = $this->pdo->prepare(
                'SELECT id FROM post_likes
                 WHERE post_id = :post_id AND user_id = :user_id
                 LIMIT 1'
            );
            $checkStmt->execute([
                ':post_id' => $postId,
                ':user_id' => $userId
            ]);

            if ($row = $checkStmt->fetch()) {
                $deleteStmt = $this->pdo->prepare(
                    'DELETE FROM post_likes WHERE id = :id'
                );
                $deleteStmt->execute([':id' => $row['id']]);
                $liked = false;
            } else {
                $insertStmt = $this->pdo->prepare(
                    'INSERT INTO post_likes (post_id, user_id)
                     VALUES (:post_id, :user_id)'
                );
                $insertStmt->execute([
                    ':post_id' => $postId,
                    ':user_id' => $userId
                ]);
                $liked = true;
            }

            $countStmt = $this->pdo->prepare(
                'SELECT COUNT(*) AS like_count
                 FROM post_likes
                 WHERE post_id = :post_id'
            );
            $countStmt->execute([':post_id' => $postId]);
            $count = (int)$countStmt->fetch()['like_count'];

            $this->pdo->commit();

            return [
                'success' => true,
                'liked' => $liked,
                'count' => $count
            ];
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }
}
?>
