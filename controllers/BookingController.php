<?php
session_start();

require_once __DIR__ . '/../config/dbconnect.php';
require_once __DIR__ . '/../models/Booking.php';

class BookingController {

    private $booking;

    public function __construct() {
        $db = (new DBConnect())->connect();
        $this->booking = new Booking($db);
    }

    public function store($data) {

        if (!isset($_SESSION['user_id'])) {
            die("Login required");
        }

        if ($data['booking_date'] < date("Y-m-d")) {
            die("Cannot book past date");
        }

        if ($data['start_time'] >= $data['end_time']) {
            die("Invalid time range");
        }

        if ($this->booking->checkConflict(
            $data['room_id'],
            $data['booking_date'],
            $data['start_time'],
            $data['end_time']
        )) {
            die("Time conflict detected!");
        }

        $data['user_id'] = $_SESSION['user_id'];
        $this->booking->create($data);

        echo "Booking created successfully!";
    }

    public function approve($id) {

        if ($_SESSION['role'] !== 'admin') {
            die("Admin only");
        }

        $this->booking->updateStatus($id, 'approved', $_SESSION['user_id']);
        echo "Booking approved!";
    }

    public function reject($id) {

        if ($_SESSION['role'] !== 'admin') {
            die("Admin only");
        }

        $this->booking->updateStatus($id, 'rejected', $_SESSION['user_id']);
        echo "Booking rejected!";
    }

    public function cancel($id) {
        $this->booking->cancel($id);
        echo "Booking cancelled!";
    }

    public function index() {
        return $this->booking->getAll();
    }
}