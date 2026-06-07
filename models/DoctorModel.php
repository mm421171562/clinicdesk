<?php
require_once "BaseModel.php";
class DoctorModel extends BaseModel {
    public function getAll() {
        $sql = "SELECT
                    doctors.id,
                    users.name,
                    specializations.name AS specialization
                FROM doctors
                JOIN users
                ON doctors.user_id = users.id
                JOIN specializations
                ON doctors.specialization_id = specializations.id";
        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    public function create($user_id, $specialization_id, $bio, $consultation_fee, $available_days)
{
    $query = "INSERT INTO doctors 
    (user_id, specialization_id, bio, consultation_fee, available_days)
    VALUES (?, ?, ?, ?, ?)";
    $stmt = $this->db->prepare($query);
    $stmt->bind_param(
        "iisds",
        $user_id,
        $specialization_id,
        $bio,
        $consultation_fee,
        $available_days
    );
    return $stmt->execute();
}
public function delete($id)
{
    $query = "DELETE FROM doctors WHERE id = ?";
    $stmt = $this->db->prepare($query);
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}
public function getById($id)
{
    $query = "SELECT * FROM doctors WHERE id = ?";
    $stmt = $this->db->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}
public function update($id, $consultation_fee, $available_days)
{
    $query = "UPDATE doctors 
              SET consultation_fee = ?, available_days = ?
              WHERE id = ?";
    $stmt = $this->db->prepare($query);
    $stmt->bind_param(
        "dsi",
        $consultation_fee,
        $available_days,
        $id
    );
    return $stmt->execute();
}

}