<?php
// Include auth.php FIRST to get the login function
include('auth.php');
include('db.php');

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header('Location: list-music.php');
    exit();
}

$error = '';
if (isset($_POST['login']) && $_POST['login'] == '1') {
    $username = filterInput($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $captcha_answer = $_POST['captcha_answer'] ?? '';
    
    // Validate CAPTCHA
    if (!validateCaptcha($captcha_answer)) {
        $error = 'Security check failed. Please answer the math question correctly.';
    } elseif (login($username, $password)) {
        header('Location: list-music.php');
        exit();
    } else {
        $error = 'Invalid username or password';
    }
}
?>
<?php 
$page_title = "Login";
$hide_hero = true;
?>
<?php include('header.php'); ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card" style="background: linear-gradient(135deg, #1a001a, #2a1a2a); border: 1px solid #8B008B;">
                <div class="card-header" style="background: linear-gradient(135deg, #8B008B, #2D002D);">
                    <h3 class="mb-0 text-center text-white"><i class="bi bi-lock"></i> Login</h3>
                </div>
                <div class="card-body text-white">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>
                    
                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label text-white">Username</label>
                            <input type="text" name="username" class="form-control bg-dark text-white border-secondary" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-white">Password</label>
                            <input type="password" name="password" class="form-control bg-dark text-white border-secondary" required>
                        </div>
                        
                        <!-- CAPTCHA Section -->
                        <div class="mb-3">
                            <label class="form-label text-white">Security Check</label>
                            <div class="captcha-container bg-dark p-3 rounded text-white text-center border border-secondary">
                                <strong class="text-white">What is 3 + 4?</strong>
                                <input type="number" name="captcha_answer" class="form-control mt-2 bg-dark text-white border-secondary" required>
                                <small class="text-white-50">Simple math question to verify you're human</small>
                            </div>
                        </div>
                        
                        <button type="submit" name="login" value="1" class="btn btn-primary-custom w-100">Login</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>