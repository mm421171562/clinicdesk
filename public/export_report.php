<?php
require_once "auth.php";
checkRole("admin");
require_once "../core/Database.php";
$db = Database::getInstance()->getConnection();
$doctor = $_GET["doctor"] ?? "";
$from   = $_GET["from"] ?? "";
$to     = $_GET["to"] ?? "";
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="report.csv"');
$output = fopen("php://output", "w");
fputcsv($output, [
    "Patient",
    "Doctor",
    "Date",
    "Status",
    "Doctor Notes"
]);

$sql = "
SELECT
patient.name AS patient_name,
doctor.name AS doctor_name,
appointments.appt_date,
appointments.status,
appointments.doctor_notes
FROM appointments
JOIN users AS patient
ON appointments.patient_id = patient.id
JOIN doctors
ON appointments.doctor_id = doctors.id
JOIN users AS doctor
ON doctors.user_id = doctor.id
WHERE appointments.doctor_id = '$doctor'
AND appointments.appt_date
BETWEEN '$from' AND '$to'
";
$result = $db->query($sql);

while ($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}
fclose($output);
exit;
?>