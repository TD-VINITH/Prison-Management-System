<?php
/**
 * Unified Authentication — Admin, Officer, Warden
 */
class Auth {
    private PDO $pdo;

    private array $userTypes = [
        'admin' => [
            'table'          => 'Admin',
            'uname_field'    => 'Admin_uname',
            'pwd_field'      => 'Admin_pwd',
            'session_key'    => 'uid_admin',
            'dashboard_page' => 'dashboard',
        ],
        'officer' => [
            'table'          => 'Officer',
            'uname_field'    => 'Officer_uname',
            'pwd_field'      => 'Officer_pwd',
            'session_key'    => 'uid_officer',
            'dashboard_page' => 'dashboard',
        ],
        'warden' => [
            'table'          => 'Warden',
            'uname_field'    => 'Warden_uname',
            'pwd_field'      => 'Warden_pwd',
            'session_key'    => 'uid_warden',
            'dashboard_page' => 'dashboard',
        ],
    ];

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
        if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
            session_name(SESSION_NAME);
            session_start();
        }
    }

    public function login(string $type, string $username, string $password): array {
        if (!isset($this->userTypes[$type])) {
            return ['success' => false, 'error' => 'invalidtype'];
        }
        if (empty($username) || empty($password)) {
            return ['success' => false, 'error' => 'emptyfields'];
        }

        $cfg = $this->userTypes[$type];
        try {
            $stmt = $this->pdo->prepare(
                "SELECT {$cfg['uname_field']}, {$cfg['pwd_field']} FROM {$cfg['table']}
                 WHERE {$cfg['uname_field']} = :u LIMIT 1"
            );
            $stmt->execute([':u' => $username]);
            $row = $stmt->fetch();

            if ($row) {
                $stored = $row[$cfg['pwd_field']];
                $valid  = password_verify($password, $stored) || ($password === $stored);

                if ($valid) {
                    $_SESSION[$cfg['session_key']] = $username;
                    $_SESSION['user_role']         = $type;
                    $_SESSION['login_time']        = time();
                    return ['success' => true, 'redirect' => '?page=' . $cfg['dashboard_page']];
                }
            }
            return ['success' => false, 'error' => 'wrongcredentials'];
        } catch (PDOException $e) {
            error_log("Login error: " . $e->getMessage());
            return ['success' => false, 'error' => 'dberror'];
        }
    }

    public function logout(): void {
        foreach ($this->userTypes as $cfg) {
            unset($_SESSION[$cfg['session_key']]);
        }
        unset($_SESSION['user_role'], $_SESSION['login_time']);
        session_destroy();
    }

    public function isLoggedIn(?string $type = null): bool {
        if ($type) {
            return isset($this->userTypes[$type], $_SESSION[$this->userTypes[$type]['session_key']]);
        }
        foreach ($this->userTypes as $cfg) {
            if (isset($_SESSION[$cfg['session_key']])) return true;
        }
        return false;
    }

    public function hasRole(string $role): bool {
        return ($this->isLoggedIn() && ($_SESSION['user_role'] ?? '') === $role);
    }

    public function getCurrentUser(): ?array {
        foreach ($this->userTypes as $type => $cfg) {
            if (isset($_SESSION[$cfg['session_key']])) {
                return [
                    'type'       => $type,
                    'username'   => $_SESSION[$cfg['session_key']],
                    'role'       => $type,
                    'login_time' => $_SESSION['login_time'] ?? null,
                ];
            }
        }
        return null;
    }

    public function isSessionExpired(): bool {
        if (!isset($_SESSION['login_time'])) return false;
        return (time() - $_SESSION['login_time']) > SESSION_TIMEOUT;
    }

    public function refreshSession(): void {
        if (isset($_SESSION['login_time'])) {
            $_SESSION['login_time'] = time();
        }
    }
}
