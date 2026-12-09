<?php
class AuthController extends Controller
{
    private const MAX_FAILS = 5;
    private const LOCK_SECONDS = 60;

    public function loginAction(): void
    {
        if (current_user()) {
            redirect('home/index');
        }
        $errors = [];
        $input = [];

        if ($this->isPost()) {
            $input = $_POST;
            $login = trim((string)($_POST['login'] ?? ''));
            $pass  = (string)($_POST['password'] ?? '');

            if (!csrf_valid()) {
                $errors[] = 'Security check failed. Please try again.';
            } elseif (($_SESSION['lock_until'] ?? 0) > time()) {
                $errors[] = 'Too many failed attempts. Try again in a minute.';
            } elseif ($login === '' || $pass === '') {
                $errors[] = 'Username/email and password are required.';
            } else {
                $user = User::findByLogin($login);
                if ($user && password_verify($pass, $user['password_hash'])) {
                    session_regenerate_id(true);
                    unset($_SESSION['fails'], $_SESSION['lock_until']);
                    $_SESSION['user'] = [
                        'id'       => (int)$user['user_id'],
                        'username' => $user['username'],
                        'role'     => $user['role'],
                    ];
                    flash('success', 'Welcome back, ' . $user['username'] . '!');
                    redirect($user['role'] === 'admin' ? 'dashboard/index' : 'home/index');
                }
                $_SESSION['fails'] = ($_SESSION['fails'] ?? 0) + 1;
                if ($_SESSION['fails'] >= self::MAX_FAILS) {
                    $_SESSION['lock_until'] = time() + self::LOCK_SECONDS;
                    $_SESSION['fails'] = 0;
                }
                $errors[] = 'Invalid credentials.';
            }
        }
        $this->render('auth/login', ['title' => 'Login', 'errors' => $errors, 'input' => $input]);
    }

    public function registerAction(): void
    {
        if (current_user()) {
            redirect('home/index');
        }
        $errors = [];
        $input = [];

        if ($this->isPost()) {
            $input    = $_POST;
            $username = trim((string)($_POST['username'] ?? ''));
            $email    = trim((string)($_POST['email'] ?? ''));
            $pass     = (string)($_POST['password'] ?? '');
            $confirm  = (string)($_POST['confirm_password'] ?? '');

            if (!csrf_valid()) {
                $errors[] = 'Security check failed. Please try again.';
            } else {
                if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) {
                    $errors[] = 'Username must be 3-30 characters: letters, numbers or underscore.';
                }
                if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
                    $errors[] = 'Enter a valid email address.';
                }
                if (strlen($pass) < 8 || !preg_match('/[A-Za-z]/', $pass) || !preg_match('/\d/', $pass)) {
                    $errors[] = 'Password must be at least 8 characters and contain a letter and a number.';
                }
                if ($pass !== $confirm) {
                    $errors[] = 'Passwords do not match.';
                }
                if (!$errors) {
                    if (User::exists('username', $username)) {
                        $errors[] = 'That username is already taken.';
                    }
                    if (User::exists('email', $email)) {
                        $errors[] = 'That email is already registered.';
                    }
                }
                if (!$errors) {
                    User::create($username, $email, $pass, 'customer');
                    flash('success', 'Account created. You can now log in.');
                    redirect('auth/login');
                }
            }
        }
        $this->render('auth/register', ['title' => 'Register', 'errors' => $errors, 'input' => $input]);
    }

    public function logoutAction(): void
    {
        $this->requirePost();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        session_start();
        session_regenerate_id(true);
        flash('success', 'You have been logged out.');
        redirect('auth/login');
    }
}
