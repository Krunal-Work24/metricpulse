<?php
class SettingsController {

    public function index(): void {
        AuthMiddleware::handle();
        $user   = auth();
        $userId = $user['id'];
        $notifCount = Notification::unreadCount($userId);
        $page   = 'settings';
        $success = flash('success');
        $error   = flash('error');
        require VIEW_PATH . '/layouts/app.php';
    }

    public function update(): void {
        AuthMiddleware::handle();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/settings');
        if (!csrf_verify()) { flash('error','Invalid request.'); redirect('/settings'); }

        $userId = auth()['id'];
        $name   = trim($_POST['name'] ?? '');
        $email  = trim($_POST['email'] ?? '');

        if (!$name || !$email) { flash('error','Name and email are required.'); redirect('/settings'); }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { flash('error','Invalid email.'); redirect('/settings'); }

        $updates = ['name' => $name, 'email' => $email];

        if (!empty($_POST['password'])) {
            if (strlen($_POST['password']) < 8) { flash('error','Password must be at least 8 characters.'); redirect('/settings'); }
            if ($_POST['password'] !== ($_POST['confirm_password'] ?? '')) { flash('error','Passwords do not match.'); redirect('/settings'); }
            $updates['password'] = password_hash($_POST['password'], PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]);
        }

        User::update($userId, $updates);

        // Refresh session
        $_SESSION['user']['name']  = $name;
        $_SESSION['user']['email'] = $email;

        flash('success', 'Profile updated successfully.');
        redirect('/settings');
    }
}
