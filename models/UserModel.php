<?php

require_once "BaseModel.php";
class UserModel extends BaseModel {
    public function findByEmail($email) {
        $sql = "SELECT * FROM users
        WHERE email = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    public function create($data) {
    $hashedPassword =
    password_hash(
        $data["password"],
        PASSWORD_DEFAULT
    );
    $sql = "INSERT INTO users
    (name,email,password,role,phone)
    VALUES (?,?,?,?,?)";
    $stmt = $this->db->prepare($sql);
    $stmt->bind_param(
        "sssss",
        $data["name"],
        $data["email"],
        $hashedPassword,
        $data["role"],
        $data["phone"]
    );
    $stmt->execute();
    return $this->db->insert_id;
    }
    public function getAll() {
            $result = $this->db->query("
                SELECT id, name, email, role, is_active
                FROM users
            ");
            return $result->fetch_all(MYSQLI_ASSOC);
        }
        public function findById($id)
    {
        $sql = "SELECT * FROM users WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    public function update($id, $data)
    {
        $sql = "UPDATE users
                SET name = ?,
                    phone = ?
                WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param(
            "ssi",
            $data["name"],
            $data["phone"],
            $id
        );
        return $stmt->execute();
    }
    public function getUsersPaginated($limit, $offset)
    {
        $sql = "SELECT * FROM users
                LIMIT $limit OFFSET $offset";
        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    public function countUsers()
    {
        $sql = "SELECT COUNT(*) AS total FROM users";
        $result = $this->db->query($sql);
        return $result->fetch_assoc()["total"];
    }
}