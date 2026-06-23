<?php
$pageTitle = '新規登録';
require __DIR__ . '/../layout/header.php';
?>
<main class="page">
    <section class="card">
        <h1>新規登録</h1>
        <?php if (!empty($error)): ?>
            <p class="error"><?= UserController::h($error) ?></p>
        <?php endif; ?>
        <form method="post" action="index.php?action=register">
            <input type="hidden" name="csrf_token" value="<?= UserController::h($csrfToken) ?>">
            <label for="email">メールアドレス</label>
            <input type="email" id="email" name="email" required autocomplete="email">
            <label for="password">パスワード</label>
            <input type="password" id="password" name="password" required minlength="8" autocomplete="new-password">
            <p><button type="submit">登録する</button></p>
        </form>
    </section>
</main>
</body>
</html>
