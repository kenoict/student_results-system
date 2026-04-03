<?php
/**
 * Student Class - Handles student management
 * CRUD operations for student records
 */
class Student {
    private $db;

    public function __construct() {
        global $conn;
        $this->db = $conn;
    }

    /**
     * Create a new student
     */
    public function create($studentId, $name, $classId, $email = null, $gender = 'male', $phone = null) {
        $sql = "INSERT INTO students (student_id, name, class_id, email, gender, phone, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, NOW())";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$studentId, $name, $classId, $email, $gender, $phone]);
        return $this->db->lastInsertId();
    }

    /**
     * Get all students with class information
     */
    public function getAll() {
        $sql = "SELECT s.*, c.class_name, c.section 
                FROM students s 
                LEFT JOIN classes c ON s.class_id = c.id 
                ORDER BY c.class_name, c.section, s.name";
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Get students by class
     */
    public function getByClass($classId) {
        $sql = "SELECT * FROM students WHERE class_id = ? ORDER BY name";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$classId]);
        return $stmt->fetchAll();
    }

    /**
     * Get student by ID
     */
    public function getById($id) {
        $sql = "SELECT s.*, c.class_name, c.section 
                FROM students s 
                LEFT JOIN classes c ON s.class_id = c.id 
                WHERE s.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Update student
     */
    public function update($id, $data) {
        $fields = [];
        $params = [];
        
        foreach ($data as $key => $value) {
            if ($key !== 'id') {
                $fields[] = "{$key} = ?";
                $params[] = $value;
            }
        }
        $params[] = $id;

        $sql = "UPDATE students SET " . implode(', ', $fields) . " WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Delete student
     */
    public function delete($id) {
        $sql = "DELETE FROM results WHERE student_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        $sql = "DELETE FROM students WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }

    /**
     * Search students
     */
    public function search($term = '') {
        $sql = "SELECT s.*, c.class_name, c.section 
                FROM students s 
                LEFT JOIN classes c ON s.class_id = c.id 
                WHERE s.name LIKE ? OR s.student_id LIKE ? OR s.email LIKE ?
                ORDER BY c.class_name, s.name";
        $stmt = $this->db->prepare($sql);
        $search = "%{$term}%";
        $stmt->execute([$search, $search, $search]);
        return $stmt->fetchAll();
    }

    /**
     * Count total students
     */
    public function count() {
        $sql = "SELECT COUNT(*) FROM students";
        return (int) $this->db->query($sql)->fetchColumn();
    }

    /**
     * Generate unique student ID
     */
    public function generateStudentId() {
        $year = date('Y');
        $sql = "SELECT MAX(CAST(SUBSTRING(student_id, 4) AS UNSIGNED)) as max_id 
                FROM students WHERE student_id LIKE 'STU%'";
        $result = $this->db->query($sql)->fetch();
        $nextNum = ($result['max_id'] ?? 0) + 1;
        return 'STU' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Check if student_id exists
     */
    public function existsByStudentId($studentId, $excludeId = null) {
        if ($excludeId) {
            $sql = "SELECT COUNT(*) FROM students WHERE student_id = ? AND id != ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$studentId, $excludeId]);
        } else {
            $sql = "SELECT COUNT(*) FROM students WHERE student_id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$studentId]);
        }
        return $stmt->fetchColumn() > 0;
    }
}
?>
