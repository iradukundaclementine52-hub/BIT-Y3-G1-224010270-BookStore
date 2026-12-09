<?php
abstract class Controller
{
    protected function render(string $view, array $data = [], int $status = 200): void
    {
        http_response_code($status);
        $title = $data['title'] ?? APP_NAME;
        extract($data, EXTR_SKIP);
        require ROOT . '/app/Views/layout/header.php';
        require ROOT . '/app/Views/' . $view . '.php';
        require ROOT . '/app/Views/layout/footer.php';
    }

    protected function json(array $payload, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function isPost(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
    }

    protected function requireLogin(): void
    {
        if (!current_user()) {
            flash('error', 'Please log in to continue.');
            redirect('auth/login');
        }
    }

    protected function requireAdmin(): void
    {
        $this->requireLogin();
        if (!is_admin()) {
            $this->render('errors/403', ['title' => 'Forbidden'], 403);
            exit;
        }
    }

    /** Only POST + valid CSRF token may pass. */
    protected function requirePost(string $fallbackRoute = 'home/index'): void
    {
        if (!$this->isPost()) {
            redirect($fallbackRoute);
        }
        if (!csrf_valid()) {
            flash('error', 'Security check failed (invalid CSRF token). Please try again.');
            redirect($fallbackRoute);
        }
    }

    protected function notFound(): void
    {
        $this->render('errors/404', ['title' => 'Not found'], 404);
        exit;
    }
}
