<?php
class AuthController {

    public function showLogin(): void {
        AuthMiddleware::guest();
        $error = flash('error');
        require VIEW_PATH . '/pages/login.php';
    }

    public function showRegister(): void {
        AuthMiddleware::guest();
        $error = flash('error');
        require VIEW_PATH . '/pages/register.php';
    }

    public function login(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('/login'); }
        if (!csrf_verify()) { flash('error', 'Invalid request.'); redirect('/login'); }

        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!$email || !$password) {
            flash('error', 'Please fill in all fields.');
            redirect('/login');
        }

        $user = User::findByEmail($email);
        if (!$user || !User::verifyPassword($password, $user['password'])) {
            flash('error', 'Invalid email or password.');
            redirect('/login');
        }

        $_SESSION['user'] = [
            'id'     => $user['id'],
            'name'   => $user['name'],
            'email'  => $user['email'],
            'avatar' => $user['avatar'],
            'plan'   => $user['plan'],
        ];

        redirect('/dashboard');
    }

    public function register(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('/register'); }
        if (!csrf_verify()) { flash('error', 'Invalid request.'); redirect('/register'); }

        $name     = trim($_POST['name'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';

        if (!$name || !$email || !$password) {
            flash('error', 'Please fill in all fields.');
            redirect('/register');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Invalid email address.');
            redirect('/register');
        }

        if (strlen($password) < 8) {
            flash('error', 'Password must be at least 8 characters.');
            redirect('/register');
        }

        if ($password !== $confirm) {
            flash('error', 'Passwords do not match.');
            redirect('/register');
        }

        if (User::findByEmail($email)) {
            flash('error', 'This email is already registered.');
            redirect('/register');
        }

        $userId = User::create($name, $email, $password);

        // Seed default social account slots
        $platforms = ['facebook','instagram','reddit','twitter','website'];
        foreach ($platforms as $p) {
            Database::query(
                'INSERT IGNORE INTO social_accounts (user_id, platform) VALUES (?, ?)',
                [$userId, $p]
            );
        }

        flash('success', 'Account created! Please log in.');
        redirect('/login');
    }

    public function logout(): void {
        session_destroy();
        redirect('/login');
    }
}
