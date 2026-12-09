<?php
class UserController extends Controller
{
    public function indexAction(): void
    {
        $this->requireAdmin();
        $this->render('user/index', ['title' => 'Manage users', 'users' => User::all()]);
    }

    public function editAction(): void
    {
        $this->requireAdmin();
        $id = (int)($_GET['id'] ?? 0);
        $user = User::find($id);
        if (!$user) {
            $this->notFound();
        }
        $errors = [];
        $input = $user;

        if ($this->isPost()) {
            $input = $_POST;
            if (!csrf_valid()) {
                $errors[] = 'Security check failed.';
            } else {
                $username = trim((string)($_POST['username'] ?? ''));
                $email    = trim((string)($_POST['email'] ?? ''));
                $role     = (string)($_POST['role'] ?? '');
                $pass     = (string)($_POST['password'] ?? '');

                if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) {
                    $errors[] = 'Username must be 3-30 characters: letters, numbers or underscore.';
                } elseif (User::exists('username', $username, $id)) {
                    $errors[] = 'That username is already taken.';
                }
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $errors[] = 'Enter a valid email address.';
                } elseif (User::exists('email', $email, $id)) {
                    $errors[] = 'That email is already registered.';
                }
                if (!in_array($role, ['admin', 'customer'], true)) {
                    $errors[] = 'Invalid role.';
                }
                if ($id === (int)current_user()['id'] && $role !== 'admin') {
                    $errors[] = 'You cannot remove your own admin role.';
                }
                if ($pass !== '' && (strlen($pass) < 8 || !preg_match('/[A-Za-z]/', $pass) || !preg_match('/\d/', $pass))) {
                    $errors[] = 'New password must be at least 8 characters with a letter and a number.';
                }
                if (!$errors) {
                    User::update($id, $username, $email, $role, $pass);
                    if ($id === (int)current_user()['id']) {
                        $_SESSION['user']['username'] = $username;
                    }
                    flash('success', 'User updated.');
                    redirect('user/index');
                }
            }
        }
        $this->render('user/edit', ['title' => 'Edit user', 'user' => $user, 'errors' => $errors, 'input' => $input]);
    }

    public function deleteAction(): void
    {
        $this->requireAdmin();
        $this->requirePost('user/index');
        $id = (int)($_POST['id'] ?? 0);
        if ($id === (int)current_user()['id']) {
            flash('error', 'You cannot delete your own account.');
            redirect('user/index');
        }
        try {
            User::delete($id);
            flash('success', 'User deleted.');
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                flash('error', 'This user has orders and cannot be deleted.');
            } else {
                throw $e;
            }
        }
        redirect('user/index');
    }
}
