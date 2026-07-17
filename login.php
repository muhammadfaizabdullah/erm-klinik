<?php
    include "config/setting.php"; 
    session_start();
    if(@$_SESSION['posisi_peg']) {
        echo "<script>window.location='./';</script>";
    } else {
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" >

    <link rel="icon" type="image/png" href="images/icon-1.png">
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="asset/bootstrap_4/css/bootstrap.min.css">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <title>ERM <?php echo $nama_klinik; ?></title>
    
    <style type="text/css">
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f7fa;
            height: 100vh;
            display: flex;
        }
        .login-container {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }
        .login-left {
            flex: 1;
            background: linear-gradient(180deg, #0F9BE9 0%, #335EB5 100%);
            position: relative;
            overflow: hidden;
            display: none; /* Hide on mobile */
        }
        @media (min-width: 768px) {
            .login-left {
                display: block;
            }
        }
        .login-right {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #FFFFFF;
        }
        .login-form-wrapper {
            width: 100%;
            max-width: 500px;
            padding: 40px;
        }
        .login-logo {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            margin-bottom: 25px;
        }
        .login-logo img {
            height: auto;
            max-height: 55px;
            max-width: 100%;
        }
        .login-title {
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 25px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
        }
        .form-group .label-row {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
        }
        .form-group .label-row a {
            font-size: 13px;
            color: #64748b;
            text-decoration: none;
        }
        .form-control {
            width: 100%;
            height: auto;
            padding: 14px 16px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 15px;
            color: #334155;
            box-sizing: border-box;
            background-color: #ffffff;
        }
        .form-control::placeholder {
            color: #94a3b8;
        }
        .form-control:focus {
            outline: none;
            border-color: #1890ff;
            box-shadow: 0 0 0 3px rgba(24, 144, 255, 0.1);
        }
        .password-input {
            position: relative;
        }
        .password-input .form-control {
            padding-right: 40px;
        }
        .password-input .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #aaa;
            font-size: 14px;
        }
        .login-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        .login-actions label {
            font-size: 13px;
            color: #475569;
            display: flex;
            align-items: center;
            cursor: pointer;
            margin: 0;
            font-weight: 400;
        }
        .login-actions label input {
            margin-right: 8px;
            width: 16px;
            height: 16px;
            cursor: pointer;
        }
        .login-actions a {
            font-size: 14px;
            color: #64748b;
            text-decoration: none;
        }
        .btn-login {
            width: 100%;
            padding: 14px;
            background-color: #1890ff;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        .btn-login:hover {
            background-color: #0F9BE9;
        }
        }
        
        /* Custom Snackbar CSS */
        #snackbar-container {
            margin-top: 20px;
            margin-bottom: 25px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            width: 100%;
        }
        .custom-snackbar {
            display: flex;
            align-items: center;
            padding: 14px 18px;
            border-radius: 6px;
            color: white;
            font-size: 14px;
            font-weight: 500;
            width: 100%;
            animation: fadeIn 0.3s ease-out forwards;
            position: relative;
            overflow: hidden;
        }
        .custom-snackbar.error {
            background-color: #ff4d4f;
        }
        .custom-snackbar.success {
            background-color: #52c41a;
        }
        .custom-snackbar .icon {
            margin-right: 12px;
            font-size: 18px;
        }
        .custom-snackbar .message {
            margin-right: 50px;
            flex: 1;
            line-height: 1.4;
        }
        .custom-snackbar .close-wrapper {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: rgba(255, 255, 255, 0.2);
            cursor: pointer;
            transition: background-color 0.2s;
        }
        .custom-snackbar .close-wrapper:hover {
            background-color: rgba(255, 255, 255, 0.3);
        }
        @keyframes fadeIn {
            from { transform: translateY(-10px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-left">
            <img src="asset/img/logo/content_login_page.webp" alt="Background" style="width: 100%; height: 100%; object-fit: cover; object-position: bottom left; position: absolute; top: 0; left: 0;">
        </div>
        <div class="login-right">
            <div class="login-form-wrapper">
                <div class="login-logo">
                    <img src="asset/img/logo/logo_quecare_health.webp" alt="Quecare Health">
                </div>
                
                <div class="login-title">Login ke akun Anda</div>
                
                <div id="snackbar-container"></div>
                
                <form method="POST" name="login_form" id="login_form">
                    <div class="form-group">
                        <label>Username</label>
                        <input name="username" id="username" class="form-control" type="text" placeholder="Masukkan Username" autocomplete="off" autofocus="" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Password</label>
                        <div class="password-input">
                            <input name="password" id="password" class="form-control" type="password" placeholder="Masukkan Password" autocomplete="off" required>
                            <i class="fa fa-eye-slash toggle-password" id="togglePassword"></i>
                        </div>
                    </div>
                    
                    <div class="login-actions">
                        <label>
                            <input type="checkbox" name="remember" id="remember">
                            Ingat Login Saya
                        </label>
                        <a href="#">Lupa Password?</a>
                    </div>
                    
                    <button type="submit" class="btn-login">Masuk</button>
                </form>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="asset/Jquery/jquery-3.3.1.min.js"></script>
    <!-- SweetAlert JS -->
    <script src="asset/sweetalert/dist/sweetalert2.min.js"></script>
    
    <script>
        // Toggle password visibility
        $(document).ready(function() {
            $("#togglePassword").click(function() {
                var passwordField = $("#password");
                var icon = $(this);
                if (passwordField.attr("type") === "password") {
                    passwordField.attr("type", "text");
                    icon.removeClass("fa-eye-slash").addClass("fa-eye");
                } else {
                    passwordField.attr("type", "password");
                    icon.removeClass("fa-eye").addClass("fa-eye-slash");
                }
            });
        });
    </script>
    <script src="asset/bootstrap_4/js/bootstrap.min.js"></script>
<script type="text/javascript">
function showSnackbar(type, message) {
    var container = document.getElementById('snackbar-container');
    var snackbar = document.createElement('div');
    snackbar.className = 'custom-snackbar ' + type;
    
    var iconClass = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
    
    snackbar.innerHTML = `
        <i class="fa ${iconClass} icon"></i>
        <div class="message">${message}</div>
        <div class="close-wrapper" onclick="this.parentElement.remove()">
            <i class="fa fa-times"></i>
        </div>
    `;
    
    container.appendChild(snackbar);
    
    setTimeout(function() {
        snackbar.style.animation = 'fadeOut 0.3s ease-out forwards';
        setTimeout(function() {
            snackbar.remove();
        }, 300);
    }, 3000);
}

$(document).ready(function(){   
    $("#login_form").on("submit", function(event){
        event.preventDefault();
        var username = $("#username").val();
        var password = $("#password").val();

        $.ajax({
          type: "GET",
          url: "ajax/ceklogin.php",
          data: "username="+username+"&password="+password,
          success: function(hasil) {
            if(hasil=="berhasil") {
                flashSnackbar("Berhasil Melakukan Login.", "success", "./");
          } else {
              document.getElementById("username").focus();
              showSnackbar('Kombinasi username dan password tidak sesuai.', 'error');
          }
      }
    });
});
});


</script>

<?php } ?>

