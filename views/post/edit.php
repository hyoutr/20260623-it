<?php
$pageTitle = '投稿編集';
require __DIR__ . '/../layout/header.php';
?>
<main class="page">
    <section class="card">
        <h1>投稿編集</h1>

        <?php if (!empty($error)): ?>
            <p class="error"><?= UserController::h($error) ?></p>
        <?php endif; ?>

        <?php if (!empty($post['image_path'])): ?>
            <p class="meta">現在の画像：</p>
            <img class="post-image" src="<?= UserController::h($post['image_path']) ?>" alt="現在の投稿画像">
        <?php endif; ?>

        <form method="post" action="index.php?action=post_update" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= UserController::h($csrfToken) ?>">
            <input type="hidden" name="id" value="<?= UserController::h((string)$post['id']) ?>">

            <label for="title">タイトル</label>
            <input
                type="text"
                id="title"
                name="title"
                required
                maxlength="255"
                value="<?= UserController::h($post['title']) ?>"
            >

            <label for="body">本文</label>
            <textarea id="body" name="body" required><?= UserController::h($post['body']) ?></textarea>

            <label for="image">画像を変更（選択しなければ現在の画像を維持）</label>
            <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/gif,image/webp">

            <p>
                <button type="submit">更新する</button>
                <a class="btn" href="index.php?action=post_index">戻る</a>
            </p>
        </form>
    </section>
</main>
</body>
</html>
