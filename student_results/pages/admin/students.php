<?php
/**
 * Students Management Page
 */
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../../login.php");
    exit();
}
require_once '../../config/database.php';
require_once '../../classes/Student.php';
require_once '../../classes/ClassModel.php';

$student = new Student();
$classModel = new ClassModel();
$classes = $classModel->getAll();

// Handle search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$students = !empty($search) ? $student->search($search) : $student->getAll();

// Handle delete
if (isset($_GET['delete'])) {
    $student->delete($_GET['delete']);
    header("Location: students.php?deleted=1");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students - Student Results System</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
                <span class="font-bold text-lg">Results System</span>
            </div>
            <nav class="space-y-2">
                <a href="index.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-indigo-200 hover:bg-white/10 hover:text-white transition-all">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="students.php" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white/20 text-white">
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
            <a href="../../logout.php" class="flex items-center gap-3 px-4 py-2 text-indigo-200 hover:text-white transition-all">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </aside>
    
    <!-- Main Content -->
    <main class="ml-64 p-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Students</h1>
                <p class="text-gray-500 mt-1">Manage all student records</p>
            </div>
            <a href="add_student.php" class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-500/30">
                <i class="bi bi-plus-circle me-2"></i>Add Student
            </a>
        </div>
        
        <?php if (isset($_GET['deleted'])): ?>
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-700">
            <i class="bi bi-check-circle me-2"></i>Student deleted successfully!
        </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['added'])): ?>
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-700">
            <i class="bi bi-check-circle me-2"></i>Student added successfully!
        </div>
        <?php endif; ?>
        
        <!-- Search -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
            <form method="GET" class="flex gap-4">
                <div class="flex-1 relative">
                    <i class="bi bi-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                           class="w-full pl-12 pr-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none"
                           placeholder="Search by name, student ID, or email...">
                </div>
                <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-indigo-700 transition-all">
                    Search
                </button>
                <?php if ($search): ?>
                <a href="students.php" class="bg-gray-100 text-gray-700 px-6 py-3 rounded-xl font-semibold hover:bg-gray-200 transition-all">
                    Clear
                </a>
                <?php endif; ?>
            </form>
        </div>
        
        <!-- Students Table -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Student ID</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Name</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Class</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Section</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Email</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php if (empty($students)): ?>
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                            <i class="bi bi-people text-5xl mb-4 block text-gray-300"></i>
                            <p>No students found</p>
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($students as $s): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-sm font-medium">
                                <?php echo htmlspecialchars($s['student_id']); ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 font-medium text-gray-900"><?php echo htmlspecialchars($s['name']); ?></td>
                        <td class="px-6 py-4 text-gray-700"><?php echo htmlspecialchars($s['class_name'] ?? 'N/A'); ?></td>
                        <td class="px-6 py-4 text-gray-700"><?php echo htmlspecialchars($s['section']); ?></td>
                        <td class="px-6 py-4 text-gray-500"><?php echo htmlspecialchars($s['email'] ?? '-'); ?></td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <a href="edit_student.php?id=<?php echo $s['id']; ?>" class="w-9 h-9 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center hover:bg-blue-200 transition-all">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="?delete=<?php echo $s['id']; ?>" onclick="return confirm('Are you sure?')" class="w-9 h-9 bg-red-100 text-red-600 rounded-lg flex items-center justify-center hover:bg-red-200 transition-all">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
    
    <footer class="ml-64 text-center py-6 text-gray-500 text-sm border-t border-gray-200">
        Developed by <span class="font-semibold text-indigo-600">swiftNova Technologies</span>
    </footer>
</body>
</html>
