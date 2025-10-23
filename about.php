<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>О компании — ТехноЛиния</title>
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
            line-height: 1.6;
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header */
        header {
            background: linear-gradient(135deg, #E48F42 0%, #D17A30 100%);
            color: white;
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            text-decoration: none;
            height: 40px;
        }

        .logo img {
            height: 100%;
            width: auto;
            max-width: 200px;
            object-fit: contain;
        }

        .logo-text {
            color: white;
            font-size: 1.8rem;
            font-weight: 700;
            letter-spacing: -0.5px;
            margin-left: 12px;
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

        /* Hero Section */
        .hero {
            padding: 4rem 0;
            text-align: center;
            margin-bottom: 3rem;
        }

        .hero h1 {
            font-size: 2.8rem;
            color: #E48F42;
            margin-bottom: 1.5rem;
        }

        /* About Section */
        .about-section {
            background: white;
            padding: 3rem 2rem;
            margin: 2rem 0;
            border-radius: 18px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.06);
        }

        .about-content h2 {
            color: #E48F42;
            margin-bottom: 1.8rem;
            font-size: 2.2rem;
            text-align: center;
        }

        .about-text {
            font-size: 1.05rem;
            color: #444;
            margin-bottom: 2.5rem;
            text-align: justify;
        }

        .about-text p {
            margin-bottom: 1.2rem;
        }

        /* Why Us Grid */
        .why-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 2rem;
            margin-top: 2.5rem;
            justify-items: center;
        }

        .why-card {
            text-align: center;
            padding: 2rem 1.5rem;
            background: #fdf7f3;
            border-radius: 16px;
            max-width: 320px;
            transition: all 0.4s ease;
        }

        .why-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 20px rgba(228, 143, 66, 0.15);
        }

        .why-card h3 {
            color: #E48F42;
            margin: 1rem 0 0.8rem;
            font-size: 1.3rem;
        }

        .why-card p {
            font-size: 1rem;
            color: #555;
            margin: 0;
        }

        /* Clients & Contact */
        .clients-section,
        .contact-section {
            background: white;
            padding: 3rem 2rem;
            margin: 2rem 0;
            border-radius: 18px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.06);
            text-align: center;
        }

        .clients-section h2,
        .contact-section h2 {
            color: #E48F42;
            margin-bottom: 1.5rem;
            font-size: 2rem;
        }

        .clients-text {
            font-size: 1.1rem;
            color: #555;
            max-width: 800px;
            margin: 0 auto 2rem;
        }

        .contact-details {
            font-size: 1.2rem;
            color: #444;
            line-height: 2;
        }

        .contact-details a {
            color: #E48F42;
            text-decoration: none;
        }

        .contact-details a:hover {
            text-decoration: underline;
        }

        /* Footer Styles */
        .site-footer {
            text-align: center;
            background: #2c2c2c;
            color: #ddd;
            padding: 3rem 0 1.5rem;
            margin-top: 4rem;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 2.5rem;
            margin-bottom: 2rem;
        }

        .footer-col h3 {
            color: #E48F42;
            margin-bottom: 1.2rem;
            font-size: 1.3rem;
        }

        .footer-logo {
            display: inline-block;
            margin-bottom: 1rem;
            text-decoration: none;
        }

        .footer-logo-text {
            color: white;
            font-size: 1.8rem;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .footer-tagline {
            color: #aaa;
            font-size: 0.95rem;
            margin-top: 0.5rem;
        }

        .footer-contacts li,
        .footer-links li {
            margin-bottom: 0.8rem;
            list-style: none;
        }

        .footer-contacts li,
        .footer-links li a {
            color: #ccc;
            text-decoration: none;
            font-size: 0.95rem;
        }

        .footer-links li a:hover,
        .footer-contacts a:hover {
            color: #E48F42;
        }

        .social-icons-wrapper {
            display: flex;
            justify-content: center;
            margin: 1rem 0;
        }

        .social-icons {
            display: flex;
            gap: 16px;
        }

        .social-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: #3a3a3a;
            border-radius: 50%;
            color: white;
            text-decoration: none;
            font-size: 1.2rem;
            transition: background 0.3s, transform 0.2s;
        }

        .social-icon:hover {
            background: #E48F42;
            transform: translateY(-3px);
        }

        .footer-note {
            color: #888;
            font-size: 0.85rem;
            margin-top: 1rem;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 1.5rem;
            border-top: 1px solid #444;
            color: #999;
            font-size: 0.9rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }

            .hero h1 {
                font-size: 2.2rem;
            }

            .why-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <header>
        <div class="container">
            <nav class="navbar">
                <a href="index.php" class="logo">
                    <img src="img/logo.svg" alt="ТехноЛиния">
                </a>
                <ul class="nav-links">
                    <li><a href="index.php">Главная</a></li>
                    <li><a href="about.php">О компании</a></li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                            <li><a href="admin.php">Панель администратора</a></li>
                        <?php else: ?>
                            <li><a href="dashboard.php">Личный кабинет</a></li>
                        <?php endif; ?>
                        <li><a href="logout.php">Выйти</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Войти</a></li>
                        <li><a href="register.php">Регистрация</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <div class="container">
        <section class="hero">
            <h1>Мы — ваша IT-поддержка на производстве</h1>
        </section>

        <div class="about-section">
            <div class="about-content">
                <h2>О компании</h2>
                <div class="about-text">
                    <p>
                        Компания «ТехноЛиния» специализируется на локальной IT-поддержке сотрудников крупных промышленных предприятий. Мы работаем непосредственно на территории завода, знаем его инфраструктуру и особенности ИТ-среды — от цеховых терминалов до бухгалтерских ПК.
                    </p>
                    <p>
                        С 2015 года мы обеспечиваем бесперебойную работу сотен рабочих мест, минимизируя простои и помогая сотрудникам сосредоточиться на главном — производстве.
                    </p>
                </div>

                <h2 style="text-align: center; margin: 2.5rem 0 1.5rem; color: #E48F42;">Почему именно мы?</h2>
                <div class="why-grid">
                    <div class="why-card">
                        <h3>Мы «свои» на заводе</h3>
                        <p>Наши инженеры постоянно находятся на территории, знают расположение подразделений и особенности оборудования.</p>
                    </div>
                    <div class="why-card">
                        <h3>Фокус на производственной эффективности</h3>
                        <p>Понимаем: каждая минута простоя — это потеря. Поэтому реагируем мгновенно и решаем проблемы с первого раза.</p>
                    </div>
                    <div class="why-card">
                        <h3>Прозрачность и контроль</h3>
                        <p>Каждая заявка регистрируется в системе, имеет статус и срок исполнения. Вы всегда в курсе, что и когда сделано.</p>
                    </div>
                </div>
            </div>
        </div>

        <section class="clients-section">
            <h2>Наши клиенты</h2>
            <p class="clients-text">
                Мы гордимся долгосрочным сотрудничеством с ведущим металлургическим комбинатом региона и крупнейшим автосборочным предприятием Свердловской области. Нам доверяют, потому что мы говорим на одном языке с производством.
            </p>
        </section>

        <section class="contact-section">
            <h2>Остались вопросы?</h2>
            <p class="clients-text">
                Хотите узнать больше о том, как мы можем упростить IT-процессы на вашем предприятии?<br>
                Свяжитесь с нами — расскажем, покажем, поможем!
            </p>
            <div class="contact-details">
                📞 <a href="tel:+73436842525">+7 (34368) 4-25-25</a> | 
                ✉️ <a href="mailto:support@tehnolinia.ru">support@tehnolinia.ru</a> | 
                🕒 Пн–Пт: 8:00–20:00, Сб: 9:00–16:00
            </div>
        </section>
    </div>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col logo-col">
                    <a href="index.php" class="footer-logo">
                        <img src="img/logo.svg" alt="ТехноЛиния" style="height: 40px; width: auto;">
                    </a>
                    <p class="footer-tagline">IT-поддержка для промышленных предприятий</p>
                </div>

                <div class="footer-col">
                    <h3>Контакты</h3>
                    <ul class="footer-contacts">
                        <li>📞 +7 (34368) 4-25-25</li>
                        <li>📞 +7 (912) 645-25-25</li>
                        <li>✉️ <a href="mailto:support@tehnolinia.ru">support@tehnolinia.ru</a></li>
                        <li>📍 г. Верхняя Пышма,<br> ул. Промышленная, д. 12, оф. 305</li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h3>Навигация</h3>
                    <ul class="footer-links">
                        <li><a href="index.php">Главная</a></li>
                        <li><a href="about.php">О компании</a></li>
                        <?php if (!isset($_SESSION['user_id'])): ?>
                            <li><a href="login.php">Войти</a></li>
                            <li><a href="register.php">Регистрация</a></li>
                        <?php else: ?>
                            <li><a href="<?php echo (isset($_SESSION['is_admin']) && $_SESSION['is_admin']) ? 'admin.php' : 'dashboard.php'; ?>">
                                Личный кабинет
                            </a></li>
                            <li><a href="logout.php">Выйти</a></li>
                        <?php endif; ?>
                    </ul>
                </div>

                <div class="footer-col">
                    <h3>Мы в сети</h3>
                    <div class="social-icons-wrapper">
                    <div class="social-icons">
                        <a href="#" aria-label="Telegram" class="social-icon">📱</a>
                        <a href="#" aria-label="Email" class="social-icon">✉️</a>
                        <a href="#" aria-label="Внутренний портал" class="social-icon">🏢</a>
                    </div>
                </div>
                    <p class="footer-note">Поддержка по внутренней системе завода</p>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; 2025 ТехноЛиния. Все права защищены.</p>
            </div>
        </div>
    </footer>

</body>
</html>