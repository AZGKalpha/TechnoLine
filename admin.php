<?php
include 'config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('login.php');
}

// Обновление статуса заявки
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $request_id = $_POST['request_id'];
    $status = $_POST['status'];
    
    $stmt = $pdo->prepare("UPDATE requests SET status = ? WHERE id = ?");
    if ($stmt->execute([$status, $request_id])) {
        $_SESSION['success'] = "Статус заявки обновлён!";
    } else {
        $_SESSION['error'] = "Ошибка при обновлении статуса!";
    }
    redirect('admin.php');
}

// Получение всех заявок с информацией о пользователях
$stmt = $pdo->prepare("
    SELECT r.*, u.full_name, u.email, u.phone 
    FROM requests r 
    JOIN users u ON r.user_id = u.id 
    ORDER BY r.request_date DESC
");
$stmt->execute();
$requests = $stmt->fetchAll();

// Получение статистики
$stats_stmt = $pdo->prepare("
    SELECT 
        COUNT(*) as total_requests,
        SUM(status = 'pending') as pending_requests,
        SUM(status = 'in_progress') as in_progress_requests,
        SUM(status = 'completed') as completed_requests,
        SUM(status = 'rejected') as rejected_requests
    FROM requests
");
$stats_stmt->execute();
$stats = $stats_stmt->fetch();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Панель администратора — ServicePro</title>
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
            max-width: 1400px;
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

        .admin-header {
            background: white;
            padding: 2rem;
            margin: 2rem 0;
            border-radius: 18px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.06);
            text-align: center;
        }

        .admin-header h1 {
            color: #E48F42;
            margin-bottom: 0.6rem;
            font-size: 2rem;
        }

        .admin-header p {
            color: #666;
            font-size: 1.1rem;
        }

        .message {
            padding: 12px 20px;
            border-radius: 10px;
            margin: 1.5rem 0;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .success {
            background: #f6fef8;
            color: #2e7d32;
            border: 1px solid #c8e6c9;
        }

        .error {
            background: #fff5f5;
            color: #d32f2f;
            border: 1px solid #ffcdd2;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }

        .stat-card {
            background: white;
            padding: 1.8rem 1.2rem;
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
        }

        .stat-number {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 0.4rem;
        }

        .stat-label {
            font-size: 1rem;
            color: #666;
        }

        /* Цвета статусов */
        .stat-card.total .stat-number { color: #E48F42; }
        .stat-card.pending .stat-number { color: #f39c12; }
        .stat-card.in_progress .stat-number { color: #9b59b6; }
        .stat-card.completed .stat-number { color: #27ae60; }
        .stat-card.rejected .stat-number { color: #e74c3c; }

        .requests-section {
            background: white;
            padding: 2rem;
            border-radius: 18px;
            margin: 2rem 0;
            box-shadow: 0 6px 20px rgba(0,0,0,0.06);
        }

        .requests-section h2 {
            color: #E48F42;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
        }

        .requests-table {
            width: 100%;
            border-collapse: collapse;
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

        .user-info {
            font-size: 0.9rem;
            color: #555;
        }

        .user-info strong {
            color: #333;
            display: block;
            margin-bottom: 4px;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-align: center;
        }

        .status-pending { background: #fff8e1; color: #f57f17; }
        .status-in_progress { background: #e8f4fc; color: #1976d2; }
        .status-completed { background: #e8f5e9; color: #2e7d32; }
        .status-rejected { background: #ffebee; color: #c62828; }

        .status-form {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .status-select {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: white;
            font-size: 0.9rem;
            min-width: 130px;
        }

        .btn-update {
            padding: 8px 16px;
            background: #E48F42;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
            font-size: 0.9rem;
        }

        .btn-update:hover {
            background: #d17a30;
        }

        @media (max-width: 900px) {
            .requests-table {
                font-size: 0.85rem;
            }
            .requests-table th,
            .requests-table td {
                padding: 10px 8px;
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .status-form {
                flex-direction: column;
                align-items: flex-start;
            }

            .status-select,
            .btn-update {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <a href="index.php" class="back-link">Назад к сайту</a>

    <header>
        <div class="container">
            <nav class="navbar">
                <a href="index.php" class="logo">ServicePro Admin</a>
                <ul class="nav-links">
                    <li><a href="index.php">Главная</a></li>
                    <li><a href="about.php">О компании</a></li>
                    <li><a href="logout.php">Выйти</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="admin-header">
            <h1>Панель администратора</h1>
            <p>Добро пожаловать, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>
        </div>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="message success">
                ✅ <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="message error">
                ❌ <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <div class="stats-grid">
            <div class="stat-card total">
                <div class="stat-number"><?php echo $stats['total_requests']; ?></div>
                <div class="stat-label">Всего заявок</div>
            </div>
            <div class="stat-card pending">
                <div class="stat-number"><?php echo $stats['pending_requests']; ?></div>
                <div class="stat-label">Ожидают</div>
            </div>
            <div class="stat-card in_progress">
                <div class="stat-number"><?php echo $stats['in_progress_requests']; ?></div>
                <div class="stat-label">В работе</div>
            </div>
            <div class="stat-card completed">
                <div class="stat-number"><?php echo $stats['completed_requests']; ?></div>
                <div class="stat-label">Завершено</div>
            </div>
            <div class="stat-card rejected">
                <div class="stat-number"><?php echo $stats['rejected_requests']; ?></div>
                <div class="stat-label">Отклонено</div>
            </div>
        </div>

        <div class="requests-section">
            <h2>Все заявки</h2>
            <?php if (empty($requests)): ?>
                <p style="text-align: center; color: #777; font-style: italic;">Заявок пока нет.</p>
            <?php else: ?>
                <table class="requests-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Пользователь</th>
                            <th>Услуга</th>
                            <th>Дата</th>
                            <th>Статус</th>
                            <th>Описание</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($requests as $request): ?>
                        <tr>
                            <td>#<?php echo $request['id']; ?></td>
                            <td>
                                <div class="user-info">
                                    <strong><?php echo htmlspecialchars($request['full_name']); ?></strong>
                                    <?php echo htmlspecialchars($request['email']); ?><br>
                                    <?php echo htmlspecialchars($request['phone']); ?>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars($request['service_name'] ?? '—'); ?></td>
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
                            <td style="max-width: 200px; word-wrap: break-word;">
                                <?php echo htmlspecialchars($request['description'] ?? '—'); ?>
                            </td>
                            <td>
                                <form method="POST" class="status-form">
                                    <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>">
                                    <select name="status" class="status-select">
                                        <option value="pending" <?php echo $request['status'] == 'pending' ? 'selected' : ''; ?>>Ожидание</option>
                                        <option value="in_progress" <?php echo $request['status'] == 'in_progress' ? 'selected' : ''; ?>>В работе</option>
                                        <option value="completed" <?php echo $request['status'] == 'completed' ? 'selected' : ''; ?>>Завершено</option>
                                        <option value="rejected" <?php echo $request['status'] == 'rejected' ? 'selected' : ''; ?>>Отклонено</option>
                                    </select>
                                    <button type="submit" name="update_status" class="btn-update">Обновить</button>
                                </form>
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