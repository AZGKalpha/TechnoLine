<?php
include 'config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

if (isAdmin()) {
    redirect('admin.php');
}

// Обработка подачи заявки
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_request'])) {
    $service_name = trim($_POST['service_name']);
    $description = trim($_POST['description']);
    
    if (!empty($service_name)) {
        $stmt = $pdo->prepare("INSERT INTO requests (user_id, service_name, description) VALUES (?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $service_name, $description]);
        $_SESSION['success'] = "Заявка успешно подана!";
        redirect('dashboard.php');
    }
}

// Получение заявок пользователя
$stmt = $pdo->prepare("SELECT * FROM requests WHERE user_id = ? ORDER BY request_date DESC");
$stmt->execute([$_SESSION['user_id']]);
$requests = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет — ServicePro</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #fafafa;
            color: #333;
            min-height: 100vh;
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
            z-index: 10;
        }

        .back-link:hover {
            opacity: 0.8;
        }

        .back-link::before {
            content: "←";
            font-size: 1.4rem;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        header {
            background: linear-gradient(135deg, #E48F42 0%, #D17A30 100%);
            color: white;
            padding: 1rem 0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            color: white;
            font-size: 1.8rem;
            font-weight: 700;
            text-decoration: none;
            letter-spacing: -0.5px;
        }

        .nav-links {
            display: flex;
            gap: 1.8rem;
            list-style: none;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s, transform 0.2s;
        }

        .nav-links a:hover {
            color: #fff;
            transform: scale(1.05);
        }

        .user-info {
            background: white;
            padding: 2rem;
            border-radius: 18px;
            margin: 2rem 0;
            box-shadow: 0 6px 20px rgba(0,0,0,0.06);
            text-align: center;
        }

        .user-info h2 {
            color: #E48F42;
            margin-bottom: 0.8rem;
            font-size: 1.8rem;
        }

        .user-info p {
            color: #666;
            font-size: 1.1rem;
        }

        .message {
            background: #f6fef8;
            color: #2e7d32;
            padding: 12px 20px;
            border-radius: 10px;
            margin: 1.5rem 0;
            font-weight: 500;
            border: 1px solid #c8e6c9;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .request-form, .requests-list {
            background: white;
            padding: 2rem;
            border-radius: 18px;
            margin: 2rem 0;
            box-shadow: 0 6px 20px rgba(0,0,0,0.06);
        }

        .section-title {
            color: #E48F42;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
        }

        .form-group {
            margin-bottom: 1.4rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #444;
            font-weight: 600;
            font-size: 1rem;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 1rem;
            background: #fdfdfd;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #E48F42;
            box-shadow: 0 0 0 3px rgba(228, 143, 66, 0.15);
        }

        .btn {
            background: #E48F42;
            color: white;
            padding: 14px 24px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 1.1rem;
            font-weight: 600;
            transition: background 0.3s, transform 0.2s;
        }

        .btn:hover {
            background: #d17a30;
            transform: translateY(-2px);
        }

        .requests-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
            font-size: 0.95rem;
        }

        .requests-table th,
        .requests-table td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .requests-table th {
            background: #fdf7f3;
            color: #E48F42;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
        }

        .requests-table tr:last-child td {
            border-bottom: none;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .status-pending { background: #fff8e1; color: #f57f17; }
        .status-in_progress { background: #e8f4fc; color: #1976d2; }
        .status-completed { background: #e8f5e9; color: #2e7d32; }
        .status-rejected { background: #ffebee; color: #c62828; }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }

            .user-info,
            .request-form,
            .requests-list {
                padding: 1.5rem;
            }

            .section-title {
                font-size: 1.6rem;
            }

            .requests-table {
                font-size: 0.85rem;
            }

            .requests-table th,
            .requests-table td {
                padding: 10px 8px;
            }
        }
    </style>
</head>
<body>

    <a href="index.php" class="back-link">Назад к сайту</a>

    <header>
        <div class="container">
            <nav class="navbar">
                <a href="index.php" class="logo">ServicePro</a>
                <ul class="nav-links">
                    <li><a href="index.php">Главная</a></li>
                    <li><a href="about.php">О компании</a></li>
                    <li><a href="logout.php">Выйти</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="user-info">
            <h2>Добро пожаловать, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>
            <p>Email: <?php echo htmlspecialchars($_SESSION['email']); ?></p>
        </div>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="message">
                ✅ <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <div class="request-form">
            <h2 class="section-title">Подать заявку</h2>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="service_name">Услуга</label>
                    <select name="service_name" id="service_name" required>
                        <option value="">Выберите услугу</option>
                        <option value="Техническое обслуживание">Техническое обслуживание</option>
                        <option value="Ремонтные работы">Ремонтные работы</option>
                        <option value="Консультация">Консультация</option>
                        <option value="Диагностика">Диагностика</option>
                        <option value="Другая услуга">Другая услуга</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="description">Описание проблемы</label>
                    <textarea name="description" id="description" rows="4" 
                              placeholder="Опишите подробно вашу проблему..."></textarea>
                </div>

                <button type="submit" name="submit_request" class="btn">Подать заявку</button>
            </form>
        </div>

        <div class="requests-list">
            <h2 class="section-title">Мои заявки</h2>
            <?php if (empty($requests)): ?>
                <p style="text-align: center; color: #777; font-style: italic;">У вас пока нет заявок.</p>
            <?php else: ?>
                <table class="requests-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Услуга</th>
                            <th>Дата подачи</th>
                            <th>Статус</th>
                            <th>Описание</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($requests as $request): ?>
                        <tr>
                            <td>#<?php echo $request['id']; ?></td>
                            <td><?php echo htmlspecialchars($request['service_name']); ?></td>
                            <td><?php echo date('d.m.Y H:i', strtotime($request['request_date'])); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $request['status']; ?>">
                                    <?php 
                                    $statuses = [
                                        'pending' => 'Ожидание',
                                        'in_progress' => 'В работе',
                                        'completed' => 'Завершено',
                                        'rejected' => 'Отклонено'
                                    ];
                                    echo $statuses[$request['status']] ?? 'Неизвестно'; 
                                    ?>
                                </span>
                            </td>
                            <td style="max-width: 250px; word-wrap: break-word;">
                                <?php echo htmlspecialchars($request['description'] ?? '—'); ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>