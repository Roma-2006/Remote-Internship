<?php

class Proposal
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function createProposal($postId, $candidateId, $message)
    {
        $sql = "INSERT INTO proposals (post_id, candidate_id, message)
                VALUES (:post_id, :candidate_id, :message)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':post_id' => $postId,
            ':candidate_id' => $candidateId,
            ':message' => $message
        ]);
    }

    public function getApplicantsByCompany($companyId)
    {
        $sql = "SELECT
                    pr.id AS proposal_id,
                    pr.message,
                    pr.status,
                    pr.created_at,
                    p.id AS post_id,
                    p.title,
                    u.first_name,
                    u.last_name,
                    u.email
                FROM proposals pr
                JOIN posts p ON pr.post_id = p.id
                JOIN users u ON pr.candidate_id = u.id
                WHERE p.company_id = :company_id
                ORDER BY pr.created_at DESC";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':company_id' => $companyId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

   
public function updateProposalStatus($proposalId, $companyId, $status)
{
    if (!in_array($status, ['accepted', 'refused'], true)) {
        return false;
    }

    try {
        $this->db->beginTransaction();

        // Get the proposal and verify company ownership
        $sql = "SELECT pr.id, pr.post_id
                FROM proposals pr
                JOIN posts p ON pr.post_id = p.id
                WHERE pr.id = :proposal_id
                AND p.company_id = :company_id
                AND pr.status = 'pending'
                FOR UPDATE";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':proposal_id' => $proposalId,
            ':company_id' => $companyId
        ]);

        $proposal = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$proposal) {
            $this->db->rollBack();
            return false;
        }

        // Update proposal status
        $sql = "UPDATE proposals
                SET status = :status
                WHERE id = :proposal_id
                AND status = 'pending'";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':status' => $status,
            ':proposal_id' => $proposalId
        ]);

        if ($stmt->rowCount() !== 1) {
            $this->db->rollBack();
            return false;
        }

        // If accepted, close the related post
        if ($status === 'accepted') {

            $sql = "UPDATE posts
                    SET status = 'closed'
                    WHERE id = :post_id
                    AND company_id = :company_id
                    AND status = 'approved'";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                ':post_id' => $proposal['post_id'],
                ':company_id' => $companyId
            ]);

            if ($stmt->rowCount() !== 1) {
                $this->db->rollBack();
                return false;
            }
        }

        $this->db->commit();

        return true;

    } catch (Exception $e) {

        if ($this->db->inTransaction()) {
            $this->db->rollBack();
        }

        return false;
    }
}
public function getAppliedPostIds($candidateId): array
{
    $stmt = $this->db->prepare("SELECT post_id FROM proposals WHERE candidate_id = :c");
    $stmt->execute([':c' => $candidateId]);
    return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
}

public function getByCandidate($candidateId)
{
    $sql = "SELECT pr.id, pr.message, pr.status, DATE(pr.created_at) AS applied_at,
                   p.title, p.gig_type, p.budget, u.first_name AS company
            FROM proposals pr
            JOIN posts p ON pr.post_id = p.id
            JOIN users u ON p.company_id = u.id
            WHERE pr.candidate_id = :c
            ORDER BY pr.created_at DESC";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([':c' => $candidateId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}