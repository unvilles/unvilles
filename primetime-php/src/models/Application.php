<?php
/**
 * Модель заявки участника
 */

require_once __DIR__ . '/Database.php';

class Application {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function create($data) {
        $appData = [
            'event_id' => $data['event_id'],
            'category_id' => $data['category_id'] ?? null,
            'user_id' => $data['user_id'],
            'team_name' => $data['team_name'] ?? null,
            'participant_count' => $data['participant_count'] ?? 1
        ];

        return $this->db->insert('applications', $appData);
    }

    public function findById($id) {
        return $this->db->fetchOne(
            "SELECT a.*, e.title as event_title, c.name as category_name,
                    u.first_name, u.last_name
             FROM applications a
             JOIN events e ON a.event_id = e.id
             LEFT JOIN categories c ON a.category_id = c.id
             JOIN users u ON a.user_id = u.id
             WHERE a.id = :id",
            ['id' => $id]
        );
    }

    public function getByUser($userId, $eventId = null) {
        $sql = "SELECT a.*, e.title as event_title, c.name as category_name
                FROM applications a
                JOIN events e ON a.event_id = e.id
                LEFT JOIN categories c ON a.category_id = c.id
                WHERE a.user_id = :user_id";
        
        $params = ['user_id' => $userId];
        
        if ($eventId) {
            $sql .= " AND a.event_id = :event_id";
            $params['event_id'] = $eventId;
        }
        
        $sql .= " ORDER BY a.submission_date DESC";
        
        return $this->db->fetchAll($sql, $params);
    }

    public function getByEvent($eventId, $status = null, $categoryId = null) {
        $sql = "SELECT a.*, u.first_name, u.last_name, u.email, u.phone,
                       c.name as category_name
                FROM applications a
                JOIN users u ON a.user_id = u.id
                LEFT JOIN categories c ON a.category_id = c.id
                WHERE a.event_id = :event_id";
        
        $params = ['event_id' => $eventId];
        
        if ($status) {
            $sql .= " AND a.status = :status";
            $params['status'] = $status;
        }
        
        if ($categoryId) {
            $sql .= " AND a.category_id = :category_id";
            $params['category_id'] = $categoryId;
        }
        
        $sql .= " ORDER BY a.submission_date ASC";
        
        return $this->db->fetchAll($sql, $params);
    }

    public function updateStatus($id, $status, $reviewedBy = null, $rejectionReason = null) {
        $data = ['status' => $status, 'review_date' => date('Y-m-d H:i:s')];
        
        if ($reviewedBy) {
            $data['reviewed_by'] = $reviewedBy;
        }
        
        if ($rejectionReason) {
            $data['rejection_reason'] = $rejectionReason;
        }
        
        return $this->db->update('applications', $data, 'id = :id', ['id' => $id]);
    }

    public function getCountByEvent($eventId, $status = null) {
        $sql = "SELECT COUNT(*) as count FROM applications WHERE event_id = :event_id";
        $params = ['event_id' => $eventId];
        
        if ($status) {
            $sql .= " AND status = :status";
            $params['status'] = $status;
        }
        
        return $this->db->fetchOne($sql, $params)['count'];
    }

    public function exists($userId, $eventId, $categoryId = null) {
        $sql = "SELECT COUNT(*) as count FROM applications 
                WHERE user_id = :user_id AND event_id = :event_id";
        $params = ['user_id' => $userId, 'event_id' => $eventId];
        
        if ($categoryId) {
            $sql .= " AND category_id = :category_id";
            $params['category_id'] = $categoryId;
        }
        
        return $this->db->fetchOne($sql, $params)['count'] > 0;
    }

    public function addFile($applicationId, $fileType, $fileName, $filePath, $fileSize, $mimeType) {
        return $this->db->insert('application_files', [
            'application_id' => $applicationId,
            'file_type' => $fileType,
            'file_name' => $fileName,
            'file_path' => $filePath,
            'file_size' => $fileSize,
            'mime_type' => $mimeType
        ]);
    }

    public function getFiles($applicationId) {
        return $this->db->fetchAll(
            "SELECT * FROM application_files WHERE application_id = :application_id",
            ['application_id' => $applicationId]
        );
    }

    public function deleteFile($fileId) {
        return $this->db->delete('application_files', 'id = :id', ['id' => $fileId]);
    }

    public function withdraw($id) {
        return $this->db->update('applications', 
            ['status' => 'withdrawn'], 
            'id = :id', 
            ['id' => $id]
        );
    }
}
