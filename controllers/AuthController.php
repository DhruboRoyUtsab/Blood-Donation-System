<?php
/**
 * AuthController
 * Handles: registration, login (with "remember me" cookie),
 * logout, dashboard redirect, and profile management.
 * This is the heart of the User Authentication requirement.
 */
class AuthController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    // -------------------- REGISTER --------------------
    public function register()
    {
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name        = trim($_POST['name'] ?? '');
            $email       = trim($_POST['email'] ?? '');
            $password    = $_POST['password'] ?? '';
            $confirm     = $_POST['confirm_password'] ?? '';
            $role        = $_POST['role'] ?? 'donor';
            $bloodGroup  = $_POST['blood_group'] ?? '';
            $phone       = trim($_POST['phone'] ?? '');
            $address     = trim($_POST['address'] ?? '');

            if ($name === '' || $email === '' || $password === '') {
                $errors[] = 'Name, email and password are required.';
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Please enter a valid email address.';
            }
            if (strlen($password) < 6) {
                $errors[] = 'Password must be at least 6 characters.';
            }
            if ($password !== $confirm) {
                $errors[] = 'Passwords do not match.';
            }
            if (!in_array($role, ['donor', 'requester'], true)) {
                $errors[] = 'Invalid role selected.';
            }
            if ($this->userModel->findByEmail($email)) {
                $errors[] = 'An account with this email already exists.';
            }

            if (empty($errors)) {
                $created = $this->userModel->create([
                    'name'        => $name,
                    'email'       => $email,
                    'password'    => $password,
                    'role'        => $role,
                    'blood_group' => $bloodGroup,
                    'phone'       => $phone,
                    'address'     => $address,
                ]);
                if ($created) {
                    $_SESSION['flash_success'] = 'Registration successful! Please log in.';
                    $this->redirect('index.php?url=auth/login');
                } else {
                    $errors[] = 'Something went wrong. Please try again.';
                }
            }
        }

        $this->viewBare('auth/register', ['errors' => $errors]);
    }

    // -------------------- LOGIN --------------------
    public function login()
    {
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $remember = isset($_POST['remember']);

            $user = $this->userModel->findByEmail($email);

            if (!$user || !password_verify($password, $user['password'])) {
                $errors[] = 'Invalid email or password.';
            } elseif ($user['status'] === 'blocked') {
                $errors[] = 'Your account has been blocked. Contact the administrator.';
            } else {
                // ----- SESSION: persist logged-in state -----
                session_regenerate_id(true); // prevent session fixation
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];

                // ----- COOKIE: optional "remember me" auto-login -----
                if ($remember) {
                    $rawToken    = bin2hex(random_bytes(32));
                    $hashedToken = hash('sha256', $rawToken);
                    $this->userModel->setRememberToken($user['id'], $hashedToken);

                    setcookie(
                        'remember_token',
                        $rawToken,
                        [
                            'expires'  => time() + (30 * 24 * 60 * 60), // 30 days
                            'path'     => '/',
                            'httponly' => true,
                            'samesite' => 'Lax',
                        ]
                    );
                }

                $_SESSION['flash_success'] = 'Welcome back, ' . $user['name'] . '!';
                $this->redirect('index.php?url=auth/dashboard');
            }
        }

        $this->viewBare('auth/login', ['errors' => $errors]);
    }

    // -------------------- LOGOUT --------------------
    public function logout()
    {
        if ($this->isLoggedIn()) {
            $this->userModel->clearRememberToken($_SESSION['user_id']);
        }

        // Clear session
        $_SESSION = [];
        session_destroy();

        // Clear the remember-me cookie
        if (isset($_COOKIE['remember_token'])) {
            setcookie('remember_token', '', time() - 3600, '/');
        }

        $this->redirect('index.php?url=auth/login');
    }

    // -------------------- DASHBOARD ROUTER --------------------
    // Redirects each role to its own dashboard controller
    public function dashboard()
    {
        $this->requireLogin();

        switch ($_SESSION['user_role']) {
            case 'admin':
                $this->redirect('index.php?url=admin/dashboard');
                break;
            case 'donor':
                $this->redirect('index.php?url=donor/dashboard');
                break;
            case 'requester':
                $this->redirect('index.php?url=requester/dashboard');
                break;
            default:
                $this->redirect('index.php?url=auth/login');
        }
    }

    // -------------------- PROFILE --------------------
    public function profile()
    {
        $this->requireLogin();
        $user = $this->userModel->findById($_SESSION['user_id']);
        $errors = [];
        $success = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name'        => trim($_POST['name'] ?? ''),
                'phone'       => trim($_POST['phone'] ?? ''),
                'address'     => trim($_POST['address'] ?? ''),
                'blood_group' => $_POST['blood_group'] ?? null,
            ];
            if ($data['name'] === '') {
                $errors[] = 'Name cannot be empty.';
            } else {
                $this->userModel->updateProfile($_SESSION['user_id'], $data);
                $_SESSION['user_name'] = $data['name'];
                $success = 'Profile updated successfully.';
                $user = $this->userModel->findById($_SESSION['user_id']);
            }
        }

        $this->view('auth/profile', compact('user', 'errors', 'success'));
    }

    // -------------------- CHANGE PASSWORD --------------------
    public function changePassword()
    {
        $this->requireLogin();
        $errors = [];
        $success = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $current = $_POST['current_password'] ?? '';
            $new     = $_POST['new_password'] ?? '';
            $confirm = $_POST['confirm_password'] ?? '';

            $user = $this->userModel->findById($_SESSION['user_id']);

            if (!password_verify($current, $user['password'])) {
                $errors[] = 'Current password is incorrect.';
            } elseif (strlen($new) < 6) {
                $errors[] = 'New password must be at least 6 characters.';
            } elseif ($new !== $confirm) {
                $errors[] = 'New passwords do not match.';
            } else {
                $this->userModel->updatePassword($_SESSION['user_id'], $new);
                $success = 'Password changed successfully.';
            }
        }

        $this->view('auth/change_password', compact('errors', 'success'));
    }
}
