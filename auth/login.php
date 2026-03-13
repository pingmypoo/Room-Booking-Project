    <?php
    session_start();
    require_once "../config/db_connect.php";

    $error = "";

    $stmt = $pdo->query("
        SELECT image_path 
        FROM room_images
        ORDER BY id ASC
    ");

    $images = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $email = $_POST['email'];
        $password = $_POST['password'];

        $stmt = $pdo->prepare("SELECT * FROM users_id WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == 'admin') {
                header("Location: ../admin/dashboard.php");
            } else {
                header("Location: ../user/home.php");
            }
            exit();

        } else {
            $error = "Email หรือ Password ไม่ถูกต้อง";
        }
    }
    ?>

    <!DOCTYPE html>
    <html lang="th">
    <head>
        
        <meta charset="UTF-8">
        <title>Login - Room Booking</title>
        <link rel="stylesheet" href="../public/style.css">

        <style>

    body{
    margin:0;
    font-family:Segoe UI;
    overflow:hidden;
    }

    /* SLIDER */

    .slider{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100vh;
    z-index:-1;
    }

    .slide{
    position:absolute;
    width:100%;
    height:100%;
    opacity:0;
    transition:opacity 1s ease-in-out;
    }

    .slide img{
    width:100%;
    height:100%;
    object-fit:cover;
    }

    .slide.active{
    opacity:1;
    }

    /* overlay */

    .login-container{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:rgba(0,0,0,0.4);
    }
.logo{
text-align:center;
margin-bottom:10px;
}

.logo img{
width:80px;   /* ปรับขนาดรูป */
height:auto;
}
    </style>
    </head>
    <body>
    <div class="slider">

    <?php foreach($images as $key => $img): ?>

    <div class="slide <?= $key == 0 ? 'active' : '' ?>">
    <img src="../uploads/rooms/<?= htmlspecialchars($img['image_path']) ?>">
    </div>

    <?php endforeach; ?>

    </div>
    <div class="login-container">
        <div class="login-card">

    <div class="logo">
        <img src="../public/logo.png" alt="Building Logo">
    </div>

    <
            <h2>Room Booking System</h2>
            <p class="subtitle">เข้าสู่ระบบ</p>

            <?php if ($error): ?>
                <div class="error-message">
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>

                <button type="submit" class="btn-login">เข้าสู่ระบบ</button>
            </form>

            <div class="register-link">
                ยังไม่มีบัญชี? <a href="register.php">สมัครสมาชิก</a>
            </div>
        </div>
    </div>
    <script>

    let slides = document.querySelectorAll(".slide");
    let index = 0;

    function showSlide(){

    slides.forEach(slide => slide.classList.remove("active"));

    index++;

    if(index >= slides.length){
    index = 0;
    }

    slides[index].classList.add("active");

    }

    setInterval(showSlide,3000);

    </script>
    </body>
    </html>

