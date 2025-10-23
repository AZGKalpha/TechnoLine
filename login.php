<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    $errors = [];
    
    if (empty($email) || empty($password)) {
        $errors[] = "Все поля обязательны для заполнения";
    }
    
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && $password === $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['email'] = $user['email'];
            
            if ($user['role'] === 'admin') {
                redirect('admin.php');
            } else {
                redirect('dashboard.php');
            }
        } else {
            $errors[] = "Неверный email или пароль";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход — ServicePro</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: linear-gradient(135deg, #fdf7f3 0%, #fafafa 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .back-link {
            position: absolute;
            top: 20px;
            left: 20px;
            color: #E48F42;
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: opacity 0.3s;
        }

        .back-link:hover {
            opacity: 0.8;
        }

        .back-link::before {
            content: "←";
            font-size: 1.4rem;
        }

        .container {
            max-width: 420px;
            width: 100%;
        }

        .form-container {
            background: white;
            padding: 2.5rem;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(228, 143, 66, 0.15);
            text-align: center;
        }

        .form-title {
            color: #E48F42;
            margin-bottom: 1.8rem;
            font-size: 1.8rem;
            font-weight: 700;
        }

        .form-group {
            margin-bottom: 1.4rem;
            text-align: left;
        }

        .form-group label {
            display: block;
            color: #444;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 1rem;
        }

        .form-group input {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 10px;
            background: #fdfdfd;
            font-size: 1rem;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #E48F42;
            box-shadow: 0 0 0 3px rgba(228, 143, 66, 0.15);
        }

        .btn {
            width: 100%;
            padding: 14px;
            background: #E48F42;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s;
        }

        .btn:hover {
            background: #d17a30;
            transform: translateY(-2px);
        }

        .links {
            margin-top: 1.5rem;
            font-size: 1rem;
            color: #666;
        }

        .links a {
            color: #E48F42;
            text-decoration: none;
            font-weight: 600;
        }

        .links a:hover {
            text-decoration: underline;
        }

        .error {
            background: #fff5f5;
            color: #d32f2f;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            text-align: center;
            border: 1px solid #ffcdd2;
            font-weight: 500;
        }

        @media (max-width: 480px) {
            .form-container {
                padding: 2rem 1.5rem;
            }

            .form-title {
                font-size: 1.6rem;
            }

            .back-link {
                top: 15px;
                left: 15px;
            }
        }
    </style>
</head>
<body>

    <a href="index.php" class="back-link">Назад к сайту</a>

    <div class="container">
        <div class="form-container">
            <h1 class="form-title">Вход в аккаунт</h1>

            <?php if (!empty($errors)): ?>
                <div class="error">
                    <?php foreach ($errors as $error): ?>
                        <p><?php echo htmlspecialchars($error); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="password">Пароль</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit" class="btn">Войти</button>
            </form>

            <div class="links">
                <p>Нет аккаунта? <a href="register.php">Зарегистрироваться</a></p>
            </div>
        </div>
    </div>

</body>
</html>