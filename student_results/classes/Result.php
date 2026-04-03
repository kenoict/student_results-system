<?php
/**
 * Result Class - Handles student results and grade calculation
 * Calculates grades based on percentage
 */
class Result {
    private $db;

    public function __construct() {
        global $conn;
        $this->db = $conn;
    }

    /**
     * Calculate grade based on marks (percentage)
     * 90-100% = A, 80-89% = B, 70-79% = C, 60-69% = D, Below 60% = F
     */
    public static function calculateGrade($marks) {
        if ($marks >= 90) return 'A';
        if ($marks >= 80) return 'B';
        if ($marks >= 70) return 'C';
        if ($marks >= 60) return 'D';
        return 'F';
    }

    /**
     * Get grade color for Bootstrap classes
     */
    public static function getGradeColor($grade) {
        $colors = [
            'A' => 'success',
            'B' => 'info',
            'C' => 'warning',
            'D' => 'secondary',
            'F' => 'danger'
        ];
        return $colors[$grade] ?? 'secondary';
    }

    /**
     * Add a new result
     */
    public function add($studentId, $subjectId, $marks) {
        $grade = self::calculateGrade($marks);
        
        $sql = "INSERT INTO results (student_id, subject_id, marks_obtained, grade, created_at) 
                VALUES (?, ?, ?, ?, NOW())";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$studentId, $subjectId, $marks, $grade]);
        return $this->db->lastInsertId();
    }

    /**
     * Update result marks
     */
    public function update($id, $marks) {
        $grade = self::calculateGrade($marks);
        
        $sql = "UPDATE results SET marks_obtained = ?, grade = ?, updated_at = NOW() WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$marks, $grade, $id]);
    }

    /**
     * Update or insert result (upsert)
     */
    public function upsert($studentId, $subjectId, $marks) {
        $grade = self::calculateGrade($marks);
        
        // Check if result exists
        $sql = "SELECT id FROM results WHERE student_id = ? AND subject_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$studentId, $subjectId]);
        $existing = $stmt->fetch();
        
        if ($existing) {
            // Update existing
            $sql = "UPDATE results SET marks_obtained = ?, grade = ?, updated_at = NOW() WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$marks, $grade, $existing['id']]);
        } else {
            // Insert new
            $sql = "INSERT INTO results (student_id, subject_id, marks_obtained, grade) VALUES (?, ?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$studentId, $subjectId, $marks, $grade]);
            return $this->db->lastInsertId();
        }
    }

    /**
     * Delete result
     */
    public function delete($id) {
        $sql = "DELETE FROM results WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }

    /**
     * Get result by ID
     */
    public function getById($id) {
        $sql = "SELECT r.*, s.name as student_name, s.student_id, 
                       sub.subject_name, c.class_name, c.section
                FROM results r
                JOIN students s ON r.student_id = s.id
                JOIN subjects sub ON r.subject_id = sub.id
                JOIN classes c ON s.class_id = c.id
                WHERE r.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Get results by student
     */
    public function getByStudent($studentId) {
        $sql = "SELECT r.*, sub.subject_name, sub.id as subject_id
                FROM results r
                JOIN subjects sub ON r.subject_id = sub.id
                WHERE r.student_id = ?
                ORDER BY sub.subject_name";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$studentId]);
        return $stmt->fetchAll();
    }

    /**
     * Get results by class
     */
    public function getByClass($classId) {
        $sql = "SELECT r.*, s.name as student_name, s.student_id,
                       sub.subject_name
                FROM results r
                JOIN students s ON r.student_id = s.id
                JOIN subjects sub ON r.subject_id = sub.id
                WHERE s.class_id = ?
                ORDER BY s.name, sub.subject_name";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$classId]);
        return $stmt->fetchAll();
    }

    /**
     * Get all results with details
     */
    public function getAll() {
        $sql = "SELECT r.*, s.name as student_name, s.student_id,
                       sub.subject_name, c.class_name, c.section
                FROM results r
                JOIN students s ON r.student_id = s.id
                JOIN subjects sub ON r.subject_id = sub.id
                JOIN classes c ON s.class_id = c.id
                ORDER BY c.class_name, s.name, sub.subject_name";
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Get student's summary statistics
     */
    public function getStudentSummary($studentId) {
        $sql = "SELECT 
                    COUNT(*) as total_subjects,
                    SUM(marks_obtained) as total_marks,
                    AVG(marks_obtained) as avg_marks,
                    MAX(marks_obtained) as max_marks,
                    MIN(marks_obtained) as min_marks,
                    SUM(CASE WHEN grade = 'F' THEN 1 ELSE 0 END) as failed_count,
                    SUM(CASE WHEN grade != 'F' THEN 1 ELSE 0 END) as passed_count
                FROM results WHERE student_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$studentId]);
        $summary = $stmt->fetch();

        $summary['percentage'] = $summary['total_subjects'] > 0 
            ? round($summary['avg_marks'], 1) 
            : 0;

        return $summary;
    }

    /**
     * Count total results
     */
    public function count() {
        $sql = "SELECT COUNT(*) FROM results";
        return (int) $this->db->query($sql)->fetchColumn();
    }

    /**
     * Get overall statistics
     */
    public function getOverallStats() {
        $sql = "SELECT 
                    COUNT(*) as total_results,
                    SUM(CASE WHEN grade != 'F' THEN 1 ELSE 0 END) as passed,
                    SUM(CASE WHEN grade = 'F' THEN 1 ELSE 0 END) as failed,
                    AVG(marks_obtained) as avg_marks
                FROM results";
        return $this->db->query($sql)->fetch();
    }

    /**
     * Get top performers
     */
    public function getTopPerformers($limit = 10) {
        $sql = "SELECT 
                    s.id, s.name, s.student_id,
                    c.class_name, c.section,
                    AVG(r.marks_obtained) as avg_marks
                FROM results r
                JOIN students s ON r.student_id = s.id
                JOIN classes c ON s.class_id = c.id
                GROUP BY s.id
                HAVING COUNT(r.id) >= 1
                ORDER BY avg_marks DESC
                LIMIT $limit";
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Get pass/fail stats by class
     */
    public function getPassFailByClass($classId = null) {
        $sql = "SELECT 
                    c.id as class_id,
                    c.class_name,
                    c.section,
                    COUNT(DISTINCT r.student_id) as total_students,
                    SUM(CASE WHEN r.grade != 'F' THEN 1 ELSE 0 END) as passed,
                    SUM(CASE WHEN r.grade = 'F' THEN 1 ELSE 0 END) as failed,
                    AVG(r.marks_obtained) as avg_marks
                FROM results r
                JOIN students s ON r.student_id = s.id
                JOIN classes c ON s.class_id = c.id";
        
        if ($classId) {
            $sql .= " WHERE s.class_id = $classId";
        }
        
        $sql .= " GROUP BY c.id ORDER BY c.class_name";
        return $this->db->query($sql)->fetchAll();
    }
}
?>
