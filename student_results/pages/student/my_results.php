<?php
/**
 * My Results Page - Student
 */
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'student') {
    header("Location: ../../login.php");
    exit();
}
require_once '../../config/database.php';
require_once '../../classes/Result.php';

$result = new Result();
$myResults = $result->getByStudent($_SESSION['user_id']);
$stats = $result->getStudentSummary($_SESSION['user_id']);

// Calculate overall grade
$percentage = $stats['percentage'];
$overallGrade = Result::calculateGrade($percentage);
$gradeColors = ['success' => 'bg-emerald-500', 'info' => 'bg-blue-500', 'warning' => 'bg-amber-500', 'danger' => 'bg-red-500'];
$bgColor = $gradeColors[Result::getGradeColor($overallGrade)] ?? 'bg-gray-500';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Results - Student Results System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-50">
    <aside class="fixed left-0 top-0 h-full w-64 bg-gradient-to-b from-blue-900 to-blue-800 text-white z-50">
        <div class="p-6">
            <div class="flex items-center gap-3 mb-8">
                <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center">
                    <i class="bi bi-mortarboard-fill text-blue-600 text-lg"></i>
                </div>
                <span class="font-bold text-lg">Student Portal</span>
            </div>
            <nav class="space-y-2">
                <a href="index.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-blue-200 hover:bg-white/10 hover:text-white transition-all"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <a href="my_results.php" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white/20 text-white"><i class="bi bi-file-earmark-bar-graph"></i> My Results</a>
            </nav>
        </div>
        <div class="absolute bottom-0 left-0 right-0 p-6 border-t border-white/10">
            <a href="../../logout.php" class="flex items-center gap-3 px-4 py-2 text-blue-200 hover:text-white transition-all"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
    </aside>
    
    <main class="ml-64 p-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">My Results</h1>
            <p class="text-gray-500 mt-1">View your academic performance</p>
        </div>
        
        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 text-center">
                <div class="w-20 h-20 <?php echo $bgColor; ?> rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-3xl font-bold text-white"><?php echo $overallGrade; ?></span>
                </div>
                <h3 class="text-lg font-semibold text-gray-900">Overall Grade</h3>
                <p class="text-gray-500 text-sm"><?php echo number_format($percentage, 1); ?>% Average</p>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 text-center">
                <div class="w-20 h-20 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-3xl font-bold text-emerald-600"><?php echo $stats['passed_count']; ?></span>
                </div>
                <h3 class="text-lg font-semibold text-gray-900">Passed</h3>
                <p class="text-gray-500 text-sm">Subjects passed</p>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 text-center">
                <div class="w-20 h-20 <?php echo $stats['failed_count'] > 0 ? 'bg-red-100' : 'bg-gray-100'; ?> rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-3xl font-bold <?php echo $stats['failed_count'] > 0 ? 'text-red-600' : 'text-gray-400'; ?>"><?php echo $stats['failed_count']; ?></span>
                </div>
                <h3 class="text-lg font-semibold text-gray-900">Failed</h3>
                <p class="text-gray-500 text-sm">Subjects to improve</p>
            </div>
        </div>
        
        <!-- Results Table -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-lg font-semibold text-gray-900">Subject-wise Results</h2>
            </div>
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">#</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Subject</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Marks</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Grade</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php if (empty($myResults)): ?>
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                            <i class="bi bi-clipboard-data text-5xl mb-4 block text-gray-300"></i>
                            <p>No results available yet</p>
                            <p class="text-sm">Your results will appear here once added by teachers.</p>
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php 
                    $sr = 1;
                    foreach ($myResults as $r): 
                    ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-gray-500"><?php echo $sr++; ?></td>
                        <td class="px-6 py-4 font-medium text-gray-900"><?php echo htmlspecialchars($r['subject_name']); ?></td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div class="w-24 h-2 bg-gray-200 rounded-full overflow-hidden">
                                    <div class="h-full <?php echo $r['marks_obtained'] >= 60 ? 'bg-emerald-500' : 'bg-red-500'; ?> rounded-full" style="width: <?php echo $r['marks_obtained']; ?>%"></div>
                                </div>
                                <span class="text-sm font-medium"><?php echo $r['marks_obtained']; ?>%</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <?php
                            $gradeClass = Result::getGradeColor($r['grade']);
                            $gradeBgColors = ['success' => 'bg-emerald-100 text-emerald-700', 'info' => 'bg-blue-100 text-blue-700', 'warning' => 'bg-amber-100 text-amber-700', 'danger' => 'bg-red-100 text-red-700'];
                            ?>
                            <span class="px-3 py-1 <?php echo $gradeBgColors[$gradeClass] ?? ''; ?> rounded-full text-sm font-bold"><?php echo $r['grade']; ?></span>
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
        
        <!-- Grade Legend -->
        <div class="mt-6 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-sm font-semibold text-gray-700 mb-4">Grade Legend</h3>
            <div class="flex flex-wrap gap-4">
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full text-sm font-bold">A</span>
                    <span class="text-sm text-gray-500">90-100%</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-bold">B</span>
                    <span class="text-sm text-gray-500">80-89%</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 bg-amber-100 text-amber-700 rounded-full text-sm font-bold">C</span>
                    <span class="text-sm text-gray-500">70-79%</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm font-bold">D</span>
                    <span class="text-sm text-gray-500">60-69%</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-sm font-bold">F</span>
                    <span class="text-sm text-gray-500">Below 60%</span>
                </div>
            </div>
        </div>
    </main>
    
    <footer class="ml-64 text-center py-6 text-gray-500 text-sm border-t border-gray-200">
        Developed by <span class="font-semibold text-blue-600">swiftNova Technologies</span>
    </footer>
</body>
</html>
