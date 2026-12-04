<?php

class SavedPost
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function savePost($candidateId, $postId)
    {
        $sql = "INSERT INTO saved_posts (candidate_id, post_id)
                VALUES (:candidate_id, :post_id)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':candidate_id' => $candidateId,
            ':post_id' => $postId
        ]);
    }

    public function getSavedPosts($candidateId)
    {
        $sql = "SELECT 
                    p.*,
                    u.first_name AS company
                FROM saved_posts s
                JOIN posts p ON s.post_id = p.id
                JOIN users u ON p.company_id = u.id
                WHERE s.candidate_id = :candidate_id
                ORDER BY s.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':candidate_id' => $candidateId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}