<?php
require_once __DIR__ . '/../models/Post.php';
require_once __DIR__ . '/UserController.php';

class PostController
{
    private Post $postModel;

    public function __construct()
    {
        $this->postModel = new Post();
    }

    private function requireLogin(): void
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }
    }

    /**
     * 画像アップロード処理です。
     *
     * 【重要】
     * - 拡張子だけを信用しません。
     * - finfo_file() でMIMEタイプを確認します。
     * - ファイル名は元の名前を使わず、ランダムな名前にします。
     * - uploads/posts/ にだけ保存します。
     */
    private function uploadImage(array $file): ?string
    {
        if (empty($file['name']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('画像アップロードに失敗しました。');
        }

        /**
         * 2MB制限。
         * 大きすぎるファイルを許可すると、サーバー容量を圧迫します。
         */
        $maxSize = 2 * 1024 * 1024;
        if ($file['size'] > $maxSize) {
            throw new RuntimeException('画像サイズは2MB以内にしてください。');
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp'
        ];

        if (!isset($allowed[$mimeType])) {
            throw new RuntimeException('アップロードできる画像は JPG / PNG / GIF / WebP のみです。');
        }

        $extension = $allowed[$mimeType];

        /**
         * 元ファイル名は使いません。
         * ファイル名に ../ などを混ぜられると危険なので、ランダム名にします。
         */
        $fileName = bin2hex(random_bytes(16)) . '.' . $extension;

        $uploadDir = __DIR__ . '/../uploads/posts/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $destination = $uploadDir . $fileName;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new RuntimeException('画像の保存に失敗しました。');
        }

        return 'uploads/posts/' . $fileName;
    }

    public function index(): void
    {
        $loginUserId = $_SESSION['user_id'] ?? null;
        $posts = $this->postModel->all($loginUserId ? (int)$loginUserId : null);
        $csrfToken = UserController::generateCsrfToken();

        require __DIR__ . '/../views/post/index.php';
    }

    public function create(): void
    {
        $this->requireLogin();

        $error = '';
        $csrfToken = UserController::generateCsrfToken();

        require __DIR__ . '/../views/post/create.php';
    }

    public function store(): void
    {
        $this->requireLogin();

        $error = '';
        $csrfToken = UserController::generateCsrfToken();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!UserController::validateCsrfToken($_POST['csrf_token'] ?? null)) {
                $error = '不正なリクエストです。';
            } else {
                $title = trim($_POST['title'] ?? '');
                $body = trim($_POST['body'] ?? '');

                if ($title === '' || $body === '') {
                    $error = 'タイトルと本文を入力してください。';
                } else {
                    try {
                        $imagePath = $this->uploadImage($_FILES['image'] ?? []);
                        $this->postModel->create((int)$_SESSION['user_id'], $title, $body, $imagePath);

                        header('Location: index.php?action=post_index');
                        exit;
                    } catch (RuntimeException $e) {
                        $error = $e->getMessage();
                    }
                }
            }
        }

        require __DIR__ . '/../views/post/create.php';
    }

    public function edit(): void
    {
        $this->requireLogin();

        $postId = (int)($_GET['id'] ?? 0);
        $post = $this->postModel->findById($postId);

        if (!$post || (int)$post['user_id'] !== (int)$_SESSION['user_id']) {
            header('Location: index.php?action=post_index');
            exit;
        }

        $error = '';
        $csrfToken = UserController::generateCsrfToken();

        require __DIR__ . '/../views/post/edit.php';
    }

    public function update(): void
    {
        $this->requireLogin();

        $error = '';
        $csrfToken = UserController::generateCsrfToken();
        $postId = (int)($_POST['id'] ?? 0);
        $post = $this->postModel->findById($postId);

        if (!$post || (int)$post['user_id'] !== (int)$_SESSION['user_id']) {
            header('Location: index.php?action=post_index');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!UserController::validateCsrfToken($_POST['csrf_token'] ?? null)) {
                $error = '不正なリクエストです。';
            } else {
                $title = trim($_POST['title'] ?? '');
                $body = trim($_POST['body'] ?? '');

                if ($title === '' || $body === '') {
                    $error = 'タイトルと本文を入力してください。';
                } else {
                    try {
                        $replaceImage = false;
                        $imagePath = null;

                        if (!empty($_FILES['image']['name'])) {
                            $imagePath = $this->uploadImage($_FILES['image']);
                            $replaceImage = true;
                        }

                        $this->postModel->update(
                            $postId,
                            (int)$_SESSION['user_id'],
                            $title,
                            $body,
                            $imagePath,
                            $replaceImage
                        );

                        header('Location: index.php?action=post_index');
                        exit;
                    } catch (RuntimeException $e) {
                        $error = $e->getMessage();
                    }
                }
            }
        }

        require __DIR__ . '/../views/post/edit.php';
    }

    public function delete(): void
    {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
            UserController::validateCsrfToken($_POST['csrf_token'] ?? null)) {
            $postId = (int)($_POST['id'] ?? 0);

            if ($postId > 0) {
                $this->postModel->logicalDelete($postId, (int)$_SESSION['user_id']);
            }
        }

        header('Location: index.php?action=post_index');
        exit;
    }

    public function like(): void
    {
        $this->requireLogin();

        header('Content-Type: application/json; charset=UTF-8');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'POSTのみ有効です。']);
            exit;
        }

        if (!UserController::validateCsrfToken($_POST['csrf_token'] ?? null)) {
            echo json_encode(['success' => false, 'message' => 'CSRFトークンが不正です。']);
            exit;
        }

        $postId = (int)($_POST['post_id'] ?? 0);
        if ($postId <= 0) {
            echo json_encode(['success' => false, 'message' => '投稿IDが不正です。']);
            exit;
        }

        echo json_encode($this->postModel->toggleLike($postId, (int)$_SESSION['user_id']));
        exit;
    }
}
?>
