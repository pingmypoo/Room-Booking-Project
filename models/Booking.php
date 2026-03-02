<?php

class Booking {

    private $conn;
    private $table = "bookings";

    public function __construct($db) {
        $this->conn = $db;
    }

    // ✅ ตรวจสอบเวลาซ้ำ
    public function checkConflict($room_id, $date, $start, $end, $exclude_id = null) {

        $query = "SELECT COUNT(*) FROM {$this->table}
                  WHERE room_id = :room_id
                  AND booking_date = :date
                  AND status IN ('pending','approved')
                  AND start_time < :end_time
                  AND end_time > :start_time";

        if ($exclude_id) {
            $query .= " AND id != :exclude_id";
        }

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":room_id", $room_id);
        $stmt->bindParam(":date", $date);
        $stmt->bindParam(":start_time", $start);
        $stmt->bindParam(":end_time", $end);

        if ($exclude_id) {
            $stmt->bindParam(":exclude_id", $exclude_id);
        }

        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }

    // ✅ สร้างการจอง
    public function create($data) {

        $query = "INSERT INTO {$this->table}
                  (user_id, room_id, booking_date, start_time, end_time, purpose)
                  VALUES (:user_id, :room_id, :date, :start, :end, :purpose)";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ":user_id" => $data['user_id'],
            ":room_id" => $data['room_id'],
            ":date" => $data['booking_date'],
            ":start" => $data['start_time'],
            ":end" => $data['end_time'],
            ":purpose" => $data['purpose']
        ]);
    }

    // ✅ อัปเดตการจอง
    public function update($id, $data) {

        $query = "UPDATE {$this->table}
                  SET room_id=:room_id,
                      booking_date=:date,
                      start_time=:start,
                      end_time=:end,
                      purpose=:purpose
                  WHERE id=:id";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ":room_id" => $data['room_id'],
            ":date" => $data['booking_date'],
            ":start" => $data['start_time'],
            ":end" => $data['end_time'],
            ":purpose" => $data['purpose'],
            ":id" => $id
        ]);
    }

    // ✅ ยกเลิก
    public function cancel($id) {
        $stmt = $this->conn->prepare(
            "UPDATE {$this->table} SET status='cancelled' WHERE id=:id"
        );
        return $stmt->execute([":id" => $id]);
    }

    // ✅ อนุมัติ / ปฏิเสธ
    public function updateStatus($id, $status, $admin_id) {

        $stmt = $this->conn->prepare(
            "UPDATE {$this->table}
             SET status=:status, approved_by=:admin_id
             WHERE id=:id"
        );

        return $stmt->execute([
            ":status" => $status,
            ":admin_id" => $admin_id,
            ":id" => $id
        ]);
    }

    // ✅ ดึงรายการทั้งหมด
    public function getAll() {

        return $this->conn->query(
            "SELECT b.*, u.name AS user_name, r.room_name
             FROM bookings b
             JOIN users u ON b.user_id = u.id
             JOIN rooms r ON b.room_id = r.id
             ORDER BY booking_date DESC"
        )->fetchAll(PDO::FETCH_ASSOC);
    }
}