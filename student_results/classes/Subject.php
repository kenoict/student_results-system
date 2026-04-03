<?php
/**
 * Subject Class - Handles subject management
 */
class Subject {
    private $db;

    public function __construct() {
        global $conn;
        $this->db = $conn;
    }

    /**
     * Create a new subject
     */
    public function create($subjectName, $classId, $subjectCode = null) {
        $sql = "INSERT INTO subjects (subject_name, class_id, subject_code) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$subjectName, $classId, $subjectCode]);
        return $this->db->lastInsertId();
    }

    /**
     * Get all subjects with class info
     */
    public function getAll() {
        $sql = "SELECT s.*, c.class_name 
                FROM subjects s 
                LEFT JOIN classes c ON s.class_id = c.id 
                ORDER BY c.class_name, s.subject_name";
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Get subjects by class
     */
    public function getByClass($classId) {
        $sql = "SELECT * FROM subjects WHERE class_id = ? ORDER BY subject_name";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$classId]);
        return $stmt->fetchAll();
    }

    /**
     * Get subject by ID
     */
    public function getById($id) {
        $sql = "SELECT s.*, c.class_name 
                FROM subjects s 
                LEFT JOIN classes c ON s.class_id = c.id 
                WHERE s.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Update subject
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

        $sql = "UPDATE subjects SET " . implode(', ', $fields) . " WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Delete subject
     */
    public function delete($id) {
        $sql = "DELETE FROM subjects WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }

    /**
     * Count total subjects
     */
    public function count() {
        $sql = "SELECT COUNT(*) FROM subjects";
        return (int) $this->db->query($sql)->fetchColumn();
    }
}
?>
