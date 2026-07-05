<?php
include('../includes/db.php');  // Database connection
session_start();

if (isset($_POST['register'])) {
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash the password
    $role = 'user'; // Default role for users

    // Check if the email already exists
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        echo "<script>alert('Email is already registered!');</script>";
    } else {
        // Insert new user
        $stmt = $conn->prepare("INSERT INTO users (email, password, role) VALUES (?, ?, ?)");
        $stmt->execute([$email, $password, $role]);

        // Log the user in after successful registration
        $_SESSION['user_id'] = $conn->lastInsertId();
        header("Location: ../index.php"); // Redirect to the homepage
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins',sans-serif;
        }

        body{
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#050505,#111111,#1a1a1a);
            overflow:hidden;
            position:relative;
        }

        /* Background Glow */
        body::before{
            content:"";
            position:absolute;
            width:350px;
            height:350px;
            background:#6d5dfc33;
            border-radius:50%;
            top:-120px;
            left:-120px;
            filter:blur(70px);
        }

        body::after{
            content:"";
            position:absolute;
            width:280px;
            height:280px;
            background:#00c6ff22;
            border-radius:50%;
            bottom:-100px;
            right:-100px;
            filter:blur(70px);
        }

        .register-container{
            position:relative;
            z-index:2;
            width:100%;
            max-width:420px;
            padding:40px;
            background:rgba(24,24,24,.95);
            border:1px solid rgba(255,255,255,.08);
            border-radius:20px;
            box-shadow:0 20px 50px rgba(0,0,0,.7);
        }

        h2{
            text-align:center;
            color:#fff;
            font-size:30px;
            font-weight:600;
            margin-bottom:10px;
        }

        .subtitle{
            text-align:center;
            color:#a0a0a0;
            margin-bottom:30px;
            font-size:14px;
        }

        label{
            display:block;
            color:#d8d8d8;
            font-size:14px;
            margin-bottom:8px;
            font-weight:500;
        }

        input[type="email"],
        input[type="password"]{
            width:100%;
            padding:15px;
            margin-bottom:20px;
            border:1px solid #303030;
            border-radius:12px;
            background:#1f1f1f;
            color:#fff;
            font-size:15px;
            transition:.3s;
        }

        input::placeholder{
            color:#888;
        }

        input:focus{
            outline:none;
            border-color:#7c5cff;
            box-shadow:0 0 12px rgba(124,92,255,.4);
            background:#252525;
        }

        button{
            width:100%;
            padding:15px;
            border:none;
            border-radius:12px;
            background:linear-gradient(135deg,#7c5cff,#5b3df5);
            color:#fff;
            font-size:16px;
            font-weight:600;
            cursor:pointer;
            transition:.3s;
        }

        button:hover{
            transform:translateY(-2px);
            box-shadow:0 15px 30px rgba(124,92,255,.4);
        }

        .error-message{
            margin-top:20px;
            background:#3d1616;
            color:#ffbdbd;
            text-align:center;
            padding:12px;
            border-radius:10px;
            font-size:14px;
        }

        @media(max-width:500px){
            .register-container{
                width:90%;
                padding:30px 25px;
            }

            h2{
                font-size:26px;
            }
        }
    </style>
</head>

<body>

    <div class="register-container">

        <h2>Create Account</h2>
        <p class="subtitle">Register to continue to your account</p>

        <form method="POST">

            <label>Email Address</label>
            <input
                type="email"
                name="email"
                placeholder="Enter your email"
                required
            >

            <label>Password</label>
            <input
                type="password"
                name="password"
                placeholder="Enter your password"
                required
            >

            <button type="submit" name="register">
                Register
            </button>

        </form>

        <?php if (isset($error_message)): ?>
            <p class="error-message">
                <?= htmlspecialchars($error_message); ?>
            </p>
        <?php endif; ?>

    </div>

</body>
</html>