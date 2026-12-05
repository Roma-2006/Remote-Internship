<?php

class Post
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /* CREATE POST */
    public function createPost($companyId, $title, $gigType, $budget, $description, $status = 'pending')
    {
        $sql = "INSERT INTO posts (company_id, title, gig_type, budget, description, status)
                VALUES (:company_id, :title, :gig_type, :budget, :description, :status)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':company_id'  => $companyId,
            ':title'       => $title,
            ':gig_type'    => strtolower($gigType),
            ':budget'      => $budget,
            ':description' => $description,
            ':status'      => $status,
        ]);
    }

    /* GET POSTS BY COMPANY */
    public function getPostsByCompany($companyId)
    {
        $sql = "SELECT 
                    p.id,
                    p.title,
                    p.gig_type,
                    p.budget,
                    p.description,
                    p.status,
                    DATE(p.created_at) AS post_date,
                    u.first_name AS company_name,
                    COUNT(pr.id) AS proposals_count
                FROM posts p
                JOIN users u ON p.company_id = u.id
                LEFT JOIN proposals pr ON pr.post_id = p.id
                WHERE p.company_id = :company_id
                GROUP BY p.id
                ORDER BY p.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':company_id' => $companyId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /* GET ALL POSTS FOR FEED */
   public function getAllPosts()
    {
        $sql = "SELECT 
                    p.id,
                    u.first_name AS company,
                    p.title,
                    p.gig_type,
                    p.budget,
                    p.description,
                    p.status,
                    DATE(p.created_at) AS created_at,
                    COUNT(pr.id) AS proposals
                FROM posts p
                JOIN users u ON p.company_id = u.id
                LEFT JOIN proposals pr ON pr.post_id = p.id
                WHERE p.status = 'approved'
                GROUP BY p.id
                ORDER BY p.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getAllPostsByStatus($status)
{
    $sql = "SELECT
                p.id,
                u.first_name AS company,
                p.title,
                p.gig_type,
                p.budget,
                p.description,
                p.status,
                DATE(p.created_at) AS created_at
            FROM posts p
            JOIN users u ON p.company_id = u.id
            WHERE p.status = :status
            ORDER BY p.created_at DESC";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([':status' => $status]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

      /* GET ALL POSTS FOR ADMIN (ALL STATUSES) */
    public function getAllPostsForAdmin()
    {
        $sql = "SELECT 
                    p.id,
                    u.first_name AS company,
                    p.title,
                    p.gig_type,
                    p.budget,
                    p.description,
                    p.status,
                    DATE(p.created_at) AS created_at
                FROM posts p
                JOIN users u ON p.company_id = u.id
                ORDER BY FIELD(p.status, 'pending', 'approved', 'refused', 'closed'), p.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* UPDATE POST STATUS (APPROVE / REFUSE / CLOSE) */
    public function updatePostStatus($postId, $status)
    {
        $allowed = ['pending', 'approved', 'refused', 'closed'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }

        $sql = "UPDATE posts SET status = :status WHERE id = :id";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':status' => $status,
            ':id'     => $postId,
        ]);
    }

    public function getPostById(int $id)
{
    $stmt = $this->db->prepare("SELECT * FROM posts WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

public function updatePostByCompany(int $id, int $companyId, array $data): bool
{
    $stmt = $this->db->prepare(
        "UPDATE posts
         SET title = :title, gig_type = :gig_type,
             budget = :budget, description = :description
         WHERE id = :id AND company_id = :company_id"
    );
    $stmt->execute([
        ':title'       => $data['title'],
        ':gig_type'    => $data['gig_type'],
        ':budget'      => $data['budget'],
        ':description' => $data['description'],
        ':id'          => $id,
        ':company_id'  => $companyId,
    ]);
    return $stmt->rowCount() > 0;
}
public function updatePostByAdmin(int $id, array $data): bool
{
    $stmt = $this->db->prepare(
        "UPDATE posts
         SET title = :title, gig_type = :gig_type,
             budget = :budget, description = :description
         WHERE id = :id"
    );
    return $stmt->execute([
        ':title'       => $data['title'],
        ':gig_type'    => $data['gig_type'],
        ':budget'      => $data['budget'],
        ':description' => $data['description'],
        ':id'          => $id,
    ]);
}

public function deletePostByCompany(int $id, int $companyId): bool
{
    $stmt = $this->db->prepare("DELETE FROM posts WHERE id = :id AND company_id = :company_id");
    $stmt->execute([':id' => $id, ':company_id' => $companyId]);
    return $stmt->rowCount() > 0;
}

    public function deletePost($postId)
{
    $sql = "DELETE FROM posts WHERE id = :id";

    $stmt = $this->db->prepare($sql);

    return $stmt->execute([
        ':id' => $postId
    ]);
}
/* COUNT APPROVED POSTS */
public function getTotalInternships(): int
{
    $stmt = $this->db->prepare(
        "SELECT COUNT(*) FROM posts WHERE status = :status"
    );

    $stmt->execute([':status' => 'approved']);

    return (int) $stmt->fetchColumn();
}

/* COUNT PENDING POSTS */
public function getPendingPostsCount(): int
{
    $stmt = $this->db->prepare(
        "SELECT COUNT(*) FROM posts WHERE status = :status"
    );

    $stmt->execute([':status' => 'pending']);

    return (int) $stmt->fetchColumn();
}
}