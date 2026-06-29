<?php
session_start();
require '../config.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    if (!empty($email) && !empty($password)) {
        // Prepared Statement
        $stmt = $conn->prepare("SELECT id, password FROM admins WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows === 1) {
            $stmt->bind_result($id, $hashed_password);
            $stmt->fetch();
            if (password_verify($password, $hashed_password)) {
                // Secure session
                session_regenerate_id(true);
                $_SESSION['admin_id'] = $id;
                $_SESSION['admin_email'] = $email;
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Invalid password!";
            }
        } else {
            $error = "Email not found!";
        }
        $stmt->close();
    } else {
        $error = "All fields are required!";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Login</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="../assets/favicon.png">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;

            background:
                linear-gradient(to bottom,
                    #cd5593,
                    #e7612d,
                    #cfb42b);

            height: 100vh;

            display: flex;
            justify-content: center;
            align-items: center;

            overflow: hidden;
        }

        /* LOGIN CARD */

        form {
            width: 380px;
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 40px;
            border-radius: 20px;
            box-shadow:
                0 10px 40px rgba(0, 0, 0, 0.2);
            color: #fff;
        }

        /* TITLE */
        form h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 32px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        /* INPUT */
        input {
            width: 100%;
            padding: 14px 18px;
            margin-bottom: 18px;
            border: none;
            outline: none;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.18);
            color: #fff;
            font-size: 15px;
            transition: 0.3s;
        }

        input::placeholder {
            color: #f1f1f1;
        }

        /* INPUT FOCUS */
        input:focus {
            background: rgba(255, 255, 255, 0.25);
            transform: scale(1.02);
        }

        /* BUTTON */
        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: #fff;
            color: #cd5593;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.4s;
        }

        /* BUTTON HOVER */
        button:hover {
            background: #0f172a;
            color: #fff;
            transform: translateY(-2px);
        }

        /* ERROR */
        .error {
            background: rgba(255, 0, 0, 0.15);
            color: #fff;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 18px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* GLOW CIRCLES */
        body::before {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            top: -100px;
            left: -100px;
            filter: blur(40px);
        }

        body::after {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.12);
            border-radius: 50%;
            bottom: -100px;
            right: -100px;
            filter: blur(40px);
        }
    </style>
</head>

<body>

    <form method="POST">
        <h2>Admin Login</h2>

        <?php if ($error): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>

        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Login</button>
    </form>

</body>

</html>