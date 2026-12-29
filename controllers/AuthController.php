<?php
require_once 'models/staffmodel.php';
class AuthController {

    private $turnstileSiteKey = '1x00000000000000000000AA';
    private $turnstileSecretKey = '1x0000000000000000000000000000000AA';

    public function index() {
        $this->login();
    }

    public function login() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
if (!empty($_SESSION['user'])) {
            header('Location: ' . BASE_URL);
            exit;
        }

        $error = '';
        $siteKey = $this->turnstileSiteKey;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $identifier = trim($_POST['identifier'] ?? '');
            $password = $_POST['password'] ?? '';
            $turnstileToken = $_POST['cf-turnstile-response'] ?? '';

            if (empty($identifier) || empty($password)) {
                $error = 'Please enter both Staff ID/Email and password.';
            } elseif (!$this->verifyTurnstile($turnstileToken)) {
                $error = 'Please complete the Cloudflare CAPTCHA verification.';
            } else {
                $staffModel = new staffmodel();
                $user = $staffModel->login($identifier, $password);

                if ($user) {
                    session_regenerate_id(true);
                    $_SESSION['user'] = [
                        'staff_num' => $user['fld_staff_num'],
                        'staff_name' => $user['fld_staff_name'],
                        'staff_email' => $user['fld_staff_email'],
                        'staff_role' => $user['fld_staff_role'] ?? 'Normal Staff'
                    ];
                    header('Location: ' . BASE_URL );
                    exit;
                } else {
                    $error = 'Invalid Staff ID/Email or password.';
                }
            }
        }

        require_once 'views/auth/login.php';
    }

    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }
        session_destroy();

        
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        header('Location: ' . BASE_URL . 'authcontroller/login');
        exit;
    }

    private function verifyTurnstile($token) {
        if (empty($token)) {
            return false;
        }
        $ch = curl_init('https://challenges.cloudflare.com/turnstile/v0/siteverify');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
            'secret' => $this->turnstileSecretKey,
            'response' => $token,
            'remoteip' => $_SERVER['REMOTE_ADDR'] ?? ''
        ]));
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        $response = curl_exec($ch);
        curl_close($ch);

        if (!$response) {
            return false;
        }
        $result = json_decode($response, true);
        return !empty($result['success']);
    }
}