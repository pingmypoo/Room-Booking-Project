<?php

class Dashboard {

    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function totalBookings() {
        return $this->conn->query("SELECT COUNT(*) FROM bookings")
                          ->fetchColumn();
    }

    public function todayBookings() {
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) FROM bookings WHERE booking_date = CURDATE()"
        );
        $stmt->execute();
        return $stmt->fetchColumn();
    }

    public function latestBookings() {
        return $this->conn->query(
            "SELECT b.*, u.name, r.room_name
             FROM bookings b
             JOIN users u ON b.user_id = u.id
             JOIN rooms r ON b.room_id = r.id
             ORDER BY b.created_at DESC
             LIMIT 5"
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function roomUsageReport() {
        return $this->conn->query(
            "SELECT r.room_name, COUNT(b.id) AS total_usage
             FROM rooms r
             LEFT JOIN bookings b
             ON r.id = b.room_id AND b.status='approved'
             GROUP BY r.id"
        )->fetchAll(PDO::FETCH_ASSOC);
    }
}