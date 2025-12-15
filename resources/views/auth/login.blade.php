<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <style>
        @import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css');

        body {
            margin: 0;
            padding: 0;
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #1e3c72, #2a5298, #4b6cb7);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        /* CARD LOGIN */
        .login-container {
    width: 430px;
    background: #ffffff;
    padding: 45px 45px;
    border-radius: 22px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.25);
    animation: fadeIn 0.8s ease-in-out;
    display: flex;
    flex-direction: column;
    align-items: center;
}


        .login-container h2 {
    width: 100%;
    text-align: center;    
    margin: 0 auto 30px auto;
    color: #333;
    font-weight: 700;
    letter-spacing: 1px;
}


        /* INPUT GROUP */
        .input-group {
    position: relative;
    width: 100%;
    margin-bottom: 22px;
}

.input-group i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #2a5298;
    font-size: 18px;
    pointer-events: none;
}

.input-group input {
    width: 100%;
    box-sizing: border-box; 
    padding: 14px 16px 14px 48px; 
    border-radius: 12px;
    border: 1px solid #ccc;
    font-size: 16px;
    outline: none;
    background: #f8faff;
    transition: all 0.25s ease;
    display: block;
}

        /* BUTTON LOGIN */
        .btn-login {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #36508f, #243b6b);
            color: white;
            border: none;
            font-size: 17px;
            font-weight: 600;
            border-radius: 12px;
            cursor: pointer;
            margin-top: 5px;
            transition: 0.25s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-login::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255,255,255,0.25);
            transform: skewX(-45deg);
            transition: 0.45s;
        }

        .btn-login:hover::before {
            left: 100%;
        }

        .btn-login:hover {
            transform: scale(1.04);
            box-shadow: 0 10px 20px rgba(0,0,0,0.25);
        }

        /* FOOTER */
        .footer-text {
            margin-top: 30px;
            text-align: center;
            font-size: 14px;
            color: #666;
        }
    </style>
</head>

<body>
    <form class="login-container" action="{{ route('login') }}" method="POST">
        @csrf

        <h2>LOGIN USER</h2>
        <div class="input-group">
            <i class="fa-solid fa-envelope"></i>
            <input type="text" name="email" placeholder="Email" required>
        </div>

        <div class="input-group">
            <i class="fa-solid fa-lock"></i>
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <button class="btn-login">Login</button>

        <div class="footer-text">
            &copy; {{ date('Y') }} Lembaga Sertifikasi Profesi
        </div>
    </form>

</body>
</html>