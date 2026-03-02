<?php

require_once __DIR__ . '/../config/dbconnect.php';
require_once __DIR__ . '/../models/Dashboard.php';

class DashboardController {

    private $dashboard;

    public function __construct() {
        $db = (new DBConnect())->connect();
        $this->dashboard = new Dashboard($db);
    }

    public function index() {

        return [
            "total" => $this->dashboard->totalBookings(),
            "today" => $this->dashboard->todayBookings(),
            "latest" => $this->dashboard->latestBookings(),
            "room_usage" => $this->dashboard->roomUsageReport()
        ];
    }
}