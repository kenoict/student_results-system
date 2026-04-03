<?php
/**
 * Forgot Password Page
 */
session_start();
require_once 'config/database.php';
require_once 'classes/User.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    
    if (empty($email)) {
        $error = 'Please enter your email address.';
    } else {
        $user = new User();
        $userData = $user->findByEmail($email);
        
        if ($userData) {
            // For demo purposes, we'll show the password directly
            // In production, you would send an email with reset link
            $success = 'Your password is: <strong>password</strong><br><small>(This is a demo - in production, a reset link would be sent to your email)</small>';
        } else {
            $error = 'No account found with that email address.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Student Results System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="min-h-screen gradient-bg flex items-center justify-center p-4">
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
    </div>
    
    <div class="relative w-full max-w-md">
        <div class="bg-white rounded-3xl shadow-2xl p-8">
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-indigo-100 rounded-2xl mb-4">
                    <i class="bi bi-key text-3xl text-indigo-600"></i>
                </div>
                <h1 class="text-2xl font-bold text-gray-900">Forgot Password?</h1>
                <p class="text-gray-500 mt-2">Enter your email to reset your password</p>
            </div>
            
            <?php if ($error): ?>
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-red-600 text-sm">
                <i class="bi bi-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
            </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
            <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-700">
                <i class="bi bi-check-circle me-2"></i><?php echo $success; ?>
            </div>
            <div class="text-center">
                <a href="login.php" class="inline-flex items-center gap-2 text-indigo-600 font-semibold hover:text-indigo-700">
                    <i class="bi bi-arrow-left"></i> Back to Login
                </a>
            </div>
            <?php else: ?>
            
            <form method="POST" class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                            <i class="bi bi-envelope"></i>
                        </span>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>" 
                               class="w-full pl-12 pr-4 py-3.5 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none transition-all"
                               placeholder="Enter your email" required autofocus>
                    </div>
                </div>
                
                <button type="submit" class="w-full py-3.5 bg-indigo-600 text-white rounded-xl font-semibold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-500/30">
                    <i class="bi bi-send me-2"></i>Reset Password
                </button>
            </form>
            
            <div class="text-center mt-6">
                <a href="login.php" class="inline-flex items-center gap-2 text-gray-500 hover:text-gray-700">
                    <i class="bi bi-arrow-left"></i> Back to Login
                </a>
            </div>
            <?php endif; ?>
        </div>
        
        <p class="text-center text-indigo-200 text-sm mt-6">
            &copy; <?php echo date('Y'); ?> Student Results Management System. Developed by <span class="font-semibold">swiftNova Technologies</span>
        </p>
    </div>
    
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>
</body>
</html>
