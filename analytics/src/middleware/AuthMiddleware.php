<?php
class AuthMiddleware {
    public static function handle(): void {
        if (!isLoggedIn()) {
            if (str_starts_with($_SERVER['REQUEST_URI'], '/api/')) {
                jsonResponse(['error' => 'Unauthorised'], 401);
            }
            flash('error', 'Please log in to continue.');
            redirect('/login');
        }
    }

    public static function guest(): void {
        if (isLoggedIn()) redirect('/dashboard');
    }
}
