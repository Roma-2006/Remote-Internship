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
    // Allow only accepted or refused
    if (!in_array($status, ['accepted', 'refused'], true)) {
        return false;
    }

    $sql = "UPDATE proposals pr
            JOIN posts p ON pr.post_id = p.id
            SET pr.status = :status
            WHERE pr.id = :proposal_id
            AND p.company_id = :company_id
            AND pr.status = 'pending'";

    $stmt = $this->db->prepare($sql);

    $stmt->execute([
        ':status' => $status,
        ':proposal_id' => $proposalId,
        ':company_id' => $companyId
    ]);

    return $stmt->rowCount() === 1;
}

}