<?php
ini_set('session.use_strict_mode', '1');
ini_set('session.cookie_httponly', '1');

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

require_once __DIR__ . '/controllers/UserController.php';
require_once __DIR__ . '/controllers/PostController.php';

$userController = new UserController();
$postController = new PostController();

$action = $_GET['action'] ?? 'post_index';

switch ($action) {
    case 'register':
        $userController->register();
        break;

    case 'login':
        $userController->login();
        break;

    case 'logout':
        $userController->logout();
        break;

    case 'mypage':
        $userController->mypage();
        break;

    case 'post_index':
        $postController->index();
        break;

    case 'post_create':
        $postController->create();
        break;

    case 'post_store':
        $postController->store();
        break;

    case 'post_edit':
        $postController->edit();
        break;

    case 'post_update':
        $postController->update();
        break;

    case 'post_delete':
        $postController->delete();
        break;

    case 'post_like':
        $postController->like();
        break;

    default:
        header('Location: index.php?action=post_index');
        exit;
}
?>
