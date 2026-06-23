<?php
$pageTitle = 'ログイン';
require __DIR__ . '/../layout/header.php';
?>
<main class="page">
    <section class="card">
        <h1>ログイン</h1>
        <?php if (!empty($_GET['registered'])): ?>
            <p class="notice">登録が完了しました。ログインしてください。</p>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <p class="error"><?= UserController::h($error) ?></p>
        <?php endif; ?>
        <form method="post" action="index.php?action=login">
            <input type="hidden" name="csrf_token" value="<?= UserController::h($csrfToken) ?>">
            <label for="email">メールアドレス</label>
            <input type="email" id="email" name="email" required autocomplete="email">
            <label for="password">パスワード</label>
            <input type="password" id="password" name="password" required autocomplete="current-password">
            <p><button type="submit">ログイン</button></p>
        </form>
    </section>
</main>
</body>
</html>
