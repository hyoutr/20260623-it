<?php
$pageTitle = 'マイページ';
require __DIR__ . '/layout/header.php';
?>

<main class="page">
    <section class="card">
        <h1>マイページ</h1>

        <p class="notice">
            ログイン中：<?= UserController::h($user['email'] ?? '') ?>
        </p>

        <p class="meta">
            自分の投稿一覧と、それぞれのいいね数を確認できます。
            編集ボタンから自分の投稿編集画面へ移動できます。
        </p>

        <a class="btn" href="index.php?action=post_index">掲示板を見る</a>
        <a class="btn" href="index.php?action=post_create">新規投稿</a>
    </section>

    <section class="card">
        <h2>自分の投稿一覧</h2>

        <?php if (empty($myPosts)): ?>
            <p class="meta">まだ自分の投稿がありません。</p>
        <?php else: ?>
            <table class="my-post-table">
                <thead>
                    <tr>
                        <th>画像</th>
                        <th>タイトル</th>
                        <th>いいね数</th>
                        <th>登録日</th>
                        <th>修正日</th>
                        <th>編集</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($myPosts as $post): ?>
                        <tr>
                            <td>
                                <?php if (!empty($post['image_path'])): ?>
                                    <img
                                        class="thumb"
                                        src="<?= UserController::h($post['image_path']) ?>"
                                        alt="投稿画像"
                                        style="width:120px; max-height:90px; object-fit:cover; border-radius:8px;"
                                    >
                                <?php else: ?>
                                    <span class="meta">画像なし</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?= UserController::h($post['title']) ?>
                            </td>

                            <td>
                                <?= UserController::h((string)$post['like_count']) ?>
                            </td>

                            <td>
                                <?= UserController::h($post['created_at']) ?>
                            </td>

                            <td>
                                <?= UserController::h($post['updated_at']) ?>
                            </td>

                            <td>
                                <a
                                    class="btn"
                                    href="index.php?action=post_edit&id=<?= UserController::h((string)$post['id']) ?>"
                                >
                                    編集
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>
</main>

</body>
</html>