<?php
class CampaignController {

    public function index(): void {
        AuthMiddleware::handle();
        $user      = auth();
        $userId    = $user['id'];
        $status    = $_GET['status'] ?? 'all';
        $campaigns = Campaign::allByUser($userId, $status);
        $summary   = Campaign::summary($userId);
        $notifCount = Notification::unreadCount($userId);
        $page      = 'campaigns';
        require VIEW_PATH . '/layouts/app.php';
    }

    public function store(): void {
        AuthMiddleware::handle();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('/campaigns'); }
        if (!csrf_verify()) { redirect('/campaigns'); }

        $userId = auth()['id'];
        Campaign::create($userId, [
            'name'       => trim($_POST['name'] ?? ''),
            'platform'   => $_POST['platform'] ?? '',
            'budget'     => (float)($_POST['budget'] ?? 0),
            'status'     => $_POST['status'] ?? 'draft',
            'start_date' => $_POST['start_date'] ?? null,
            'end_date'   => $_POST['end_date'] ?? null,
        ]);
        Notification::create($userId, 'New campaign "' . e($_POST['name']) . '" created', 'campaign');
        flash('success', 'Campaign created successfully!');
        redirect('/campaigns');
    }

    public function delete(int $id): void {
        AuthMiddleware::handle();
        Campaign::delete($id, auth()['id']);
        flash('success', 'Campaign deleted.');
        redirect('/campaigns');
    }

    public function updateStatus(int $id): void {
        AuthMiddleware::handle();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/campaigns');
        $status = $_POST['status'] ?? 'active';
        Campaign::update($id, auth()['id'], ['status' => $status]);
        redirect('/campaigns');
    }
}
