<div align="center">

<!-- Header Banner (XML-safe &amp; encoding: %26amp%3B) -->
<img src="https://capsule-render.vercel.app/api?type=waving&color=0:0f766e,50:10b981,100:0284c7&height=195&section=header&text=Meeting%20%26amp%3B%20Classroom%20Booking%20System&fontSize=32&fontColor=ffffff&animation=fadeIn&fontAlignY=36&desc=Full-Stack%20PHP%20MVC%20Architecture%20%E2%80%A2%20MySQL%20%28PDO%29%20%E2%80%A2%20Role-Based%20Access%20%26amp%3B%20Chart.js%20Analytics&descAlignY=58&descSize=14" width="100%" alt="Meeting and Classroom Room Booking System Banner" />

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.x_(MVC_%2B_PDO)-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP MVC" />
  <img src="https://img.shields.io/badge/MySQL-Relational_DB-00758F?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL" />
  <img src="https://img.shields.io/badge/Frontend-HTML5_%2B_CSS3_%2B_JS-E34F26?style=for-the-badge&logo=html5&logoColor=white" alt="HTML5 CSS3 JS" />
  <img src="https://img.shields.io/badge/Analytics-Chart.js-FF6384?style=for-the-badge&logo=chartdotjs&logoColor=white" alt="Chart.js" />
  <img src="https://img.shields.io/badge/Auth-RBAC_(Admin_%2F_User)-10b981?style=for-the-badge" alt="RBAC" />
</p>

<p align="center">
  <b>เว็บแอปพลิเคชันระบบจองห้องประชุมและห้องเรียนออนไลน์ พัฒนาด้วยสถาปัตยกรรม PHP (MVC) และฐานข้อมูล MySQL (PDO) พร้อมระบบแบ่งสิทธิ์ผู้ใช้ (Admin / User), ระบบตรวจสอบเวลาจองซ้ำอัตโนมัติ, แกลเลอรีรูปภาพห้อง และหน้า Admin Dashboard สรุปสถิติด้วย Chart.js</b><br/>
  <i>A full-stack room reservation web application architected with PHP (MVC) and MySQL (PDO), featuring role-based access control, automated time-slot conflict detection, multi-image room management, approval workflows, and an interactive Chart.js analytics dashboard.</i>
</p>

</div>

---

## 📌 Overview | ภาพรวมโปรเจกต์

**Meeting & Classroom Room Booking System (`Room-Booking-Project`)** คือระบบบริหารจัดการและจองห้องประชุม/ห้องเรียนผ่านเว็บเบราว์เซอร์ ที่ออกแบบโครงสร้างโค้ดแยกส่วนตามแนวคิด **MVC (Model–View–Controller)** ร่วมกับเลเยอร์ **Middleware** สำหรับตรวจสอบสิทธิ์การเข้าถึงตามบทบาท (**Admin** และ **User**)

ระบบช่วยลดปัญหาการจองห้องเวลาทับซ้อนกันด้วยอัลกอริทึมตรวจสอบช่วงเวลาซ้ำ (**Time-Slot Overlap Detection**) ในระดับฐานข้อมูล รองรับการแนบรูปภาพห้องหลายรูปพร้อมระบบจัดการไฟล์จริงบนเซิร์ฟเวอร์ กระบวนการอนุมัติหรือปฏิเสธคำขอจองห้องโดยผู้ดูแลระบบ และหน้า **Backend Dashboard** แสดงกราฟสถิติการใช้งานห้องแบบเรียลไทม์

---

## ✨ Key Features | ฟีเจอร์หลักของระบบ

### 👤 User Portal (ฝั่งผู้ใช้งานทั่วไป)
- **Secure Authentication & Profile (`auth/`, `user/profile.php`):** ระบบสมัครสมาชิกพร้อมตรวจสอบความถูกต้องของอีเมล/รหัสผ่าน เข้ารหัสรหัสผ่านด้วย `password_hash()` (`PASSWORD_DEFAULT`) ระบบ Login/Logout และหน้าแก้ไขข้อมูลส่วนตัว
- **Room Explorer & Multi-Photo Gallery (`booking/index.php`, `booking/room_detail.php`):** ค้นหาและดูรายละเอียดห้องประชุม/ห้องเรียน (ความจุ สถานที่ตั้ง รายละเอียดอุปกรณ์ รูปภาพหลายมุมมอง และสถานะความพร้อมใช้งาน)
- **Availability Calendar & Smart Reservation (`booking/booking_calendar.php`, `booking/create.php`):** ตารางปฏิทินเช็กคิวห้องว่าง และฟอร์มจองห้องพร้อมระบบป้องกันการจองย้อนหลังและการจองช่วงเวลาซ้ำซ้อน
- **Personal Booking History (`user/my_bookings.php`, `booking/booking_history.php`):** ติดตามสถานะคำขอจองของตนเอง (`pending` / `approved` / `rejected` / `cancelled`) และยกเลิกรายการจองล่วงหน้าได้

### 🛠️ Admin Back-Office (ฝั่งผู้ดูแลระบบ `admin/`)
- **Interactive Analytics Dashboard (`admin/dashboard.php`):** สรุปจำนวนห้องทั้งหมด จำนวนผู้ใช้งาน ยอดจองประจำวัน และแสดงกราฟสถิติการใช้งานแต่ละห้องด้วย **Chart.js**
- **Room & Multi-Image CRUD (`admin/add_room.php`, `admin/manage_rooms.php`):** เพิ่ม/แก้ไข/เปิด-ปิดสถานะห้อง อัปโหลดรูปภาพประกอบหลายไฟล์ต่อห้อง และลบไฟล์ภาพออกจากทั้งฐานข้อมูลและโฟลเดอร์ `uploads/rooms/` อัตโนมัติ (`unlink`)
- **Booking Approval Queue (`admin/approve_bookings.php`, `admin/update_status.php`):** ตรวจสอบวัตถุประสงค์การขอใช้ห้อง พร้อมปุ่ม **อนุมัติ (`approved`)** หรือ **ปฏิเสธ (`rejected`)** และบันทึกผู้ทำรายการ (`approved_by`)

---

## 🏗️ MVC & Middleware Architecture | สถาปัตยกรรมระบบ

```mermaid
flowchart LR
    REQ["HTTP Request (User / Admin)"] --> MW{"Middleware Guard\n(check_user / check_admin)"}
    MW -- "Unauthorized" --> AUTH["Redirect -> auth/login.php"]
    MW -- "Authorized" --> RT["Routes & Views\n(routes/booking_routes.php)"]
    RT --> CTRL["Controllers\n(BookingController / DashboardController)"]
    CTRL --> MDL["Models (PDO Prepared Statements)\n(Booking.php / Dashboard.php)"]
    MDL <--> DB[("MySQL Database\n(users_id, rooms, room_images, bookings)")]
```

### จุดเด่นเชิงวิศวกรรมซอฟต์แวร์
- **Interval Overlap Prevention (`Booking::checkConflict`):** ตรวจสอบการชนกันของช่วงเวลาจองด้วยเงื่อนไข `start_time < :end_time AND end_time > :start_time` เฉพาะรายการที่มีสถานะ `pending` หรือ `approved` ป้องกันปัญหาการจองห้องซ้อนทับกัน 100%
- **PDO Prepared Statements & Password Hashing:** ใช้ `PDO` พร้อม Prepared Statements ในการคิวรีข้อมูลทั้งหมดเพื่อป้องกัน SQL Injection และจัดเก็บรหัสผ่านแบบ Hash มาตรฐาน
- **Role-Based Middleware Guards (`middleware/`):** แยกไฟล์ตรวจสอบสิทธิ์ `check_admin.php` และ `check_user.php` ป้องกันผู้ใช้ทั่วไปเข้าถึงหน้าจัดการห้องหรืออนุมัติการจองโดยตรงผ่าน URL

---

## 🗄️ Database Schema (ER Diagram) | โครงสร้างฐานข้อมูล

```mermaid
erDiagram
    users_id ||--o{ bookings : "requests"
    users_id ||--o{ bookings : "approves_as_admin"
    rooms ||--o{ room_images : "has_photos"
    rooms ||--o{ bookings : "reserved_in"

    users_id {
        INT id PK
        VARCHAR name
        VARCHAR email UK
        VARCHAR password "password_hash()"
        VARCHAR role "admin | user"
        DATETIME created_at
    }
    rooms {
        INT id PK
        VARCHAR room_name
        TEXT description
        INT capacity
        VARCHAR location
        VARCHAR status "active | inactive"
        DATETIME updated_at
    }
    room_images {
        INT id PK
        INT room_id FK
        VARCHAR image_path
    }
    bookings {
        INT id PK
        INT user_id FK
        INT room_id FK
        DATE booking_date
        TIME start_time
        TIME end_time
        TEXT purpose
        VARCHAR status "pending | approved | rejected | cancelled"
        INT approved_by FK "Nullable"
        DATETIME created_at
    }
```

---

## 📂 Repository Structure | โครงสร้างโฟลเดอร์

```text
Room-Booking-Project/
├── 📁 config/                  # คลาสและไฟล์ตั้งค่าการเชื่อมต่อฐานข้อมูล MySQL ด้วย PDO
│   ├── dbconnect.php           # คลาส DBConnect (Singleton / OOP PDO Connector)
│   └── db_connect.php          # PDO Connection สำหรับโมดูล View/Page
├── 📁 models/                  # Model Layer จัดการ Business Logic และคำสั่ง SQL
│   ├── Booking.php             # ตรวจสอบเวลาจองซ้ำ (checkConflict) และ CRUD การจอง
│   └── Dashboard.php           # คิวรีสรุปยอดจองประจำวันและสถิติการใช้งานรายห้อง
├── 📁 controllers/             # Controller Layer ตรวจสอบเงื่อนไขและประสานงานกับ Model
│   ├── BookingController.php   # จัดการสร้าง/อนุมัติ/ปฏิเสธ/ยกเลิกการจอง
│   └── DashboardController.php # ส่งข้อมูลสถิติไปยังหน้า Dashboard
├── 📁 routes/                  # ตัวกระจายคำสั่ง Action (Dispatcher)
│   └── booking_routes.php      # Routing สำหรับ Action การจองและการอนุมัติ
├── 📁 middleware/              # ตัวกรองสิทธิ์ผู้ใช้งาน (Session & Role Guards)
│   ├── check_admin.php         # บังคับสิทธิ์เฉพาะผู้ดูแลระบบ (role = admin)
│   └── check_user.php          # บังคับการเข้าสู่ระบบสำหรับผู้ใช้งานทั่วไป
├── 📁 auth/                    # ระบบสมาชิกและการยืนยันตัวตน
│   ├── login.php               # หน้าเข้าสู่ระบบ
│   ├── register.php            # หน้าสมัครสมาชิกพร้อม Validation & Password Hash
│   └── logout.php              # ออกจากระบบและล้าง Session
├── 📁 admin/                   # ระบบหลังบ้านสำหรับผู้ดูแลระบบ
│   ├── dashboard.php           # หน้าสรุปภาพรวมระบบและกราฟ Chart.js
│   ├── add_room.php            # เพิ่ม/แก้ไขข้อมูลห้องและอัปโหลด/ลบรูปภาพหลายไฟล์
│   ├── manage_rooms.php        # ตารางจัดการรายการห้องทั้งหมด
│   ├── approve_bookings.php    # หน้าอนุมัติ/ปฏิเสธคำขอจองห้อง
│   └── update_status.php       # อัปเดตสถานะรายการจอง
├── 📁 booking/                 # โมดูลการค้นหาห้อง ปฏิทิน และทำรายการจอง
│   ├── index.php               # หน้ารวมรายการห้องที่เปิดให้จอง
│   ├── room_detail.php         # รายละเอียดห้องและแกลเลอรีรูปภาพ
│   ├── booking_calendar.php    # ปฏิทินตรวจสอบตารางเวลาว่างของห้อง
│   ├── create.php              # ฟอร์มสร้างคำขอจองพร้อมระบบเช็กเวลาซ้ำ
│   └── booking_history.php     # ประวัติการจองห้องทั้งหมด
├── 📁 user/                    # หน้าพอร์ทัลส่วนตัวของสมาชิก
│   ├── home.php                # หน้าหลักผู้ใช้งานหลังเข้าสู่ระบบ
│   ├── my_bookings.php         # รายการจองของฉันและสถานะการอนุมัติ
│   └── profile.php             # จัดการข้อมูลโปรไฟล์ผู้ใช้
├── 📁 public/                  # ไฟล์ Static Assets (CSS, โลโก้, รูปพื้นหลัง และ Entry Point)
└── 📁 uploads/rooms/           # โฟลเดอร์จัดเก็บไฟล์รูปภาพห้องที่อัปโหลดผ่านระบบหลังบ้าน
```

---

## 🚀 Getting Started | วิธีติดตั้งและรันโปรเจกต์ (XAMPP)

1. ติดตั้ง **[XAMPP](https://www.apachefriends.org/)** และเปิดใช้งาน **Apache** กับ **MySQL**
2. โคลนโปรเจกต์ไปไว้ในโฟลเดอร์ `htdocs` ของ XAMPP:
   ```bash
   git clone https://github.com/pingmypoo/Room-Booking-Project.git
   ```
3. สร้างฐานข้อมูล MySQL บน **phpMyAdmin** (`http://localhost/phpmyadmin`) และสร้างตารางตามโครงสร้างด้านล่าง:

<details>
<summary><b>📄 คลิกเพื่อดูสคริปต์ SQL สำหรับสร้างตารางฐานข้อมูล (MySQL Schema)</b></summary>

```sql
CREATE DATABASE IF NOT EXISTS room_booking_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE room_booking_db;

CREATE TABLE users_id (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_name VARCHAR(150) NOT NULL,
    description TEXT,
    capacity INT NOT NULL DEFAULT 1,
    location VARCHAR(150),
    status VARCHAR(20) NOT NULL DEFAULT 'active',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL
);

CREATE TABLE room_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE
);

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    room_id INT NOT NULL,
    booking_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    purpose TEXT,
    status VARCHAR(20) NOT NULL DEFAULT 'pending',
    approved_by INT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users_id(id) ON DELETE CASCADE,
    FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE
);
```

</details>

4. ตั้งค่าชื่อฐานข้อมูล Username และ Password ของเครื่องคุณในไฟล์ `config/dbconnect.php` และ `config/db_connect.php` (เช่น `host = "localhost"`, `db = "room_booking_db"`, `user = "root"`, `pass = ""`)
5. เปิดใช้งานผ่านเว็บเบราว์เซอร์ที่ `http://localhost/Room-Booking-Project/auth/login.php`

---

## 👨‍💻 Author | ผู้พัฒนา

**Chatmongkhon Kan (ฉัตรมงคล คาน)**  
🎓 B.Sc. in Information Technology — Udon Thani Rajabhat University (UDRU)

<p>
  <a href="https://pingmypoo.github.io" target="_blank">
    <img src="https://img.shields.io/badge/Portfolio-pingmypoo.github.io-10b981?style=flat-square&logo=google-chrome&logoColor=white" alt="Portfolio" />
  </a>
  <a href="https://github.com/pingmypoo" target="_blank">
    <img src="https://img.shields.io/badge/GitHub-@pingmypoo-181717?style=flat-square&logo=github&logoColor=white" alt="GitHub" />
  </a>
  <a href="mailto:Chatmongkhon.kan@gmail.com">
    <img src="https://img.shields.io/badge/Email-Chatmongkhon.kan%40gmail.com-EA4335?style=flat-square&logo=gmail&logoColor=white" alt="Email" />
  </a>
</p>
