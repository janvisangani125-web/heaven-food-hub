<?php
require_once __DIR__ . '/../../frontend/includes/db_connect.php';
require_once __DIR__ . '/../../frontend/includes/session.php';

if (is_admin_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = clean_input($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, username, password FROM admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res && $admin = $res->fetch_assoc()) {
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['username'];
            set_flash('success', 'Admin logged in successfully.');
            header('Location: dashboard.php');
            exit;
        }
    }

    // Default demo check
    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['admin_id'] = 1;
        $_SESSION['admin_name'] = 'admin';
        set_flash('success', 'Admin logged in successfully (Demo Admin).');
        header('Location: dashboard.php');
        exit;
    }

    set_flash('danger', 'Invalid admin credentials.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login - Heaven Food Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../frontend/css/style.css">
</head>
<body class="bg-dark text-light d-flex align-items-center justify-content-center min-vh-100">

<div class="card bg-secondary text-white border-0 shadow-lg p-4" style="max-width: 400px; width: 100%;">
    <div class="text-center mb-4">
        <div class="p-3 bg-danger rounded-circle d-inline-flex justify-content-center align-items-center mb-2" style="width:50px; height:50px;">
            <i class="fas fa-lock fs-4 text-white"></i>
        </div>
        <h3 class="fw-bold text-white mb-1">Backend Admin</h3>
        <p class="text-light-50 fs-7">Heaven Food Hub Control Panel</p>
    </div>

    <?php display_flash(); ?>

    <form action="login.php" method="POST">
        <div class="mb-3">
            <label class="form-label text-uppercase fs-8 font-bold">Username</label>
            <input type="text" name="username" value="admin" required class="form-control bg-dark text-white border-secondary">
        </div>
        <div class="mb-4">
            <label class="form-label text-uppercase fs-8 font-bold">Password</label>
            <input type="password" name="password" value="admin123" required class="form-control bg-dark text-white border-secondary">
        </div>
        <button type="submit" class="btn btn-danger w-100 font-bold text-uppercase py-2 shadow">Login To Dashboard</button>
    </form>

    <div class="text-center mt-3 pt-3 border-top border-dark">
        <a href="<?php echo defined('SITE_URL') ? SITE_URL . 'index.php' : '../../frontend/index.php'; ?>" class="text-light text-decoration-none fs-8">← Back to Customer Store</a>
    </div>
</div>

</body>
</html>
