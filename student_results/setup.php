<?php
/**
 * Setup Page - Database Initialization
 */
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Connect without database first
        $pdo = new PDO('mysql:host=localhost;charset=utf8mb4', 'root', '');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Read schema file
        $schema = file_get_contents(__DIR__ . '/config/schema.sql');
        
        // Execute schema (split by semicolon)
        $statements = array_filter(array_map('trim', explode(';', $schema)));
        
        foreach ($statements as $statement) {
            if (!empty($statement)) {
                $pdo->exec($statement);
            }
        }
        
        $message = 'Database setup completed successfully! You can now login with the demo credentials.';
    } catch (PDOException $e) {
        $error = 'Database error: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup - Student Results System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="min-h-screen gradient-bg flex items-center justify-center p-4">
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
    </div>
    
    <div class="relative w-full max-w-lg">
        <div class="bg-white rounded-3xl shadow-2xl p-8">
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-indigo-600 rounded-2xl mb-4">
                    <i class="bi bi-database-check text-3xl text-white"></i>
                </div>
                <h1 class="text-2xl font-bold text-gray-900">Database Setup</h1>
                <p class="text-gray-500 mt-2">Initialize your Student Results System</p>
            </div>
            
            <?php if ($error): ?>
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-red-600 text-sm">
                <i class="bi bi-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
            </div>
            <?php endif; ?>
            
            <?php if ($message): ?>
            <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-700 text-sm">
                <i class="bi bi-check-circle me-2"></i><?php echo htmlspecialchars($message); ?>
            </div>
            <?php else: ?>
            <div class="bg-gray-50 rounded-xl p-4 mb-6">
                <h3 class="font-semibold text-gray-900 mb-3">This will create:</h3>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li class="flex items-center gap-2"><i class="bi bi-check text-emerald-500"></i> Database: student_results_db</li>
                    <li class="flex items-center gap-2"><i class="bi bi-check text-emerald-500"></i> Tables: users, students, subjects, classes, results</li>
                    <li class="flex items-center gap-2"><i class="bi bi-check text-emerald-500"></i> Sample data with demo accounts</li>
                </ul>
            </div>
            
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-6">
                <h3 class="font-semibold text-amber-800 mb-2"><i class="bi bi-info-circle me-2"></i>Demo Credentials</h3>
                <div class="text-sm text-amber-700 space-y-1">
                    <p><strong>Admin:</strong> admin@school.com / password</p>
                    <p><strong>Teacher:</strong> john@school.com / password</p>
                    <p><strong>Student:</strong> alice@student.com / password</p>
                </div>
            </div>
            
            <form method="POST">
                <button type="submit" class="w-full py-3.5 bg-indigo-600 text-white rounded-xl font-semibold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-500/30">
                    <i class="bi bi-database me-2"></i>Initialize Database
                </button>
            </form>
            <?php endif; ?>
            
            <?php if ($message): ?>
            <a href="login.php" class="block w-full py-3.5 bg-emerald-600 text-white rounded-xl font-semibold hover:bg-emerald-700 transition-all text-center mt-4 shadow-lg shadow-emerald-500/30">
                <i class="bi bi-box-arrow-in-right me-2"></i>Go to Login
            </a>
            <?php endif; ?>
        </div>
    </div>
    
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>
</body>
</html>
