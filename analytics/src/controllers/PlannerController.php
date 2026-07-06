<?php
class PlannerController {

    public function index(): void {
        AuthMiddleware::handle();
        $user   = auth();
        $userId = $user['id'];
        $posts  = Post::scheduled($userId);
        $notifCount = Notification::unreadCount($userId);
        $page   = 'planner';
        require VIEW_PATH . '/layouts/app.php';
    }

    public function store(): void {
        AuthMiddleware::handle();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/planner');
        if (!csrf_verify()) redirect('/planner');

        $userId = auth()['id'];
        $content = trim($_POST['content'] ?? '');
        $platform = $_POST['platform'] ?? 'facebook';
        $scheduledAt = !empty($_POST['scheduled_at']) ? $_POST['scheduled_at'] : null;
        $status  = $scheduledAt ? 'scheduled' : 'draft';

        if (!$content) { flash('error','Content is required.'); redirect('/planner'); }

        Post::create($userId, compact('content','platform','status') + ['scheduled_at' => $scheduledAt]);
        flash('success', 'Post added to queue.');
        redirect('/planner');
    }

    public function delete(int $id): void {
        AuthMiddleware::handle();
        Post::delete($id, auth()['id']);
        flash('success', 'Post removed.');
        redirect('/planner');
    }
}
