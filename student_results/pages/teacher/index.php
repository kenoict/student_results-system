<?php
/**
 * Teacher Dashboard
 */
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'teacher') {
    header("Location: ../../login.php");
    exit();
}
require_once '../../config/database.php';
require_once '../../classes/Student.php';
require_once '../../classes/Subject.php';
require_once '../../classes/Result.php';
require_once '../../classes/ClassModel.php';

$student = new Student();
$result = new Result();
$classModel = new ClassModel();

$stats = [
    'students' => $student->count(),
    'results' => $result->count()
];
$overallStats = $result->getOverallStats();
$passRate = $overallStats['total_results'] > 0 
    ? round(($overallStats['passed'] / $overallStats['total_results']) * 100, 1) 
    : 0;
$recentResults = array_slice($result->getAll(), 0, 10);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard - Student Results System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-50">
    <!-- Sidebar -->
    <aside class="fixed left-0 top-0 h-full w-64 bg-gradient-to-b from-emerald-900 to-emerald-800 text-white z-50">
        <div class="p-6">
            <div class="flex items-center gap-3 mb-8">
                <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center">
                    <i class="bi bi-mortarboard-fill text-emerald-600 text-lg"></i>
                </div>
                <div>
                    <h1 class="font-bold text-lg">Teacher Panel</h1>
                    <p class="text-xs text-emerald-300"><?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
                </div>
            </div>
            <nav class="space-y-2">
                <a href="index.php" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white/20 text-white">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="enter_marks.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-emerald-200 hover:bg-white/10 hover:text-white transition-all">
                    <i class="bi bi-pencil-square"></i> Enter Marks
                </a>
                <a href="results.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-emerald-200 hover:bg-white/10 hover:text-white transition-all">
                    <i class="bi bi-clipboard-data"></i> View Results
                </a>
            </nav>
        </div>
        <div class="absolute bottom-0 left-0 right-0 p-6 border-t border-white/10">
            <a href="../../logout.php" class="flex items-center gap-3 px-4 py-2 text-emerald-200 hover:text-white transition-all">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </aside>
    
    <!-- Main Content -->
    <main class="ml-64 p-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
            <p class="text-gray-500 mt-1">Welcome back! Here's your overview.</p>
        </div>
        
        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4">
                    <i class="bi bi-people text-2xl text-blue-600"></i>
                </div>
                <h3 class="text-3xl font-bold text-gray-900"><?php echo $stats['students']; ?></h3>
                <p class="text-gray-500 text-sm">Total Students</p>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <div class="w-14 h-14 bg-emerald-100 rounded-xl flex items-center justify-center mb-4">
                    <i class="bi bi-clipboard-data text-2xl text-emerald-600"></i>
                </div>
                <h3 class="text-3xl font-bold text-gray-900"><?php echo $stats['results']; ?></h3>
                <p class="text-gray-500 text-sm">Results Entered</p>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <div class="w-14 h-14 bg-amber-100 rounded-xl flex items-center justify-center mb-4">
                    <i class="bi bi-graph-up text-2xl text-amber-600"></i>
                </div>
                <h3 class="text-3xl font-bold text-gray-900"><?php echo $passRate; ?>%</h3>
                <p class="text-gray-500 text-sm">Pass Rate</p>
            </div>
        </div>
        
        <!-- Recent Results -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
            <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900">Recent Results</h2>
                <a href="results.php" class="text-emerald-600 text-sm font-medium hover:text-emerald-700">View All</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Student</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Subject</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Marks</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Grade</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php foreach ($recentResults as $r): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-gray-900"><?php echo htmlspecialchars($r['student_name']); ?></td>
                            <td class="px-6 py-4 text-gray-500"><?php echo htmlspecialchars($r['subject_name']); ?></td>
                            <td class="px-6 py-4"><span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm"><?php echo $r['marks_obtained']; ?>%</span></td>
                            <td class="px-6 py-4">
                                <?php
                                $gradeClass = Result::getGradeColor($r['grade']);
                                $gradeColors = ['success' => 'bg-emerald-100 text-emerald-700', 'info' => 'bg-blue-100 text-blue-700', 'warning' => 'bg-amber-100 text-amber-700', 'danger' => 'bg-red-100 text-red-700'];
                                ?>
                                <span class="px-3 py-1 <?php echo $gradeColors[$gradeClass] ?? ''; ?> rounded-full text-sm font-bold"><?php echo $r['grade']; ?></span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="mt-6 grid grid-cols-2 gap-4">
            <a href="enter_marks.php" class="bg-emerald-600 text-white rounded-xl p-5 text-center hover:bg-emerald-700 transition-all shadow-lg shadow-emerald-500/30">
                <i class="bi bi-pencil-square text-2xl mb-2"></i>
                <p class="font-semibold">Enter Student Marks</p>
            </a>
            <a href="results.php" class="bg-white text-gray-700 rounded-xl p-5 text-center hover:bg-gray-50 transition-all border border-gray-200">
                <i class="bi bi-clipboard-data text-2xl mb-2 text-gray-500"></i>
                <p class="font-semibold">View All Results</p>
            </a>
        </div>
    </main>
    
    <footer class="ml-64 text-center py-6 text-gray-500 text-sm border-t border-gray-200">
        Developed by <span class="font-semibold text-emerald-600">swiftNova Technologies</span>
    </footer>
</body>
</html>
