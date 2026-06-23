<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Post.php';

class UserController
{
    private User $userModel;
    private Post $postModel;

    public function __construct()
    {
        $this->userModel = new User();
        $this->postModel = new Post();
    }

    public static function h(?string $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }

    public static function generateCsrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public static function validateCsrfToken(?string $token): bool
    {
        if (empty($_SESSION['csrf_token']) || empty($token)) {
            return false;
        }

        return hash_equals($_SESSION['csrf_token'], $token);
    }

    private function requireLogin(): void
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }
    }

    public function register(): void
    {
        $error = '';
        $csrfToken = self::generateCsrfToken();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!self::validateCsrfToken($_POST['csrf_token'] ?? null)) {
                $error = '不正なリクエストです。';
            } else {
                $email = trim($_POST['email'] ?? '');
                $password = $_POST['password'] ?? '';

                if ($email === '' || $password === '') {
                    $error = 'メールアドレスとパスワードを入力してください。';
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $error = 'メールアドレスの形式が正しくありません。';
                } elseif (strlen($password) < 8) {
                    $error = 'パスワードは8文字以上で入力してください。';
                } elseif ($this->userModel->findByEmail($email)) {
                    $error = 'このメールアドレスはすでに登録されています。';
                } else {
                    $this->userModel->create($email, $password);
                    header('Location: index.php?action=login&registered=1');
                    exit;
                }
            }
        }

        require __DIR__ . '/../views/user/register.php';
    }

    public function login(): void
    {
        $error = '';
        $csrfToken = self::generateCsrfToken();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!self::validateCsrfToken($_POST['csrf_token'] ?? null)) {
                $error = '不正なリクエストです。';
            } else {
                $email = trim($_POST['email'] ?? '');
                $password = $_POST['password'] ?? '';
                $user = $this->userModel->findByEmail($email);

                if ($user && password_verify($password, $user['password'])) {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = (int)$user['id'];
                    $_SESSION['email'] = $user['email'];

                    header('Location: index.php?action=mypage');
                    exit;
                }

                $error = 'メールアドレスまたはパスワードが正しくありません。';
            }
        }

        require __DIR__ . '/../views/user/login.php';
    }

    public function mypage(): void
    {
        $this->requireLogin();

        $user = $this->userModel->findById((int)$_SESSION['user_id']);
        if (!$user) {
            $_SESSION = [];
            session_destroy();
            header('Location: index.php?action=login');
            exit;
        }

        /**
         * mypageに自分の投稿一覧といいね数を表示する。
         */
        $myPosts = $this->postModel->findByUserIdWithLikeCount((int)$_SESSION['user_id']);

        require __DIR__ . '/../views/mypage.php';
    }

    public function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        header('Location: index.php?action=login');
        exit;
    }
}
?>
