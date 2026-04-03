<?php
/**
 * Registration Page
 * Teachers can register, students are added by admin
 */
session_start();

// Redirect if already logged in as non-admin
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true && $_SESSION['user_role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

require_once 'config/database.php';
require_once 'classes/User.php';

$error = '';
$success = '';

// If admin is logged in, show admin panel for registering teachers
$isAdmin = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true && $_SESSION['user_role'] === 'admin';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $role = $isAdmin ? ($_POST['role'] ?? 'teacher') : 'teacher';
    
    if (empty($name) || empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } else {
        $user = new User();
        $result = $user->register($name, $email, $password, $role);
        
        if ($result) {
            if ($isAdmin) {
                $success = 'User registered successfully!';
            } else {
                // Auto login after registration
                $userData = $user->login($email, $password);
                if ($userData) {
                    $user->createSession($userData);
                    header("Location: pages/" . $userData['role'] . "/index.php");
                    exit();
                }
                header("Location: login.php?registered=1");
                exit();
            }
        } else {
            $error = 'Email already exists. Please use a different email.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $isAdmin ? 'Register User' : 'Teacher Registration'; ?> - Student Results System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="<?php echo $isAdmin ? 'bg-gray-50' : 'min-h-screen gradient-bg'; ?> flex items-center justify-center p-4">
    
    <?php if (!$isAdmin): ?>
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
    </div>
    <?php endif; ?>
    
    <div class="relative w-full max-w-md">
        <?php if (!$isAdmin): ?>
        <!-- Logo for public registration -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-white rounded-2xl shadow-xl mb-4">
                <i class="bi bi-mortarboard-fill text-3xl text-indigo-600"></i>
            </div>
            <h1 class="text-2xl font-bold text-white">Create Account</h1>
            <p class="text-indigo-200 mt-2">Register as a teacher to manage student results</p>
        </div>
        <?php endif; ?>
        
        <div class="<?php echo $isAdmin ? '' : ''; ?> bg-white rounded-3xl shadow-2xl p-8 <?php echo $isAdmin ? 'max-w-lg' : ''; ?>">
            <?php if ($isAdmin): ?>
            <!-- Admin Header -->
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Register New User</h1>
                    <p class="text-gray-500 text-sm">Create admin or teacher accounts</p>
                </div>
                <a href="pages/admin/index.php" class="text-gray-400 hover:text-gray-600">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-red-600 text-sm">
                <i class="bi bi-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
            </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
            <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-600 text-sm">
                <i class="bi bi-check-circle me-2"></i><?php echo htmlspecialchars($success); ?>
            </div>
            <?php endif; ?>
            
            <form method="POST" class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                            <i class="bi bi-person"></i>
                        </span>
                        <input type="text" name="name" required
                               class="w-full pl-12 pr-4 py-3.5 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none transition-all"
                               placeholder="Enter your full name"
                               value="<?php echo htmlspecialchars($name ?? ''); ?>">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                            <i class="bi bi-envelope"></i>
                        </span>
                        <input type="email" name="email" required
                               class="w-full pl-12 pr-4 py-3.5 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none transition-all"
                               placeholder="Enter your email address"
                               value="<?php echo htmlspecialchars($email ?? ''); ?>">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                            <i class="bi bi-lock"></i>
                        </span>
                        <input type="password" name="password" required minlength="6"
                               class="w-full pl-12 pr-4 py-3.5 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none transition-all"
                               placeholder="Min. 6 characters">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                            <i class="bi bi-lock-fill"></i>
                        </span>
                        <input type="password" name="confirm_password" required
                               class="w-full pl-12 pr-4 py-3.5 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none transition-all"
                               placeholder="Confirm your password">
                    </div>
                </div>
                
                <?php if ($isAdmin): ?>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                    <select name="role" class="w-full px-4 py-3.5 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none transition-all">
                        <option value="teacher">Teacher</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <?php else: ?>
                <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-4">
                    <p class="text-sm text-indigo-700">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Note:</strong> Students can only be added by the administrator.
                    </p>
                </div>
                <?php endif; ?>
                
                <button type="submit" class="w-full py-3.5 bg-indigo-600 text-white rounded-xl font-semibold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-500/30 hover:-translate-y-0.5">
                    <i class="bi bi-person-plus me-2"></i><?php echo $isAdmin ? 'Register User' : 'Create Account'; ?>
                </button>
            </form>
            
            <?php if (!$isAdmin): ?>
            <div class="relative my-6">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-200"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-4 bg-white text-gray-500">Already have an account?</span>
                </div>
            </div>
            
            <p class="text-center text-gray-600">
                <a href="login.php" class="text-indigo-600 font-semibold hover:text-indigo-700">
                    Sign in instead
                </a>
            </p>
            <?php else: ?>
            <p class="text-center text-gray-500 text-sm mt-6">
                <a href="pages/admin/index.php" class="text-indigo-600 hover:text-indigo-700 font-medium">
                    <i class="bi bi-arrow-left me-1"></i>Back to Dashboard
                </a>
            </p>
            <?php endif; ?>
        </div>
        
        <?php if (!$isAdmin): ?>
        <p class="text-center text-indigo-200 text-sm mt-6">
            &copy; <?php echo date('Y'); ?> Student Results Management System. Developed by <span class="font-semibold">swiftNova Technologies</span>
        </p>
        <?php endif; ?>
    </div>
    
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>
</body>
</html>
