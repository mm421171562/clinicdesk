<?php
require_once "BaseModel.php";
class AppointmentModel extends BaseModel {
    public function getAll(
        $status = null,
        $doctor = null,
        $date = null,
        $limit = null,
        $offset = null,
        $patient = null
    ) {
        $sql = "SELECT
                    appointments.id,
                    patient.name AS patient_name,
                    doctor.name AS doctor_name,
                    appointments.appt_date,
                    appointments.doctor_notes,
                    appointments.status
                FROM appointments
                JOIN users AS patient
                ON appointments.patient_id = patient.id
                JOIN doctors
                ON appointments.doctor_id = doctors.id
                JOIN users AS doctor
                ON doctors.user_id = doctor.id";
        if ($status) {
            $sql .= " WHERE appointments.status = '$status'";
        }
        if ($doctor) {
            if ($status) {
                $sql .= " AND doctor.name = '$doctor'";
            } else {
                $sql .= " WHERE doctor.name = '$doctor'";
            }
        }
        if ($patient) {
            if ($status || $doctor || $date) {
                $sql .= " AND patient.name = '$patient'";
            } else {
                $sql .= " WHERE patient.name = '$patient'";
            }
        }
        if ($date) {
            if ($status || $doctor) {
                $sql .= " AND appointments.appt_date = '$date'";
            } else {
                $sql .= " WHERE appointments.appt_date = '$date'";
            }
        }
        if ($limit !== null) {
            $sql .= " LIMIT $limit OFFSET $offset";
        }
        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    public function countAppointments()
    {
        $sql = "SELECT COUNT(*) AS total FROM appointments";
        $result = $this->db->query($sql);
        return $result->fetch_assoc()["total"];
    }
    
}