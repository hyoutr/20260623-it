<?php
$pageTitle = '掲示板';
require __DIR__ . '/../layout/header.php';
?>
<main class="page">
    <section class="card">
        <h1>掲示板</h1>
        <p class="meta">投稿一覧は未ログインでも閲覧できます。投稿・画像追加・いいね・編集・削除はログインが必要です。</p>
        <?php if (!empty($_SESSION['user_id'])): ?>
            <a class="btn" href="index.php?action=post_create">新規投稿</a>
        <?php endif; ?>
    </section>

    <?php if (empty($posts)): ?>
        <section class="card">
            <p class="meta">まだ投稿がありません。静かすぎる掲示板、もはや掲示板というより壁です。</p>
        </section>
    <?php endif; ?>

    <?php foreach ($posts as $post): ?>
        <article class="card">
            <h2><?= UserController::h($post['title']) ?></h2>
            <p class="meta">
                投稿者：<?= UserController::h($post['email']) ?><br>
                登録日：<?= UserController::h($post['created_at']) ?><br>
                修正日：<?= UserController::h($post['updated_at']) ?>
            </p>

            <?php if (!empty($post['image_path'])): ?>
                <img
                    class="post-image"
                    src="<?= UserController::h($post['image_path']) ?>"
                    alt="投稿画像"
                >
            <?php endif; ?>

            <div class="post-body"><?= nl2br(UserController::h($post['body'])) ?></div>

            <div class="actions">
                <?php if (!empty($_SESSION['user_id'])): ?>
                    <button
                        type="button"
                        class="like-button <?= ((int)$post['liked_by_me'] === 1) ? 'liked' : '' ?>"
                        data-post-id="<?= UserController::h((string)$post['id']) ?>"
                        data-csrf-token="<?= UserController::h($csrfToken) ?>"
                    >
                        いいね
                        <span class="like-count"><?= UserController::h((string)$post['like_count']) ?></span>
                    </button>
                <?php else: ?>
                    <span class="meta">いいね数：<?= UserController::h((string)$post['like_count']) ?></span>
                <?php endif; ?>

                <?php if (!empty($_SESSION['user_id']) && (int)$post['user_id'] === (int)$_SESSION['user_id']): ?>
                    <a class="btn" href="index.php?action=post_edit&id=<?= UserController::h((string)$post['id']) ?>">編集</a>
                    <form method="post" action="index.php?action=post_delete" class="inline-form" onsubmit="return confirm('削除しますか？');">
                        <input type="hidden" name="csrf_token" value="<?= UserController::h($csrfToken) ?>">
                        <input type="hidden" name="id" value="<?= UserController::h((string)$post['id']) ?>">
                        <button type="submit">削除</button>
                    </form>
                <?php endif; ?>
            </div>
        </article>
    <?php endforeach; ?>
</main>
<script src="assets/js/like.js"></script>
</body>
</html>
