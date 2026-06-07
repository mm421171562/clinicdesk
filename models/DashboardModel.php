<?php
require_once "BaseModel.php";
class DashboardModel extends BaseModel
{
    public function getStats()
    {
        $stats = [];
        $stats["users"] = $this->db
            ->query("SELECT COUNT(*) AS total FROM users")
            ->fetch_assoc()["total"];
        $stats["doctors"] = $this->db
            ->query("SELECT COUNT(*) AS total FROM doctors")
            ->fetch_assoc()["total"];
        $stats["appointments"] = $this->db
            ->query("SELECT COUNT(*) AS total FROM appointments")
            ->fetch_assoc()["total"];
        $stats["specializations"] = $this->db
            ->query("SELECT COUNT(*) AS total FROM specializations")
            ->fetch_assoc()["total"];
        return $stats;
    }
}