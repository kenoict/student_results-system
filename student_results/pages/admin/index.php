<?php
/**
 * Admin Dashboard
 */
session_start();
require_once '../../config/database.php';
require_once '../../classes/Student.php';
require_once '../../classes/Subject.php';
require_once '../../classes/Result.php';
require_once '../../classes/User.php';
require_once '../../classes/ClassModel.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../../login.php");
    exit();
}

$student = new Student();
$subject = new Subject();
$result = new Result();
$user = new User();
$classModel = new ClassModel();

// Get statistics
$stats = [
    'students' => $student->count(),
    'teachers' => $user->countByRole('teacher'),
    'subjects' => $subject->count(),
    'results' => $result->count()
];

$overallStats = $result->getOverallStats();
$passRate = $overallStats['total_results'] > 0 
    ? round(($overallStats['passed'] / $overallStats['total_results']) * 100, 1) 
    : 0;

$recentStudents = array_slice($student->getAll(), 0, 5);
$topPerformers = $result->getTopPerformers(5);
$classStats = $result->getPassFailByClass();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Student Results System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-50">
    <!-- Sidebar -->
    <aside class="fixed left-0 top-0 h-full w-64 bg-gradient-to-b from-indigo-900 to-indigo-800 text-white z-50">
        <div class="p-6">
            <div class="flex items-center gap-3 mb-8">
                <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center">
                    <i class="bi bi-mortarboard-fill text-indigo-600 text-lg"></i>
                </div>
                <div>
                    <h1 class="font-bold text-lg">Results System</h1>
                    <p class="text-xs text-indigo-300">Admin Panel</p>
                </div>
            </div>
            
            <nav class="space-y-2">
                <a href="index.php" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white/20 text-white">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="students.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-indigo-200 hover:bg-white/10 hover:text-white transition-all">
                    <i class="bi bi-people"></i> Students
                </a>
                <a href="subjects.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-indigo-200 hover:bg-white/10 hover:text-white transition-all">
                    <i class="bi bi-book"></i> Subjects
                </a>
                <a href="classes.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-indigo-200 hover:bg-white/10 hover:text-white transition-all">
                    <i class="bi bi-grid-3x3-gap"></i> Classes
                </a>
                <a href="results.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-indigo-200 hover:bg-white/10 hover:text-white transition-all">
                    <i class="bi bi-clipboard-data"></i> Results
                </a>
                <a href="teachers.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-indigo-200 hover:bg-white/10 hover:text-white transition-all">
                    <i class="bi bi-person-badge"></i> Teachers
                </a>
            </nav>
        </div>
        
        <div class="absolute bottom-0 left-0 right-0 p-6 border-t border-white/10">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-indigo-500 rounded-full flex items-center justify-center">
                    <i class="bi bi-person"></i>
                </div>
                <div>
                    <p class="font-medium text-sm"><?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
                    <p class="text-xs text-indigo-300">Administrator</p>
                </div>
            </div>
            <a href="../../logout.php" class="flex items-center gap-3 px-4 py-2 text-indigo-200 hover:text-white transition-all">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </aside>
    
    <!-- Main Content -->
    <main class="ml-64 p-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
            <p class="text-gray-500 mt-1">Welcome back! Here's what's happening today.</p>
        </div>
        
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center">
                        <i class="bi bi-people text-2xl text-blue-600"></i>
                    </div>
                    <span class="text-sm font-medium text-emerald-600">+12%</span>
                </div>
                <h3 class="text-3xl font-bold text-gray-900"><?php echo $stats['students']; ?></h3>
                <p class="text-gray-500 text-sm">Total Students</p>
            </div>
            
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center">
                        <i class="bi bi-person-badge text-2xl text-purple-600"></i>
                    </div>
                </div>
                <h3 class="text-3xl font-bold text-gray-900"><?php echo $stats['teachers']; ?></h3>
                <p class="text-gray-500 text-sm">Teachers</p>
            </div>
            
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-14 h-14 bg-amber-100 rounded-xl flex items-center justify-center">
                        <i class="bi bi-book text-2xl text-amber-600"></i>
                    </div>
                </div>
                <h3 class="text-3xl font-bold text-gray-900"><?php echo $stats['subjects']; ?></h3>
                <p class="text-gray-500 text-sm">Subjects</p>
            </div>
            
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-14 h-14 bg-emerald-100 rounded-xl flex items-center justify-center">
                        <i class="bi bi-graph-up text-2xl text-emerald-600"></i>
                    </div>
                    <span class="text-sm font-medium text-emerald-600"><?php echo $passRate; ?>%</span>
                </div>
                <h3 class="text-3xl font-bold text-gray-900"><?php echo $passRate; ?>%</h3>
                <p class="text-gray-500 text-sm">Pass Rate</p>
            </div>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Recent Students -->
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100">
                <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900">Recent Students</h2>
                    <a href="students.php" class="text-indigo-600 text-sm font-medium hover:text-indigo-700">View All</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Class</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            <?php foreach ($recentStudents as $s): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900"><?php echo htmlspecialchars($s['student_id']); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-700"><?php echo htmlspecialchars($s['name']); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-500"><?php echo htmlspecialchars($s['class_name'] . ' - ' . $s['section']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Top Performers -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
                <div class="p-6 border-b border-gray-100">
                    <h2 class="text-lg font-semibold text-gray-900">Top Performers</h2>
                </div>
                <div class="p-6 space-y-4">
                    <?php 
                    $rank = 1;
                    foreach ($topPerformers as $p): 
                    ?>
                    <div class="flex items-center gap-4">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold <?php echo $rank === 1 ? 'bg-amber-100 text-amber-700' : ($rank === 2 ? 'bg-gray-200 text-gray-600' : 'bg-orange-100 text-orange-700'); ?>">
                            <?php echo $rank; ?>
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-900"><?php echo htmlspecialchars($p['name']); ?></p>
                            <p class="text-xs text-gray-500"><?php echo htmlspecialchars($p['class_name']); ?></p>
                        </div>
                        <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full text-sm font-medium">
                            <?php echo round($p['avg_marks'], 1); ?>%
                        </span>
                    </div>
                    <?php 
                    $rank++;
                    if ($rank > 5) break;
                    endforeach; 
                    ?>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="mt-8 grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="add_student.php" class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 hover:border-indigo-200 hover:shadow-md transition-all text-center">
                <i class="bi bi-person-plus text-2xl text-indigo-600 mb-2"></i>
                <p class="font-medium text-gray-900">Add Student</p>
            </a>
            <a href="add_subject.php" class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 hover:border-indigo-200 hover:shadow-md transition-all text-center">
                <i class="bi bi-book-plus text-2xl text-indigo-600 mb-2"></i>
                <p class="font-medium text-gray-900">Add Subject</p>
            </a>
            <a href="add_result.php" class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 hover:border-indigo-200 hover:shadow-md transition-all text-center">
                <i class="bi bi-clipboard-plus text-2xl text-indigo-600 mb-2"></i>
                <p class="font-medium text-gray-900">Add Result</p>
            </a>
            <a href="register.php" class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 hover:border-indigo-200 hover:shadow-md transition-all text-center">
                <i class="bi bi-person-badge text-2xl text-indigo-600 mb-2"></i>
                <p class="font-medium text-gray-900">Add Teacher</p>
            </a>
        </div>
    </main>
    
    <footer class="ml-64 text-center py-6 text-gray-500 text-sm border-t border-gray-200">
        Developed by <span class="font-semibold text-indigo-600">swiftNova Technologies</span>
    </footer>
</body>
</html>
