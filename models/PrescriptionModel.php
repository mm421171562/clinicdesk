<?php
require_once "BaseModel.php";
class PrescriptionModel extends BaseModel
{
    public function getAll()
    {
        $sql = "SELECT
                    prescriptions.*,
                    patient.name AS patient_name,
                    doctor.name AS doctor_name,
                    appointments.appt_date
                FROM prescriptions
                JOIN appointments
                    ON prescriptions.appointment_id = appointments.id
                JOIN users AS patient
                    ON appointments.patient_id = patient.id
                JOIN doctors
                    ON appointments.doctor_id = doctors.id
                JOIN users AS doctor
                    ON doctors.user_id = doctor.id
                ORDER BY prescriptions.id DESC";
        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    public function findById($id)
    {
        $sql = "SELECT * FROM prescriptions
                WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    public function create($data)
    {
        $sql = "INSERT INTO prescriptions
                (appointment_id, diagnosis, medications, notes, file_path)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param(
            "issss",
            $data["appointment_id"],
            $data["diagnosis"],
            $data["medications"],
            $data["notes"],
            $data["file_path"]
        );
        return $stmt->execute();
    }
    public function update($id, $data)
    {
        $sql = "UPDATE prescriptions
                SET diagnosis = ?,
                    medications = ?,
                    notes = ?
                WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param(
            "sssi",
            $data["diagnosis"],
            $data["medications"],
            $data["notes"],
            $id
        );
        return $stmt->execute();
    }
    public function delete($id)
{
    $sql = "DELETE FROM prescriptions WHERE id = ?";
    $stmt = $this->db->prepare($sql);
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}
}