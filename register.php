<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    $errors = [];
    
    if (empty($full_name)) $errors[] = "Введите ФИО";
    if (empty($phone)) $errors[] = "Введите номер телефона";
    if (empty($email)) $errors[] = "Введите email";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Неверный формат email";
    if (strlen($password) < 6) $errors[] = "Пароль должен быть не менее 6 символов";
    if ($password !== $confirm_password) $errors[] = "Пароли не совпадают";
    
    // Проверяем, существует ли email
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $errors[] = "Пользователь с таким email уже существует";
    }
    
    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO users (full_name, phone, email, password) VALUES (?, ?, ?, ?)");
        
        if ($stmt->execute([$full_name, $phone, $email, $password])) {
            $_SESSION['success'] = "Регистрация успешна! Теперь войдите в систему.";
            redirect('login.php');
        } else {
            $errors[] = "Ошибка при регистрации";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация — ServicePro</title>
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
            max-width: 440px;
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

        .message {
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            text-align: center;
            font-weight: 500;
        }

        .error {
            background: #fff5f5;
            color: #d32f2f;
            border: 1px solid #ffcdd2;
        }

        .success {
            background: #f6fef8;
            color: #2e7d32;
            border: 1px solid #c8e6c9;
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
            <h1 class="form-title">Регистрация</h1>

            <?php if (!empty($errors)): ?>
                <div class="message error">
                    <?php foreach ($errors as $error): ?>
                        <p><?php echo htmlspecialchars($error); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="message success">
                    <p><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></p>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="full_name">ФИО</label>
                    <input type="text" id="full_name" name="full_name" 
                           value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="phone">Номер телефона</label>
                    <input type="tel" id="phone" name="phone" 
                           value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" 
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="password">Пароль</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Подтвердите пароль</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>

                <button type="submit" class="btn">Зарегистрироваться</button>
            </form>

            <div class="links">
                <p>Уже есть аккаунт? <a href="login.php">Войти</a></p>
            </div>
        </div>
    </div>

</body>
</html>