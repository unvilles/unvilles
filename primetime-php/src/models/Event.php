<?php
/**
 * Модель мероприятия
 */

require_once __DIR__ . '/Database.php';

class Event {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll($status = null, $limit = 50, $offset = 0) {
        $sql = "SELECT e.*, u.first_name, u.last_name as organizer_name 
                FROM events e 
                JOIN users u ON e.organizer_id = u.id";
        
        $params = [];
        if ($status) {
            $sql .= " WHERE e.status = :status";
            $params['status'] = $status;
        }
        
        $sql .= " ORDER BY e.start_date DESC LIMIT :limit OFFSET :offset";
        
        return $this->db->fetchAll($sql, array_merge($params, [
            'limit' => (int)$limit,
            'offset' => (int)$offset
        ]));
    }

    public function findById($id) {
        return $this->db->fetchOne(
            "SELECT e.*, u.first_name, u.last_name as organizer_name 
             FROM events e 
             JOIN users u ON e.organizer_id = u.id 
             WHERE e.id = :id",
            ['id' => $id]
        );
    }

    public function create($data) {
        $eventData = [
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'location' => $data['location'] ?? null,
            'address' => $data['address'] ?? null,
            'organizer_id' => $data['organizer_id'],
            'status' => $data['status'] ?? 'draft',
            'max_participants' => $data['max_participants'] ?? null,
            'registration_deadline' => $data['registration_deadline'] ?? null
        ];

        return $this->db->insert('events', $eventData);
    }

    public function update($id, $data) {
        $allowedFields = [
            'title', 'description', 'start_date', 'end_date', 'location', 
            'address', 'status', 'max_participants', 'registration_deadline',
            'logo_path', 'banner_path', 'rules_document_path'
        ];
        
        $updateData = [];
        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $updateData[$field] = $data[$field];
            }
        }

        if (empty($updateData)) {
            return 0;
        }

        return $this->db->update('events', $updateData, 'id = :id', ['id' => $id]);
    }

    public function delete($id) {
        return $this->db->delete('events', 'id = :id', ['id' => $id]);
    }

    public function getUpcoming($limit = 10) {
        return $this->db->fetchAll(
            "SELECT e.*, u.first_name, u.last_name as organizer_name 
             FROM events e 
             JOIN users u ON e.organizer_id = u.id 
             WHERE e.status IN ('published', 'registration_open') 
               AND e.start_date >= CURDATE() 
             ORDER BY e.start_date ASC 
             LIMIT :limit",
            ['limit' => (int)$limit]
        );
    }

    public function getByOrganizer($organizerId, $limit = 50, $offset = 0) {
        return $this->db->fetchAll(
            "SELECT * FROM events 
             WHERE organizer_id = :organizer_id 
             ORDER BY created_at DESC 
             LIMIT :limit OFFSET :offset",
            [
                'organizer_id' => $organizerId,
                'limit' => (int)$limit,
                'offset' => (int)$offset
            ]
        );
    }

    public function getCount($status = null) {
        $sql = "SELECT COUNT(*) as count FROM events";
        $params = [];
        
        if ($status) {
            $sql .= " WHERE status = :status";
            $params['status'] = $status;
        }
        
        return $this->db->fetchOne($sql, $params)['count'];
    }

    public function updateStatus($id, $status) {
        return $this->db->update('events', 
            ['status' => $status], 
            'id = :id', 
            ['id' => $id]
        );
    }

    public function search($query, $limit = 20) {
        return $this->db->fetchAll(
            "SELECT e.*, u.first_name, u.last_name as organizer_name 
             FROM events e 
             JOIN users u ON e.organizer_id = u.id 
             WHERE e.title LIKE :query OR e.description LIKE :query OR e.location LIKE :query 
             ORDER BY e.start_date DESC 
             LIMIT :limit",
            ['query' => "%{$query}%", 'limit' => (int)$limit]
        );
    }
}
