<?php
require_once __DIR__ . '/../../app/bootstrap.php';

use App\Core\Database;

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'Invalid CSRF token';
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $stmt = Database::connection()->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user;
            header('Location: index.php');
            exit;
        }
        $error = 'Invalid credentials';
    }
}
?>
<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet"></head>
<body class="bg-light"><div class="container py-5"><div class="row justify-content-center"><div class="col-md-4"><div class="card"><div class="card-body"><h4>Admin Login</h4>
<?php if($error):?><div class="alert alert-danger"><?=e($error)?></div><?php endif;?>
<form method="post"><input type="hidden" name="csrf_token" value="<?=csrf_token()?>"><input class="form-control mb-2" name="email" placeholder="Email"><input class="form-control mb-2" type="password" name="password" placeholder="Password"><button class="btn btn-primary w-100">Login</button></form>
</div></div></div></div></div></body></html>
