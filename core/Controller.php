<?php
/**
 * Base Controller
 * All Controllers extend this class to render views and
 * perform common authentication / authorization checks.
 */
class Controller
{
    /**
     * Load a view file and pass it data (extracted as variables).
     */
    protected function view(string $view, array $data = [])
    {
        extract($data);
        $viewPath = __DIR__ . '/../views/' . $view . '.php';
        if (!file_exists($viewPath)) {
            die("View not found: {$view}");
        }
        require __DIR__ . '/../views/layout/header.php';
        require $viewPath;
        require __DIR__ . '/../views/layout/footer.php';
    }

    /** Render a view WITHOUT the shared header/footer (used for login/register pages) */
    protected function viewBare(string $view, array $data = [])
    {
        extract($data);
        require __DIR__ . '/../views/' . $view . '.php';
    }

    protected function redirect(string $path)
    {
        header('Location: ' . BASE_URL . '/' . ltrim($path, '/'));
        exit;
    }

    protected function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']);
    }

    /** Block access unless the user is logged in */
    protected function requireLogin()
    {
        if (!$this->isLoggedIn()) {
            $_SESSION['flash_error'] = 'Please log in to continue.';
            $this->redirect('index.php?url=auth/login');
        }
    }

    /** Block access unless the user has one of the given roles */
    protected function requireRole(array $roles)
    {
        $this->requireLogin();
        if (!in_array($_SESSION['user_role'], $roles, true)) {
            $_SESSION['flash_error'] = 'You are not authorized to view that page.';
            $this->redirect('index.php?url=auth/dashboard');
        }
    }
}
