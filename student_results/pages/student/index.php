<?php
/**
 * Student Dashboard
 */
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'student') {
    header("Location: ../../login.php");
    exit();
}
require_once '../../config/database.php';
require_once '../../classes/Result.php';
require_once '../../classes/Student.php';

$result = new Result();
$student = new Student();

$myResults = $result->getByStudent($_SESSION['user_id']);
$stats = $result->getStudentSummary($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Student Results System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-50">
    <!-- Sidebar -->
    <aside class="fixed left-0 top-0 h-full w-64 bg-gradient-to-b from-blue-900 to-blue-800 text-white z-50">
        <div class="p-6">
            <div class="flex items-center gap-3 mb-8">
                <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center">
                    <i class="bi bi-mortarboard-fill text-blue-600 text-lg"></i>
                </div>
                <div>
                    <h1 class="font-bold text-lg">Student Portal</h1>
                    <p class="text-xs text-blue-300"><?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
                </div>
            </div>
            <nav class="space-y-2">
                <a href="index.php" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white/20 text-white">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="my_results.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-blue-200 hover:bg-white/10 hover:text-white transition-all">
                    <i class="bi bi-file-earmark-bar-graph"></i> My Results
                </a>
            </nav>
        </div>
        <div class="absolute bottom-0 left-0 right-0 p-6 border-t border-white/10">
            <a href="../../logout.php" class="flex items-center gap-3 px-4 py-2 text-blue-200 hover:text-white transition-all">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </aside>
    
    <!-- Main Content -->
    <main class="ml-64 p-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
            <p class="text-gray-500 mt-1">Here's your academic overview</p>
        </div>
        
        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4">
                    <i class="bi bi-book text-2xl text-blue-600"></i>
                </div>
                <h3 class="text-3xl font-bold text-gray-900"><?php echo $stats['total_subjects']; ?></h3>
                <p class="text-gray-500 text-sm">Subjects</p>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <div class="w-14 h-14 bg-emerald-100 rounded-xl flex items-center justify-center mb-4">
                    <i class="bi bi-graph-up text-2xl text-emerald-600"></i>
                </div>
                <h3 class="text-3xl font-bold text-gray-900"><?php echo number_format($stats['avg_marks'], 1); ?>%</h3>
                <p class="text-gray-500 text-sm">Average Marks</p>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <div class="w-14 h-14 bg-amber-100 rounded-xl flex items-center justify-center mb-4">
                    <i class="bi bi-trophy text-2xl text-amber-600"></i>
                </div>
                <h3 class="text-3xl font-bold text-gray-900"><?php echo number_format($stats['max_marks'], 1); ?>%</h3>
                <p class="text-gray-500 text-sm">Highest Marks</p>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <div class="w-14 h-14 <?php echo $stats['failed_count'] > 0 ? 'bg-red-100' : 'bg-emerald-100'; ?> rounded-xl flex items-center justify-center mb-4">
                    <i class="bi <?php echo $stats['failed_count'] > 0 ? 'bi-x-circle text-2xl text-red-600' : 'bi-check-circle text-2xl text-emerald-600'; ?>"></i>
                </div>
                <h3 class="text-3xl font-bold text-gray-900"><?php echo $stats['passed_count']; ?></h3>
                <p class="text-gray-500 text-sm">Passed</p>
            </div>
        </div>
        
        <!-- My Results Preview -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
            <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900">My Recent Results</h2>
                <a href="my_results.php" class="text-blue-600 text-sm font-medium hover:text-blue-700">View All</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Subject</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Marks</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Grade</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php if (empty($myResults)): ?>
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                                <i class="bi bi-inbox text-5xl mb-4 block text-gray-300"></i>
                                <p>No results available yet</p>
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach (array_slice($myResults, 0, 5) as $r): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium text-gray-900"><?php echo htmlspecialchars($r['subject_name']); ?></td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium"><?php echo $r['marks_obtained']; ?>%</span>
                            </td>
                            <td class="px-6 py-4">
                                <?php
                                $gradeClass = Result::getGradeColor($r['grade']);
                                $gradeColors = ['success' => 'bg-emerald-100 text-emerald-700', 'info' => 'bg-blue-100 text-blue-700', 'warning' => 'bg-amber-100 text-amber-700', 'danger' => 'bg-red-100 text-red-700'];
                                ?>
                                <span class="px-3 py-1 <?php echo $gradeColors[$gradeClass] ?? ''; ?> rounded-full text-sm font-bold"><?php echo $r['grade']; ?></span>
                            </td>
                            <td class="px-6 py-4">
                                <?php if ($r['grade'] !== 'F'): ?>
                                <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full text-sm font-medium">Pass</span>
                                <?php else: ?>
                                <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-sm font-medium">Fail</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
    
    <footer class="ml-64 text-center py-6 text-gray-500 text-sm border-t border-gray-200">
        Developed by <span class="font-semibold text-blue-600">swiftNova Technologies</span>
    </footer>
</body>
</html>
