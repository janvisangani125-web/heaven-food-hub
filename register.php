<?php
require_once __DIR__ . '/includes/db_connect.php';
require_once __DIR__ . '/includes/session.php';

// Redirect if user is already logged in
if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

// Process registration before any HTML output
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = clean_input($_POST['full_name'] ?? '');
    $email = clean_input($_POST['email'] ?? '');
    $raw_password = $_POST['password'] ?? '';
    $phone = clean_input($_POST['phone'] ?? '');
    $address = clean_input($_POST['address'] ?? '');

    if (empty($full_name) || empty($email) || empty($raw_password) || empty($phone) || empty($address)) {
        set_flash('danger', 'Please fill in all required fields.');
    } else {
        $password = password_hash($raw_password, PASSWORD_BCRYPT);

        // Check if email already exists
        $check_stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        $check_res = $check_stmt->get_result();

        if ($check_res && $check_res->num_rows > 0) {
            set_flash('danger', 'Registration failed. An account with this email already exists.');
        } else {
            $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, phone, address) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $full_name, $email, $password, $phone, $address);

            if ($stmt->execute()) {
                $_SESSION['user_id'] = $conn->insert_id;
                $_SESSION['user_name'] = $full_name;
                set_flash('success', 'Account created successfully! Welcome to Heaven Food Hub.');
                header('Location: index.php');
                exit;
            } else {
                set_flash('danger', 'Registration failed. Please try again.');
            }
        }
    }
}

$page_title = "User Registration";
require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center py-4">
    <div class="col-md-7 col-lg-6">
        <div class="card border rounded shadow-sm bg-white p-4">
            <div class="text-center mb-4">
                <h2 class="font-serif font-bold text-dark h4 mb-1">Create Customer Account</h2>
                <p class="text-muted fs-7">Join Heaven Food Hub for express ordering</p>
            </div>

            <form action="register.php" method="POST" class="row g-3">
                <div class="col-12">
                    <label class="form-label font-bold text-uppercase fs-8 text-muted">Full Name</label>
                    <input type="text" name="full_name" required class="form-control" placeholder="John Doe" value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label font-bold text-uppercase fs-8 text-muted">Email Address</label>
                    <input type="email" name="email" required class="form-control" placeholder="john@example.com" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label font-bold text-uppercase fs-8 text-muted">Phone Number</label>
                    <input type="text" name="phone" required class="form-control" placeholder="9876543210" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                </div>
                <div class="col-12">
                    <label class="form-label font-bold text-uppercase fs-8 text-muted">Password</label>
                    <input type="password" name="password" required class="form-control" placeholder="••••••••">
                </div>
                <div class="col-12">
                    <label class="form-label font-bold text-uppercase fs-8 text-muted">Delivery Address</label>
                    <textarea name="address" rows="3" required class="form-control" placeholder="Flat / Building, Street, City"><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-danger w-100 font-bold text-uppercase py-2 fs-7 shadow">Register Account</button>
                </div>
            </form>

            <div class="text-center pt-3 mt-3 border-top">
                <p class="text-muted fs-7 mb-0">Already have an account? <a href="login.php" class="text-danger font-bold text-decoration-none">Login Here</a></p>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
