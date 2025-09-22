<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <link rel="stylesheet" href="<?php echo base_url('assets/css/bootstrap.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/fontawesome-all.css'); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url('<?php echo base_url('assets/img/bkd.png'); ?>') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
            position: relative;
            font-size: 1.1rem; /* Base font size slightly enlarged (from default ~16px to ~17.6px) */
        }

        /* Animated overlay for subtle movement */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, rgba(0, 123, 255, 0.1), rgba(40, 167, 69, 0.1));
            animation: shimmer 6s ease-in-out infinite;
            z-index: -1;
        }

        @keyframes shimmer {
            0%, 100% { opacity: 0.5; transform: translateX(-100%); }
            50% { opacity: 1; transform: translateX(100%); }
        }

        .welcome-section {
            position: absolute;
            top: 50px;
            left: 50%;
            transform: translateX(-50%);
            text-align: center;
            z-index: 1;
            color: white;
            animation: fadeInDown 1s ease-out;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateX(-50%) translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(-50%) translateY(0);
            }
        }

        .logo img {
            width: 120px;
            height: auto;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.3));
            transition: transform 0.3s ease;
        }

        .logo img:hover {
            transform: scale(1.05);
        }

        .welcome-text {
            font-size: 1.7rem; /* Slightly enlarged from 1.5rem */
            font-weight: 300;
            margin-top: 15px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
            letter-spacing: 1px;
        }

        @media (max-width: 768px) {
            .welcome-text {
                font-size: 1.4rem; /* Adjusted proportionally for mobile */
            }
            .logo img {
                width: 100px;
            }
        }

        .login-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            max-width: 420px;
            width: 100%;
            padding: 40px 30px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            animation: fadeInUp 1s ease-out 0.5s both;
            position: relative;
            overflow: hidden;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #007bff, #28a745, #ffc107, #dc3545);
            border-radius: 20px 20px 0 0;
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header h2 {
            color: #333;
            font-weight: 600;
            font-size: 2rem; /* Slightly enlarged from 1.8rem */
            margin: 0;
            letter-spacing: 0.5px;
        }

        .login-header p {
            color: #666;
            font-size: 1rem; /* Slightly enlarged from 0.9rem */
            margin-top: 5px;
        }

        .form-group {
            position: relative;
            margin-bottom: 25px;
        }

        .form-login {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            font-size: 1.1rem; /* Slightly enlarged from 1rem */
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.8);
            font-family: 'Poppins', sans-serif;
        }

        .form-login:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
            transform: translateY(-2px);
            background: white;
        }

        .form-login::placeholder {
            color: #adb5bd;
            font-weight: 400;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            z-index: 1;
            font-size: 1.1rem; /* Slightly enlarged for consistency */
        }

        .form-login.with-icon {
            padding-left: 50px;
        }

        .tombol {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-size: 1.1rem; /* Slightly enlarged from 1rem */
            font-weight: 500;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .tombol::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .tombol:hover::before {
            left: 100%;
        }

        .tombol:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 123, 255, 0.3);
            background: linear-gradient(135deg, #0056b3, #004085);
        }

        .tombol:active {
            transform: translateY(0);
        }

        .footer {
            text-align: center;
            margin-top: 25px;
            color: #6c757d;
            font-size: 0.95rem; /* Slightly enlarged from 0.85rem */
        }

        .footer p {
            margin: 0;
        }

        /* Responsive adjustments */
        @media (max-width: 480px) {
            body {
                font-size: 1rem; /* Slightly reduce base on very small screens to avoid overflow */
            }
            .login-container {
                padding: 30px 20px;
                margin: 20px;
            }
            .welcome-section {
                top: 20px;
            }
            .welcome-text {
                font-size: 1.2rem; /* Adjusted for mobile */
            }
            .login-header h2 {
                font-size: 1.8rem;
            }
            .form-login {
                font-size: 1rem;
            }
            .tombol {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="welcome-section">
        <div class="logo">
            <img src="<?php echo base_url('media/img/logoo.png'); ?>" alt="Logo">
            <p class="welcome-text">Selamat Datang di Arsip SMPN 1 Rembang Purbalingga</p>
        </div>
    </div>

    <div class="login-container">
        <div class="login-header">
            <h2>Silahkan Login</h2>
            <p>Masukkan kredensial Anda untuk melanjutkan</p>
        </div>
        <div class="login-body">
            <form action="<?php echo base_url('Login/signin'); ?>" method="post">
                <div class="form-group">
                    <i class="fas fa-user input-icon"></i>
                    <input type="text" class="form-login with-icon" name="username" placeholder="Username" autocomplete="off" required>
                </div>
                <div class="form-group">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" class="form-login with-icon" name="password" placeholder="Password" autocomplete="off" required>
                </div>
                <input type="hidden" name="level" value="Admin">
                <button type="submit" name="submit" class="tombol">
                    <i class="fas fa-sign-in-alt"></i> MASUK
                </button>
            </form>
        </div>
        <div class="footer">
            <p>&copy; SMPN 1 Rembang Purbalingga. All rights reserved.</p>
        </div>
    </div>

    <script src="<?php echo base_url('assets/js/bootstrap.min.js'); ?>"></script>
    <script>
        // Simple form validation enhancement (optional)
        document.querySelector('form').addEventListener('submit', function(e) {
            const username = document.querySelector('input[name="username"]').value;
            const password = document.querySelector('input[name="password"]').value;
            if (!username || !password) {
                e.preventDefault();
                alert('Mohon lengkapi username dan password!');
            }
        });
    </script>
</body>
</html>
