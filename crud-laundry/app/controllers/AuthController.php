<?php
declare(strict_types=1);

class AuthController extends Controller
{
    public function login(): void
    {
        Auth::mulai();
        if (!empty($_SESSION['id_admin'])) {
            $this->ke(url('dashboard'));
        }

        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $user = (new UserRepository(Database::koneksi()))->login((string) ($_POST['username'] ?? ''), (string) ($_POST['password'] ?? ''));
                if ($user) {
                    Auth::login((int) $user['id_admin']);
                    $this->ke(url('dashboard'));
                }
                $error = 'Username atau password salah.';
            } catch (RuntimeException $e) {
                $error = $e->getMessage();
            }
        }

        $this->tampil('auth/login', ['judul' => 'Login Admin', 'error' => $error], null);
    }

    public function logout(): void
    {
        Auth::logout();
        $this->ke(url('login'));
    }
}
