<?php
/**
 * Модель дипломов
 */

require_once __DIR__ . '/Database.php';

class Diploma {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function generateVerificationCode() {
        return bin2hex(random_bytes(32));
    }

    public function generateDiplomaNumber($prefix = 'PT') {
        $config = require __DIR__ . '/../../config/config.php';
        $prefix = $config['upload']['diploma_prefix'] ?? $prefix;
        
        $lastNumber = $this->db->fetchOne(
            "SELECT diploma_number FROM diplomas 
             WHERE diploma_number LIKE :prefix 
             ORDER BY id DESC LIMIT 1",
            ['prefix' => $prefix . '%']
        );

        if ($lastNumber) {
            $number = (int)substr($lastNumber['diploma_number'], strlen($prefix)) + 1;
        } else {
            $number = 1;
        }

        return $prefix . str_pad($number, 6, '0', STR_PAD_LEFT);
    }

    public function create($resultId, $diplomaType, $filePath) {
        $diplomaNumber = $this->generateDiplomaNumber();
        $verificationCode = $this->generateVerificationCode();

        return $this->db->insert('diplomas', [
            'result_id' => $resultId,
            'diploma_number' => $diplomaNumber,
            'diploma_type' => $diplomaType,
            'file_path' => $filePath,
            'verification_code' => $verificationCode
        ]);
    }

    public function findByVerificationCode($code) {
        return $this->db->fetchOne(
            "SELECT d.*, r.prize_place, r.total_score, r.rank,
                    a.team_name, u.first_name, u.last_name,
                    c.name as category_name, e.title as event_title,
                    e.start_date as event_date
             FROM diplomas d
             JOIN results r ON d.result_id = r.id
             JOIN applications a ON r.application_id = a.id
             JOIN users u ON a.user_id = u.id
             LEFT JOIN categories c ON r.category_id = c.id
             JOIN events e ON r.event_id = e.id
             WHERE d.verification_code = :code",
            ['code' => $code]
        );
    }

    public function findByDiplomaNumber($number) {
        return $this->db->fetchOne(
            "SELECT d.*, r.prize_place, r.total_score, r.rank,
                    a.team_name, u.first_name, u.last_name,
                    c.name as category_name, e.title as event_title
             FROM diplomas d
             JOIN results r ON d.result_id = r.id
             JOIN applications a ON r.application_id = a.id
             JOIN users u ON a.user_id = u.id
             LEFT JOIN categories c ON r.category_id = c.id
             JOIN events e ON r.event_id = e.id
             WHERE d.diploma_number = :number",
            ['number' => $number]
        );
    }

    public function logVerification($diplomaId, $code, $isValid, $ipAddress = null, $userAgent = null) {
        return $this->db->insert('diploma_verifications', [
            'diploma_id' => $diplomaId,
            'verification_code' => $code,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
            'is_valid' => $isValid
        ]);
    }

    public function getByResult($resultId) {
        return $this->db->fetchOne(
            "SELECT * FROM diplomas WHERE result_id = :result_id",
            ['result_id' => $resultId]
        );
    }

    public function getByEvent($eventId) {
        return $this->db->fetchAll(
            "SELECT d.*, r.prize_place, r.total_score,
                    a.team_name, u.first_name, u.last_name,
                    c.name as category_name
             FROM diplomas d
             JOIN results r ON d.result_id = r.id
             JOIN applications a ON r.application_id = a.id
             JOIN users u ON a.user_id = u.id
             LEFT JOIN categories c ON r.category_id = c.id
             WHERE r.event_id = :event_id
             ORDER BY d.issued_at DESC",
            ['event_id' => $eventId]
        );
    }

    public function updateFilePath($id, $filePath) {
        return $this->db->update('diplomas',
            ['file_path' => $filePath],
            'id = :id',
            ['id' => $id]
        );
    }

    public function getStatistics($eventId = null) {
        $sql = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN diploma_type = 'winner_1' THEN 1 ELSE 0 END) as first_place,
                    SUM(CASE WHEN diploma_type = 'winner_2' THEN 1 ELSE 0 END) as second_place,
                    SUM(CASE WHEN diploma_type = 'winner_3' THEN 1 ELSE 0 END) as third_place,
                    SUM(CASE WHEN diploma_type = 'participant' THEN 1 ELSE 0 END) as participants
                FROM diplomas d
                JOIN results r ON d.result_id = r.id";

        $params = [];
        if ($eventId) {
            $sql .= " WHERE r.event_id = :event_id";
            $params['event_id'] = $eventId;
        }

        return $this->db->fetchOne($sql, $params);
    }
}
