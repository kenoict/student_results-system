<?php
/**
 * ClassModel Class - Handles class management
 */
class ClassModel {
    private $db;

    public function __construct() {
        global $conn;
        $this->db = $conn;
    }

    /**
     * Create a new class
     */
    public function create($className, $section, $description = null) {
        $sql = "INSERT INTO classes (class_name, section, description) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$className, $section, $description]);
        return $this->db->lastInsertId();
    }

    /**
     * Get all classes
     */
    public function getAll() {
        $sql = "SELECT c.*, 
                (SELECT COUNT(*) FROM students WHERE class_id = c.id) as student_count,
                (SELECT COUNT(*) FROM subjects WHERE class_id = c.id) as subject_count
                FROM classes c 
                ORDER BY c.class_name, c.section";
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Get class by ID
     */
    public function getById($id) {
        $sql = "SELECT * FROM classes WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Update class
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

        $sql = "UPDATE classes SET " . implode(', ', $fields) . " WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Delete class
     */
    public function delete($id) {
        $sql = "DELETE FROM classes WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }

    /**
     * Get students in a class
     */
    public function getStudents($classId) {
        $sql = "SELECT * FROM students WHERE class_id = ? ORDER BY name";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$classId]);
        return $stmt->fetchAll();
    }

    /**
     * Count students in a class
     */
    public function countStudents($classId) {
        $sql = "SELECT COUNT(*) FROM students WHERE class_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$classId]);
        return (int) $stmt->fetchColumn();
    }
}
?>
