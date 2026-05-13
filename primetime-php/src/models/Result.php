<?php
/**
 * Модель результатов и оценок
 */

require_once __DIR__ . '/Database.php';

class Result {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function addScore($scheduleId, $judgeId, $criterionId, $score, $comment = null) {
        return $this->db->insert('scores', [
            'schedule_id' => $scheduleId,
            'judge_id' => $judgeId,
            'criterion_id' => $criterionId,
            'score' => $score,
            'comment' => $comment
        ]);
    }

    public function getScoresBySchedule($scheduleId) {
        return $this->db->fetchAll(
            "SELECT s.*, j.user_id as judge_user_id, u.first_name, u.last_name,
                    c.name as criterion_name, c.max_score
             FROM scores s
             JOIN judges j ON s.judge_id = j.id
             JOIN users u ON j.user_id = u.id
             LEFT JOIN criteria c ON s.criterion_id = c.id
             WHERE s.schedule_id = :schedule_id",
            ['schedule_id' => $scheduleId]
        );
    }

    public function calculateTotalScore($scheduleId) {
        return $this->db->fetchOne(
            "SELECT SUM(s.score * c.weight) as total_score
             FROM scores s
             LEFT JOIN criteria c ON s.criterion_id = c.id
             WHERE s.schedule_id = :schedule_id",
            ['schedule_id' => $scheduleId]
        )['total_score'] ?? 0;
    }

    public function createResult($eventId, $categoryId, $scheduleId, $applicationId, $totalScore, $calculatedBy) {
        return $this->db->insert('results', [
            'event_id' => $eventId,
            'category_id' => $categoryId,
            'schedule_id' => $scheduleId,
            'application_id' => $applicationId,
            'total_score' => $totalScore,
            'calculated_by' => $calculatedBy
        ]);
    }

    public function calculateAndRank($eventId, $categoryId, $calculatedBy) {
        $this->db->beginTransaction();
        
        try {
            // Получаем все выступления для категории
            $schedules = $this->db->fetchAll(
                "SELECT s.id, s.application_id 
                 FROM schedule s
                 JOIN applications a ON s.application_id = a.id
                 WHERE s.event_id = :event_id 
                   AND (s.category_id = :category_id OR :category_id IS NULL)
                   AND s.status = 'completed'",
                ['event_id' => $eventId, 'category_id' => $categoryId]
            );

            foreach ($schedules as $schedule) {
                $totalScore = $this->calculateTotalScore($schedule['id']);
                
                // Проверяем, есть ли уже результат
                $existing = $this->db->fetchOne(
                    "SELECT id FROM results WHERE schedule_id = :schedule_id",
                    ['schedule_id' => $schedule['id']]
                );

                if ($existing) {
                    $this->db->update('results', 
                        ['total_score' => $totalScore], 
                        'id = :id', 
                        ['id' => $existing['id']]
                    );
                } else {
                    $this->createResult(
                        $eventId,
                        $categoryId,
                        $schedule['id'],
                        $schedule['application_id'],
                        $totalScore,
                        $calculatedBy
                    );
                }
            }

            // Ранжирование результатов
            $this->rankResults($eventId, $categoryId);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    private function rankResults($eventId, $categoryId = null) {
        // Получаем результаты, сортированные по баллам
        $sql = "SELECT id, total_score, category_id 
                FROM results 
                WHERE event_id = :event_id";
        $params = ['event_id' => $eventId];

        if ($categoryId) {
            $sql .= " AND category_id = :category_id";
            $params['category_id'] = $categoryId;
        }

        $sql .= " ORDER BY category_id, total_score DESC";

        $results = $this->db->fetchAll($sql, $params);

        $currentCategory = null;
        $rank = 0;

        foreach ($results as &$result) {
            if ($result['category_id'] !== $currentCategory) {
                $currentCategory = $result['category_id'];
                $rank = 1;
            }

            $prizePlace = null;
            $isWinner = false;

            if ($rank === 1) {
                $prizePlace = '1';
                $isWinner = true;
            } elseif ($rank === 2) {
                $prizePlace = '2';
                $isWinner = true;
            } elseif ($rank === 3) {
                $prizePlace = '3';
                $isWinner = true;
            } elseif ($rank <= 10) {
                $prizePlace = 'diploma';
            }

            $this->db->update('results', [
                'rank' => $rank,
                'prize_place' => $prizePlace,
                'is_winner' => $isWinner
            ], 'id = :id', ['id' => $result['id']]);

            $rank++;
        }
    }

    public function getByEvent($eventId, $categoryId = null) {
        $sql = "SELECT r.*, a.team_name, u.first_name, u.last_name,
                       c.name as category_name, e.title as event_title
                FROM results r
                JOIN applications a ON r.application_id = a.id
                JOIN users u ON a.user_id = u.id
                LEFT JOIN categories c ON r.category_id = c.id
                JOIN events e ON r.event_id = e.id
                WHERE r.event_id = :event_id";

        $params = ['event_id' => $eventId];

        if ($categoryId) {
            $sql .= " AND r.category_id = :category_id";
            $params['category_id'] = $categoryId;
        }

        $sql .= " ORDER BY r.category_id, r.rank ASC";

        return $this->db->fetchAll($sql, $params);
    }

    public function getWinners($eventId, $limit = 10) {
        return $this->db->fetchAll(
            "SELECT r.*, a.team_name, u.first_name, u.last_name,
                    c.name as category_name
             FROM results r
             JOIN applications a ON r.application_id = a.id
             JOIN users u ON a.user_id = u.id
             LEFT JOIN categories c ON r.category_id = c.id
             WHERE r.event_id = :event_id AND r.is_winner = TRUE
             ORDER BY r.prize_place ASC, r.total_score DESC
             LIMIT :limit",
            ['event_id' => $eventId, 'limit' => (int)$limit]
        );
    }

    public function publishResults($resultIds) {
        $placeholders = implode(',', array_fill(0, count($resultIds), '?'));
        return $this->db->query(
            "UPDATE results SET status = 'published' WHERE id IN ($placeholders)",
            $resultIds
        )->rowCount();
    }

    public function getResultById($id) {
        return $this->db->fetchOne(
            "SELECT r.*, a.team_name, u.first_name, u.last_name,
                    c.name as category_name, e.title as event_title
             FROM results r
             JOIN applications a ON r.application_id = a.id
             JOIN users u ON a.user_id = u.id
             LEFT JOIN categories c ON r.category_id = c.id
             JOIN events e ON r.event_id = e.id
             WHERE r.id = :id",
            ['id' => $id]
        );
    }
}
