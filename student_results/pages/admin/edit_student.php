<?php
/**
 * Edit Student Page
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

if (!isset($_GET['id']) || !$data = $student->getById($_GET['id'])) {
    header("Location: students.php");
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentId = trim($_POST['student_id'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $classId = $_POST['class_id'] ?? '';
    $section = trim($_POST['section'] ?? 'A');
    $email = trim($_POST['email'] ?? '');
    $gender = $_POST['gender'] ?? 'male';
    $phone = trim($_POST['phone'] ?? '');
    
    if (empty($studentId) || empty($name) || empty($classId)) {
        $error = 'Please fill in all required fields.';
    } else {
        $student->update($_GET['id'], [
            'student_id' => $studentId,
            'name' => $name,
            'class_id' => $classId,
            'section' => $section,
            'email' => $email,
            'gender' => $gender,
            'phone' => $phone
        ]);
        
        header("Location: students.php?updated=1");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student - Student Results System</title>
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
    
    <main class="ml-64 p-8">
        <div class="max-w-2xl mx-auto">
            <div class="mb-8">
                <a href="students.php" class="text-indigo-600 hover:text-indigo-700 mb-4 inline-flex items-center gap-2">
                    <i class="bi bi-arrow-left"></i> Back to Students
                </a>
                <h1 class="text-3xl font-bold text-gray-900">Edit Student</h1>
                <p class="text-gray-500 mt-1">Update student information</p>
            </div>
            
            <?php if ($error): ?>
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-red-700">
                <i class="bi bi-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
            </div>
            <?php endif; ?>
            
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                <form method="POST" class="space-y-6">
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Student ID *</label>
                            <input type="text" name="student_id" value="<?php echo htmlspecialchars($data['student_id']); ?>" required
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Name *</label>
                            <input type="text" name="name" value="<?php echo htmlspecialchars($data['name']); ?>" required
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Class *</label>
                            <select name="class_id" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none">
                                <?php foreach ($classes as $c): ?>
                                <option value="<?php echo $c['id']; ?>" <?php echo $c['id'] == $data['class_id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($c['class_name'] . ' - ' . $c['section']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Section</label>
                            <input type="text" name="section" value="<?php echo htmlspecialchars($data['section']); ?>" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" name="email" value="<?php echo htmlspecialchars($data['email'] ?? ''); ?>" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Gender</label>
                            <select name="gender" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none">
                                <option value="male" <?php echo $data['gender'] === 'male' ? 'selected' : ''; ?>>Male</option>
                                <option value="female" <?php echo $data['gender'] === 'female' ? 'selected' : ''; ?>>Female</option>
                            </select>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
                        <input type="text" name="phone" value="<?php echo htmlspecialchars($data['phone'] ?? ''); ?>" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none">
                    </div>
                    
                    <div class="flex gap-4 pt-4">
                        <button type="submit" class="bg-indigo-600 text-white px-8 py-3 rounded-xl font-semibold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-500/30">
                            <i class="bi bi-check-circle me-2"></i>Update Student
                        </button>
                        <a href="students.php" class="bg-gray-100 text-gray-700 px-8 py-3 rounded-xl font-semibold hover:bg-gray-200 transition-all">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>
    
    <footer class="ml-64 text-center py-6 text-gray-500 text-sm border-t border-gray-200">
        Developed by <span class="font-semibold text-indigo-600">swiftNova Technologies</span>
    </footer>
</body>
</html>
