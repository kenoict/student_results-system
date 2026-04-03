<?php
/**
 * User Class - Handles user authentication and management
 * Manages login, registration, session handling for all user roles
 */
class User {
    private $db;

    // Constructor - Initialize database connection
    public function __construct() {
        global $conn;
        $this->db = $conn;
    }

    /**
     * Register a new user
     * @param string $name User's full name
     * @param string $email User's email address
     * @param string $password Plain text password (will be hashed)
     * @param string $role User role (admin/teacher/student)
     * @return int|false Returns user ID on success, false if email exists
     */
    public function register($name, $email, $password, $role = 'teacher') {
        // Check if email already exists
        if ($this->findByEmail($email)) {
            return false;
        }

        // Hash password for security
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        // Insert new user
        $sql = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$name, $email, $hashedPassword, $role]);

        return $this->db->lastInsertId();
    }

    /**
     * Authenticate user with email and password
     * @param string $email User's email
     * @param string $password Plain text password
     * @return array|false Returns user data on success, false on failure
     */
    public function login($email, $password) {
        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // Verify password matches
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }

        return false;
    }

    /**
     * Create session for logged in user
     * @param array $user User data from database
     */
    public function createSession($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['logged_in'] = true;
    }

    /**
     * Check if user is logged in
     * @return bool
     */
    public static function isLoggedIn() {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    /**
     * Get current logged in user data
     * @return array|null
     */
    public static function getCurrentUser() {
        if (!self::isLoggedIn()) {
            return null;
        }
        return [
            'id' => $_SESSION['user_id'],
            'name' => $_SESSION['user_name'],
            'email' => $_SESSION['user_email'],
            'role' => $_SESSION['user_role']
        ];
    }

    /**
     * Get current user's role
     * @return string|null
     */
    public static function getRole() {
        return $_SESSION['user_role'] ?? null;
    }

    /**
     * Require user to be logged in, redirect if not
     * @param string $redirect Redirect URL
     */
    public static function requireLogin($redirect = 'login.php') {
        if (!self::isLoggedIn()) {
            header("Location: $redirect");
            exit();
        }
    }

    /**
     * Require user to have specific role(s), redirect if not authorized
     * @param string|array $roles Required role(s)
     * @param string $redirect Redirect URL
     */
    public static function requireRole($roles, $redirect = 'login.php') {
        self::requireLogin($redirect);
        
        if (!in_array(self::getRole(), (array) $roles)) {
            header("Location: $redirect");
            exit();
        }
    }

    /**
     * Find user by email
     * @param string $email
     * @return array|false
     */
    public function findByEmail($email) {
        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    /**
     * Get all users, optionally filtered by role
     * @param string|null $role
     * @return array
     */
    public function getAll($role = null) {
        if ($role) {
            $sql = "SELECT * FROM users WHERE role = ? ORDER BY created_at DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$role]);
        } else {
            $sql = "SELECT * FROM users ORDER BY created_at DESC";
            $stmt = $this->db->query($sql);
        }
        return $stmt->fetchAll();
    }

    /**
     * Get user by ID
     * @param int $id
     * @return array|false
     */
    public function getById($id) {
        $sql = "SELECT * FROM users WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Count users by role
     * @param string $role
     * @return int
     */
    public function countByRole($role) {
        $sql = "SELECT COUNT(*) FROM users WHERE role = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$role]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Update user information
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data) {
        $fields = [];
        $params = [];
        
        foreach ($data as $key => $value) {
            if ($key !== 'id' && $key !== 'password') {
                $fields[] = "{$key} = ?";
                $params[] = $value;
            }
        }
        
        // Handle password update separately
        if (!empty($data['password'])) {
            $fields[] = "password = ?";
            $params[] = password_hash($data['password'], PASSWORD_BCRYPT);
        }
        
        $params[] = $id;
        
        $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Delete user
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        $sql = "DELETE FROM users WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
}
?>
