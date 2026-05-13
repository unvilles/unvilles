<?php
/**
 * Модель пользователя
 */

require_once __DIR__ . '/Database.php';

class User {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findByEmail($email) {
        return $this->db->fetchOne(
            "SELECT * FROM users WHERE email = :email",
            ['email' => $email]
        );
    }

    public function findById($id) {
        return $this->db->fetchOne(
            "SELECT id, email, first_name, last_name, phone, role, avatar_path, is_active, created_at 
             FROM users WHERE id = :id",
            ['id' => $id]
        );
    }

    public function create($data) {
        $userData = [
            'email' => $data['email'],
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'phone' => $data['phone'] ?? null,
            'role' => $data['role'] ?? 'participant'
        ];

        return $this->db->insert('users', $userData);
    }

    public function update($id, $data) {
        $allowedFields = ['first_name', 'last_name', 'phone', 'avatar_path'];
        $updateData = [];

        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $updateData[$field] = $data[$field];
            }
        }

        if (empty($updateData)) {
            return 0;
        }

        return $this->db->update('users', $updateData, 'id = :id', ['id' => $id]);
    }

    public function updatePassword($id, $password) {
        return $this->db->update('users', 
            ['password_hash' => password_hash($password, PASSWORD_DEFAULT)], 
            'id = :id', 
            ['id' => $id]
        );
    }

    public function verifyPassword($email, $password) {
        $user = $this->findByEmail($email);
        
        if (!$user) {
            return false;
        }

        if (!password_verify($password, $user['password_hash'])) {
            return false;
        }

        if (!$user['is_active']) {
            return false;
        }

        return $user;
    }

    public function getAll($limit = 50, $offset = 0, $role = null) {
        $sql = "SELECT id, email, first_name, last_name, phone, role, is_active, created_at 
                FROM users";
        
        $params = [];
        if ($role) {
            $sql .= " WHERE role = :role";
            $params['role'] = $role;
        }
        
        $sql .= " ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
        
        return $this->db->fetchAll($sql, array_merge($params, [
            'limit' => (int)$limit,
            'offset' => (int)$offset
        ]));
    }

    public function getCount($role = null) {
        $sql = "SELECT COUNT(*) as count FROM users";
        $params = [];
        
        if ($role) {
            $sql .= " WHERE role = :role";
            $params['role'] = $role;
        }
        
        return $this->db->fetchOne($sql, $params)['count'];
    }

    public function deactivate($id) {
        return $this->db->update('users', 
            ['is_active' => false], 
            'id = :id', 
            ['id' => $id]
        );
    }

    public function activate($id) {
        return $this->db->update('users', 
            ['is_active' => true], 
            'id = :id', 
            ['id' => $id]
        );
    }
}
