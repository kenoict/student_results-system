<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../../login.php");
    exit();
}
require_once '../../config/database.php';
require_once '../../classes/Subject.php';
require_once '../../classes/ClassModel.php';

$subject = new Subject();
$classModel = new ClassModel();
$classes = $classModel->getAll();
$subjects = $subject->getAll();

if (isset($_GET['delete'])) {
    $subject->delete($_GET['delete']);
    header("Location: subjects.php?deleted=1");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subjectName = trim($_POST['subject_name'] ?? '');
    $classId = $_POST['class_id'] ?? '';
    $subjectCode = trim($_POST['subject_code'] ?? '');
    
    if (!empty($subjectName) && !empty($classId)) {
        $subject->create($subjectName, $classId, $subjectCode);
        header("Location: subjects.php?added=1");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subjects - Student Results System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-50">
    <aside class="fixed left-0 top-0 h-full w-64 bg-gradient-to-b from-indigo-900 to-indigo-800 text-white z-50">
        <div class="p-6">
            <div class="flex items-center gap-3 mb-8">
                <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center">
                    <i class="bi bi-mortarboard-fill text-indigo-600 text-lg"></i>
                </div>
                <span class="font-bold text-lg">Results System</span>
            </div>
            <nav class="space-y-2">
                <a href="index.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-indigo-200 hover:bg-white/10 hover:text-white transition-all"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <a href="students.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-indigo-200 hover:bg-white/10 hover:text-white transition-all"><i class="bi bi-people"></i> Students</a>
                <a href="subjects.php" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white/20 text-white"><i class="bi bi-book"></i> Subjects</a>
                <a href="classes.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-indigo-200 hover:bg-white/10 hover:text-white transition-all"><i class="bi bi-grid-3x3-gap"></i> Classes</a>
                <a href="results.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-indigo-200 hover:bg-white/10 hover:text-white transition-all"><i class="bi bi-clipboard-data"></i> Results</a>
                <a href="teachers.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-indigo-200 hover:bg-white/10 hover:text-white transition-all"><i class="bi bi-person-badge"></i> Teachers</a>
            </nav>
        </div>
        <div class="absolute bottom-0 left-0 right-0 p-6 border-t border-white/10">
            <a href="../../logout.php" class="flex items-center gap-3 px-4 py-2 text-indigo-200 hover:text-white transition-all"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
    </aside>
    
    <main class="ml-64 p-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Subjects</h1>
                <p class="text-gray-500 mt-1">Manage all subjects</p>
            </div>
            <button onclick="document.getElementById('addModal').classList.remove('hidden')" class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-500/30">
                <i class="bi bi-plus-circle me-2"></i>Add Subject
            </button>
        </div>
        
        <?php if (isset($_GET['deleted'])): ?>
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-700"><i class="bi bi-check-circle me-2"></i>Subject deleted!</div>
        <?php endif; ?>
        <?php if (isset($_GET['added'])): ?>
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-700"><i class="bi bi-check-circle me-2"></i>Subject added!</div>
        <?php endif; ?>
        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Subject Name</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Code</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Class</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php foreach ($subjects as $s): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-900"><?php echo htmlspecialchars($s['subject_name']); ?></td>
                        <td class="px-6 py-4 text-gray-500"><?php echo htmlspecialchars($s['subject_code'] ?? '-'); ?></td>
                        <td class="px-6 py-4 text-gray-700"><?php echo htmlspecialchars($s['class_name']); ?></td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <a href="?delete=<?php echo $s['id']; ?>" onclick="return confirm('Delete this subject?')" class="w-9 h-9 bg-red-100 text-red-600 rounded-lg flex items-center justify-center hover:bg-red-200 transition-all">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
    
    <!-- Add Modal -->
    <div id="addModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-8 mx-4">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold text-gray-900">Add New Subject</h2>
                <button onclick="document.getElementById('addModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <i class="bi bi-x-lg text-xl"></i>
                </button>
            </div>
            <form method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Subject Name *</label>
                    <input type="text" name="subject_name" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Subject Code</label>
                    <input type="text" name="subject_code" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Class *</label>
                    <select name="class_id" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none">
                        <option value="">Select Class</option>
                        <?php foreach ($classes as $c): ?>
                        <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['class_name'] . ' - ' . $c['section']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded-xl font-semibold hover:bg-indigo-700 transition-all">Add Subject</button>
            </form>
        </div>
    </div>
    
    <footer class="ml-64 text-center py-6 text-gray-500 text-sm border-t border-gray-200">
        Developed by <span class="font-semibold text-indigo-600">swiftNova Technologies</span>
    </footer>
</body>
</html>
