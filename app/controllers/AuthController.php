<?php
class AuthController
{
    private const MAX_ATTEMPTS = 5;
    private const LOCK_SECONDS  = 60;

    private User $user;

    public function __construct()
    {
        $this->user = new User();
    }

    public function login(): void
    {
        $error         = '';
        $lockRemaining = $this->lockRemaining();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_verify();

            if ($lockRemaining > 0) {
                $error = "Too many attempts. Please wait {$lockRemaining}s and try again.";
            } else {
                $email    = trim($_POST['email'] ?? '');
                $password = $_POST['password'] ?? '';

                if ($email === '' || $password === '') {
                    $error = 'Please fill in all fields.';
                } else {
                    $u = $this->user->findByEmail($email);
                    if ($u && password_verify($password, $u['password'])) {
                        $this->clearAttempts();
                        session_regenerate_id(true);
                        $_SESSION['user_id']   = (int) $u['id'];
                        $_SESSION['user_name'] = $u['name'];
                        $_SESSION['user_role'] = $u['role'];
                        flash('success', 'Welcome back, ' . $u['name'] . '!');
                        redirect($u['role'] === 'admin' ? 'admin' : 'home');
                    }

                    $this->registerFailure();
                    $lockRemaining = $this->lockRemaining();
                    $error = $lockRemaining > 0
                        ? "Too many attempts. Please wait {$lockRemaining}s and try again."
                        : 'Invalid email or password.';
                }
            }
        }

        require_once 'app/views/auth/login.php';
    }

    public function register(): void
    {
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_verify();

            $name     = trim($_POST['name']    ?? '');
            $email    = trim($_POST['email']   ?? '');
            $password = $_POST['password']     ?? '';
            $country  = trim($_POST['country'] ?? '');

            if ($name === '' || $email === '' || $password === '') {
                $error = 'Name, email and password are required.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Please enter a valid email address.';
            } elseif (mb_strlen($password) < 8) {
                $error = 'Password must be at least 8 characters.';
            } elseif ($this->user->findByEmail($email)) {
                $error = 'That email is already registered.';
            } elseif ($this->user->register($name, $email, $password, $country)) {
                flash('success', 'Account created! You can now log in.');
                redirect('auth/login');
            } else {
                $error = 'Something went wrong. Please try again.';
            }
        }

        require_once 'app/views/auth/register.php';
    }

    public function logout(): void
    {
        // Logout must be a POST (CSRF-protected) to prevent forced logout via links.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('home');
        }
        csrf_verify();

        $_SESSION = [];
        session_regenerate_id(true);
        flash('success', 'You have been logged out.');
        redirect('home');
    }

    /* ---------- Simple login throttle ---------- */

    private function lockRemaining(): int
    {
        return max(0, (int) ($_SESSION['login_lock_until'] ?? 0) - time());
    }

    private function registerFailure(): void
    {
        $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;
        if ($_SESSION['login_attempts'] >= self::MAX_ATTEMPTS) {
            $_SESSION['login_lock_until'] = time() + self::LOCK_SECONDS;
            $_SESSION['login_attempts']   = 0;
        }
    }

    private function clearAttempts(): void
    {
        unset($_SESSION['login_attempts'], $_SESSION['login_lock_until']);
    }
}
