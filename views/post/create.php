<?php
$pageTitle = '新規投稿';
require __DIR__ . '/../layout/header.php';
?>
<main class="page">
    <section class="card">
        <h1>新規投稿</h1>

        <?php if (!empty($error)): ?>
            <p class="error"><?= UserController::h($error) ?></p>
        <?php endif; ?>

        <form method="post" action="index.php?action=post_store" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= UserController::h($csrfToken) ?>">

            <label for="title">タイトル</label>
            <input type="text" id="title" name="title" required maxlength="255">

            <label for="body">本文</label>
            <textarea id="body" name="body" required></textarea>

            <label for="image">画像（JPG / PNG / GIF / WebP、2MB以内）</label>
            <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/gif,image/webp">

            <p>
                <button type="submit">投稿する</button>
                <a class="btn" href="index.php?action=post_index">戻る</a>
            </p>
        </form>
    </section>
</main>
</body>
</html>
