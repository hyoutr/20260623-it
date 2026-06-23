<?php
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title><?= UserController::h($pageTitle ?? '掲示板システム') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            background: #f6f1eb;
            color: #3e3a37;
            font-family: "Yu Gothic", "Noto Sans JP", sans-serif;
        }
        header {
            background: #fff;
            border-bottom: 1px solid #ddd6cf;
            padding: 14px 24px;
        }
        nav {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
            align-items: center;
        }
        nav a {
            color: #3e3a37;
            text-decoration: none;
            border: 1px solid #ddd6cf;
            border-radius: 999px;
            padding: 8px 14px;
            background: #fbf8f4;
        }
        nav a:hover, button:hover, .btn:hover {
            background: #a8b5a2;
        }
        .page {
            width: min(920px, 92%);
            margin: 36px auto;
        }
        .card {
            background: #fff;
            border: 1px solid #ddd6cf;
            border-radius: 18px;
            padding: 28px;
            box-shadow: 0 18px 40px rgba(62, 58, 55, .08);
            margin-bottom: 20px;
        }
        h1, h2 {
            margin-top: 0;
            font-weight: 500;
            letter-spacing: .06em;
        }
        label {
            display: block;
            margin-top: 16px;
            color: #8b7d70;
            font-size: 14px;
        }
        input, textarea {
            width: 100%;
            box-sizing: border-box;
            margin-top: 6px;
            padding: 12px;
            border: 1px solid #ddd6cf;
            border-radius: 10px;
            font: inherit;
        }
        textarea {
            min-height: 160px;
            resize: vertical;
        }
        button, .btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 999px;
            border: 1px solid #3e3a37;
            background: #fbf8f4;
            color: #3e3a37;
            text-decoration: none;
            cursor: pointer;
            font: inherit;
        }
        .error {
            padding: 12px;
            border-radius: 10px;
            background: #f7e7e4;
            border: 1px solid #e2b6af;
            color: #8d3f37;
        }
        .notice {
            padding: 12px;
            border-radius: 10px;
            background: #fdfbf7;
            border: 1px dashed #ddd6cf;
            color: #8b7d70;
        }
        .meta {
            color: #8b7d70;
            line-height: 1.8;
            font-size: 14px;
        }
        .post-body {
            white-space: pre-wrap;
            line-height: 1.8;
        }
        .post-image {
            max-width: 100%;
            max-height: 420px;
            display: block;
            margin: 16px 0;
            border-radius: 14px;
            border: 1px solid #ddd6cf;
            object-fit: contain;
            background: #fbf8f4;
        }
        .actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 14px;
            align-items: center;
        }
        .inline-form {
            display: inline;
        }
        .like-button.liked {
            background: #cdb7d6;
        }

        table.my-post-table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }
        .my-post-table th,
        .my-post-table td {
            border-bottom: 1px solid #ddd6cf;
            padding: 12px;
            text-align: left;
            vertical-align: top;
        }
        .my-post-table th {
            background: #fbf8f4;
            color: #8b7d70;
            font-weight: 500;
        }
        .thumb {
            width: 86px;
            max-height: 64px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #ddd6cf;
        }

    </style>
</head>
<body>
<header>
    <nav>
        <a href="index.php?action=post_index">掲示板</a>
        <?php if (!empty($_SESSION['user_id'])): ?>
            <a href="index.php?action=mypage">マイページ</a>
            <a href="index.php?action=post_create">新規投稿</a>
            <a href="index.php?action=logout">ログアウト</a>
        <?php else: ?>
            <a href="index.php?action=login">ログイン</a>
            <a href="index.php?action=register">新規登録</a>
        <?php endif; ?>
    </nav>
</header>
