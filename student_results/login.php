<?php
/**
 * Login Page
 * Authenticates users and redirects based on role
 */
session_start();

// Redirect if already logged in
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    $role = $_SESSION['user_role'];
    switch ($role) {
        case 'admin': header("Location: pages/admin/index.php"); break;
        case 'teacher': header("Location: pages/teacher/index.php"); break;
        case 'student': header("Location: pages/student/index.php"); break;
    }
    exit();
}

$error = '';
$success = '';
$email = '';

// Handle login submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'config/database.php';
    require_once 'classes/User.php';
    
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    } else {
        $user = new User();
        $result = $user->login($email, $password);
        
        if ($result) {
            $user->createSession($result);
            switch ($result['role']) {
                case 'admin': header("Location: pages/admin/index.php"); break;
                case 'teacher': header("Location: pages/teacher/index.php"); break;
                case 'student': header("Location: pages/student/index.php"); break;
            }
            exit();
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Student Results System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>
</head>
<body class="min-h-screen gradient-bg flex items-center justify-center p-4">
    <!-- Decorative Elements -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
    </div>
    
    <div class="relative w-full max-w-md">
        <!-- Logo & Title -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-white rounded-2xl shadow-xl mb-4">
                <i class="bi bi-mortarboard-fill text-4xl text-indigo-600"></i>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">Student Results System</h1>
            <p class="text-indigo-200">Sign in to manage academic records</p>
        </div>
        
        <!-- Login Card -->
        <div class="bg-white rounded-3xl shadow-2xl p-8">
            <?php if ($error): ?>
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-red-600 text-sm">
                <i class="bi bi-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
            </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['registered'])): ?>
            <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-600 text-sm">
                <i class="bi bi-check-circle me-2"></i>Registration successful! Please login.
            </div>
            <?php endif; ?>
            
            <form method="POST" class="space-y-5">
                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                            <i class="bi bi-envelope"></i>
                        </span>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" 
                               class="w-full pl-12 pr-4 py-3.5 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none transition-all"
                               placeholder="Enter your email" required autofocus>
                    </div>
                </div>
                
                <!-- Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                            <i class="bi bi-lock"></i>
                        </span>
                        <input type="password" name="password" id="password"
                               class="w-full pl-12 pr-12 py-3.5 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none transition-all"
                               placeholder="Enter your password" required>
                        <button type="button" onclick="togglePassword()" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Remember & Forgot -->
                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2 text-gray-600">
                        <input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                        Remember me
                    </label>
                    <a href="forgot_password.php" class="text-indigo-600 hover:text-indigo-700 font-medium">Forgot Password?</a>
                </div>
                
                <!-- Submit -->
                <button type="submit" class="w-full py-3.5 bg-indigo-600 text-white rounded-xl font-semibold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 hover:-translate-y-0.5">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                </button>
            </form>
            
            <!-- Divider -->
            <div class="relative my-6">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-200"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-4 bg-white text-gray-500">New user?</span>
                </div>
            </div>
            
            <!-- Register Link -->
            <p class="text-center text-gray-600">
                Don't have an account? <a href="register.php" class="text-indigo-600 font-semibold hover:text-indigo-700">Register here</a>
            </p>
        </div>
        
        <!-- Demo Credentials -->
        <div class="mt-6 bg-white/10 backdrop-blur rounded-xl p-4 text-white text-sm">
            <p class="font-semibold mb-2"><i class="bi bi-info-circle me-2"></i>Demo Credentials:</p>
            <div class="space-y-1 text-indigo-100">
                <p><strong>Admin:</strong> admin@school.com / password</p>
                <p><strong>Teacher:</strong> john@school.com / password</p>
                <p><strong>Student:</strong> alice@student.com / password</p>
            </div>
        </div>
        
        <!-- Footer -->
        <p class="text-center text-indigo-200 text-sm mt-6">
            &copy; <?php echo date('Y'); ?> Student Results Management System. Developed by <span class="font-semibold">swiftNova Technologies</span>
        </p>
    </div>
    
    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'bi bi-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'bi bi-eye';
            }
        }
    </script>
</body>
</html>
