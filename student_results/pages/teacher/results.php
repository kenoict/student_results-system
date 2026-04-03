<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['user_role'] !== 'teacher') {
    header("Location: ../../login.php");
    exit();
}
require_once '../../config/database.php';
require_once '../../classes/Result.php';

$result = new Result();
$results = $result->getAll();

if (isset($_GET['update'])) {
    $id = $_GET['id'];
    $marks = $_GET['marks'];
    if ($id && is_numeric($marks)) {
        $result->update($id, $marks);
        header("Location: results.php?updated=1");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Results - Student Results System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-50">
    <aside class="fixed left-0 top-0 h-full w-64 bg-gradient-to-b from-emerald-900 to-emerald-800 text-white z-50">
        <div class="p-6">
            <div class="flex items-center gap-3 mb-8">
                <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center">
                    <i class="bi bi-mortarboard-fill text-emerald-600 text-lg"></i>
                </div>
                <span class="font-bold text-lg">Teacher Panel</span>
            </div>
            <nav class="space-y-2">
                <a href="index.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-emerald-200 hover:bg-white/10 hover:text-white transition-all"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <a href="enter_marks.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-emerald-200 hover:bg-white/10 hover:text-white transition-all"><i class="bi bi-pencil-square"></i> Enter Marks</a>
                <a href="results.php" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white/20 text-white"><i class="bi bi-clipboard-data"></i> View Results</a>
            </nav>
        </div>
        <div class="absolute bottom-0 left-0 right-0 p-6 border-t border-white/10">
            <a href="../../logout.php" class="flex items-center gap-3 px-4 py-2 text-emerald-200 hover:text-white transition-all"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
    </aside>
    
    <main class="ml-64 p-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">All Results</h1>
            <p class="text-gray-500 mt-1">View and update student results</p>
        </div>
        
        <?php if (isset($_GET['updated'])): ?>
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-700"><i class="bi bi-check-circle me-2"></i>Result updated!</div>
        <?php endif; ?>
        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Student</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Subject</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Class</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Marks</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Grade</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php foreach ($results as $r): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-900"><?php echo htmlspecialchars($r['student_name']); ?></div>
                            <div class="text-xs text-gray-500"><?php echo htmlspecialchars($r['student_id']); ?></div>
                        </td>
                        <td class="px-6 py-4 text-gray-700"><?php echo htmlspecialchars($r['subject_name']); ?></td>
                        <td class="px-6 py-4 text-gray-500"><?php echo htmlspecialchars($r['class_name']); ?></td>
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
                            <button onclick="editResult(<?php echo $r['id']; ?>, <?php echo $r['marks_obtained']; ?>)" class="w-9 h-9 bg-emerald-100 text-emerald-600 rounded-lg flex items-center justify-center hover:bg-emerald-200 transition-all">
                                <i class="bi bi-pencil"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
    
    <!-- Edit Modal -->
    <div id="editModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-8 mx-4">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold text-gray-900">Update Marks</h2>
                <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600"><i class="bi bi-x-lg text-xl"></i></button>
            </div>
            <form id="editForm" class="space-y-4">
                <input type="hidden" name="id" id="editId">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">New Marks (0-100)</label>
                    <input type="number" name="marks" id="editMarks" min="0" max="100" step="0.01" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none">
                </div>
                <button type="submit" class="w-full bg-emerald-600 text-white py-3 rounded-xl font-semibold hover:bg-emerald-700 transition-all">Update</button>
            </form>
        </div>
    </div>
    
    <footer class="ml-64 text-center py-6 text-gray-500 text-sm border-t border-gray-200">
        Developed by <span class="font-semibold text-emerald-600">swiftNova Technologies</span>
    </footer>
    
    <script>
    function editResult(id, marks) {
        document.getElementById('editId').value = id;
        document.getElementById('editMarks').value = marks;
        document.getElementById('editModal').classList.remove('hidden');
    }
    
    function closeModal() {
        document.getElementById('editModal').classList.add('hidden');
    }
    
    document.getElementById('editForm').onsubmit = function(e) {
        e.preventDefault();
        const id = document.getElementById('editId').value;
        const marks = document.getElementById('editMarks').value;
        window.location.href = `?update=1&id=${id}&marks=${marks}`;
    };
    </script>
</body>
</html>
