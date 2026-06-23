# 0260623 掲示板 + 画像投稿 + 非同期いいね + mypage自分投稿一覧

TODOなし。ログイン機能 + 掲示板機能 + 画像アップロード + 非同期いいね + mypage自分投稿一覧の完成版です。

## 配置場所

```txt
C:\xampp\itproject\0260623
```

または今使っているフォルダ名：

```txt
C:\xampp\itproject\20260623it
```

## アクセス

```txt
http://localhost/itproject/0260623/
```

または：

```txt
http://localhost/itproject/20260623it/
```

## DB

phpMyAdminで `schema.sql` を実行してください。

DB名：

```txt
it_20260623_db
```

## 追加済み機能

- 新規登録
- ログイン
- ログアウト
- 掲示板一覧
- 新規投稿
- 投稿画像アップロード
- 投稿編集
- 投稿画像変更
- 投稿論理削除
- いいねボタン
- fetch() による非同期通信
- mypage に自分の投稿一覧表示
- mypage に自分の投稿のいいね数表示
- mypage から自分投稿の編集画面へ移動

## 既存DBを使う場合

すでに `posts` テーブルがあり、`image_path` がない場合：

```sql
USE it_20260623_db;

ALTER TABLE posts
ADD COLUMN image_path VARCHAR(255)
DEFAULT NULL
COMMENT '投稿画像パス'
AFTER body;
```

`post_likes` テーブルがない場合：

```sql
USE it_20260623_db;

CREATE TABLE IF NOT EXISTS `post_likes` (
    `id` INT AUTO_INCREMENT PRIMARY KEY COMMENT 'いいねID',
    `post_id` INT NOT NULL COMMENT '投稿ID',
    `user_id` INT NOT NULL COMMENT 'いいねしたユーザーID',
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '登録日',
    UNIQUE KEY `unique_post_user` (`post_id`, `user_id`),
    FOREIGN KEY (`post_id`) REFERENCES `posts`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```
