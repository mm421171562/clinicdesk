<?php
require_once "BaseModel.php";
class SpecializationModel extends BaseModel {
    public function getAll() {
        $sql = "SELECT * FROM specializations ORDER BY id ASC";
        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    public function create($name) {
        $sql = "INSERT INTO specializations (name)
                VALUES (?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $name);
        return $stmt->execute();
    }
    public function findById($id) {
        $sql = "SELECT * FROM specializations
                WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    public function update($id, $name) {
        $sql = "UPDATE specializations
                SET name = ?
                WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("si", $name, $id);
        return $stmt->execute();
    }
    public function delete($id) {
        $sql = "DELETE FROM specializations
                WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}