<?php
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
$subject = new Subject();
$result = new Result();
$classModel = new ClassModel();

$students = $student->getAll();
$subjects = $subject->getAll();
$classes = $classModel->getAll();

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentId = $_POST['student_id'] ?? '';
    $subjectId = $_POST['subject_id'] ?? '';
    $marks = $_POST['marks'] ?? 0;
    
    if (!empty($studentId) && !empty($subjectId) && is_numeric($marks)) {
        $result->upsert($studentId, $subjectId, $marks);
        $success = 'Result saved successfully!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enter Marks - Student Results System</title>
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
                <a href="enter_marks.php" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white/20 text-white"><i class="bi bi-pencil-square"></i> Enter Marks</a>
                <a href="results.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-emerald-200 hover:bg-white/10 hover:text-white transition-all"><i class="bi bi-clipboard-data"></i> View Results</a>
            </nav>
        </div>
        <div class="absolute bottom-0 left-0 right-0 p-6 border-t border-white/10">
            <a href="../../logout.php" class="flex items-center gap-3 px-4 py-2 text-emerald-200 hover:text-white transition-all"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
    </aside>
    
    <main class="ml-64 p-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Enter Student Marks</h1>
            <p class="text-gray-500 mt-1">Select student, subject, and enter their marks</p>
        </div>
        
        <?php if ($success): ?>
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-700 flex items-center gap-2">
            <i class="bi bi-check-circle text-xl"></i> <?php echo $success; ?>
        </div>
        <?php endif; ?>
        
        <div class="max-w-2xl">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                <form method="POST" class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Select Student *</label>
                        <select name="student_id" required onchange="filterSubjects(this.value)" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none">
                            <option value="">-- Select Student --</option>
                            <?php foreach ($students as $s): ?>
                            <option value="<?php echo $s['id']; ?>" data-class="<?php echo $s['class_id']; ?>">
                                <?php echo htmlspecialchars($s['student_id'] . ' - ' . $s['name'] . ' (' . $s['class_name'] . ')'); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Select Subject *</label>
                        <select name="subject_id" id="subjectSelect" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none">
                            <option value="">-- Select Subject --</option>
                            <?php foreach ($subjects as $s): ?>
                            <option value="<?php echo $s['id']; ?>" data-class="<?php echo $s['class_id']; ?>">
                                <?php echo htmlspecialchars($s['subject_name']); ?> (<?php echo $s['class_name']; ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Marks Obtained (0-100) *</label>
                        <input type="number" name="marks" min="0" max="100" step="0.01" required placeholder="Enter marks" 
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none">
                        <p class="text-xs text-gray-500 mt-2">Grade will be calculated automatically:
                            <span class="inline-flex gap-1 ml-2">
                                <span class="px-2 py-0.5 bg-emerald-100 text-emerald-700 rounded">A (90-100)</span>
                                <span class="px-2 py-0.5 bg-blue-100 text-blue-700 rounded">B (80-89)</span>
                                <span class="px-2 py-0.5 bg-amber-100 text-amber-700 rounded">C (70-79)</span>
                                <span class="px-2 py-0.5 bg-gray-100 text-gray-700 rounded">D (60-69)</span>
                                <span class="px-2 py-0.5 bg-red-100 text-red-700 rounded">F (&lt;60)</span>
                            </span>
                        </p>
                    </div>
                    
                    <button type="submit" class="w-full bg-emerald-600 text-white py-3 rounded-xl font-semibold hover:bg-emerald-700 transition-all shadow-lg shadow-emerald-500/30">
                        <i class="bi bi-check-circle me-2"></i>Save Result
                    </button>
                </form>
            </div>
        </div>
    </main>
    
    <footer class="ml-64 text-center py-6 text-gray-500 text-sm border-t border-gray-200">
        Developed by <span class="font-semibold text-emerald-600">swiftNova Technologies</span>
    </footer>
    
    <script>
    function filterSubjects(studentId) {
        const selected = document.querySelector(`option[value="${studentId}"]`);
        const studentClass = selected ? selected.dataset.class : null;
        const subjectSelect = document.getElementById('subjectSelect');
        
        Array.from(subjectSelect.options).forEach(option => {
            if (option.value === '') return;
            const subjectClass = option.dataset.class;
            option.hidden = studentClass && subjectClass !== studentClass;
        });
        
        subjectSelect.value = '';
    }
    </script>
</body>
</html>
