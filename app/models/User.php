<?php

class User
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /* CREATE USER */
    public function createUser($firstName, $lastName, $username, $email, $phone, $password, $role = 'candidate', $profileImage = null)
    {
        $sql = "INSERT INTO users (first_name, last_name, username, email, phone, password, role, profile_image)
                VALUES (:first_name, :last_name, :username, :email, :phone, :password, :role, :profile_image)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':first_name'    => $firstName,
            ':last_name'     => $lastName,
            ':username'      => $username,
            ':email'         => $email,
            ':phone'         => $phone,
            ':password'      => password_hash($password, PASSWORD_DEFAULT),
            ':role'          => $role,
            ':profile_image' => $profileImage,
        ]);
    }

    /* GET ONE USER */
    public function getUserById($id)
    {
        $sql = "SELECT id, first_name, last_name, username, email, phone, role, profile_image, created_at
                FROM users WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /* GET ALL USERS */

    public function getAllUsers()
    {
        $stmt = $this->db->prepare("SELECT * FROM users ORDER BY id DESC");
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* UPDATE USER */
    public function updateUser($id, $firstName, $lastName, $username, $email, $phone, $role, $profileImage = null, $newPassword = null)
    {
        $sql = "UPDATE users
                SET first_name = :first_name,
                    last_name = :last_name,
                    username = :username,
                    email = :email,
                    phone = :phone,
                    role = :role,
                    profile_image = COALESCE(:profile_image, profile_image)";

        $params = [
            ':id'            => $id,
            ':first_name'    => $firstName,
            ':last_name'     => $lastName,
            ':username'      => $username,
            ':email'         => $email,
            ':phone'         => $phone,
            ':role'          => $role,
            ':profile_image' => $profileImage,
        ];

        if (!empty($newPassword)) {
            $sql .= ", password = :password";
            $params[':password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        $sql .= " WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /* DELETE USER */
    public function deleteUser($id)
    {
        $sql = "DELETE FROM users WHERE id = :id";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([':id' => $id]);
    }

            /* AUTH */
    /* FIND USER BY USERNAME */
public function findByUsername(string $username)
{
    $sql = "SELECT id, first_name, last_name, username, email, phone, password, role, profile_image
            FROM users
            WHERE LOWER(username) = LOWER(:username)
            LIMIT 1";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([':username' => trim($username)]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}
}