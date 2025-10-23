<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ТехноЛиния — IT-поддержка</title>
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
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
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

        .logo-img {
            height: 40px;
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
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            background: linear-gradient(to right, #fff9f5, #fff);
            padding-top: 80px;
            position: relative;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=1920&q=80') no-repeat center center;
            background-size: cover;
            opacity: 0.08;
            z-index: -1;
        }

        .hero-content {
            max-width: 850px;
            padding: 0 20px;
        }

        .hero-content h1 {
            font-size: 3.2rem;
            color: #E48F42;
            margin-bottom: 1.2rem;
            animation: fadeInUp 1s ease;
        }

        .hero-content p {
            font-size: 1.3rem;
            color: #555;
            margin-bottom: 2rem;
            animation: fadeInUp 1s ease 0.2s both;
        }

        .btn {
            display: inline-block;
            padding: 14px 36px;
            background: #E48F42;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            animation: fadeInUp 1s ease 0.4s both;
            box-shadow: 0 4px 12px rgba(228, 143, 66, 0.3);
        }

        .btn:hover {
            background: #d17a30;
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(228, 143, 66, 0.4);
        }

        /* Services Section */
        .services {
            padding: 6rem 0 4rem;
            background: #fafafa;
        }

        .section-title {
            text-align: center;
            font-size: 2.4rem;
            margin-bottom: 3.5rem;
            color: #E48F42;
        }

        /* Problems Section */
        .problems {
            background: white;
            padding: 4rem 0;
            margin: 3rem 0;
            border-radius: 18px;
        }

        .problems-content {
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
        }

        .problems-content h2 {
            font-size: 2rem;
            color: #E48F42;
            margin-bottom: 1.5rem;
        }

        .problems-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
            justify-items: center;
        }

        .problem-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            font-size: 1.1rem;
            color: #444;
            max-width: 240px;
        }

        .problem-item span {
            font-size: 1.8rem;
            margin-bottom: 0.6rem;
        }        

        /* Solutions Section */
        .solutions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2.2rem;
            margin-top: 2rem;
        }

        .solution-card {
            background: #fdf7f3;
            padding: 2rem;
            border-radius: 16px;
            transition: all 0.4s ease;
            opacity: 0;
            transform: translateY(20px);
        }

        .solution-card.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .solution-card h3 {
            color: #E48F42;
            margin-bottom: 1rem;
            font-size: 1.3rem;
        }

        .solution-card p {
            color: #555;
            font-size: 1rem;
        }

        /* Why Us */
        .why-us {
            background: #fafafa;
            padding: 4rem 0;
            margin: 4rem 0;
            border-radius: 18px;
        }

        .why-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .why-item {
            display: flex;
            gap: 12px;
            font-size: 1.05rem;
            color: #444;
        }

        .why-item strong {
            color: #E48F42;
        }

        /* Contact Section */
        .contact-info {
            text-align: center;
            margin: 4rem 0;
            padding: 2rem;
            background: white;
            border-radius: 18px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.06);
        }

        .contact-info h2 {
            color: #E48F42;
            margin-bottom: 1.5rem;
            font-size: 2rem;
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

        /* Footer */
        footer {
            text-align: center;
            padding: 2rem 0;
            color: #777;
            font-size: 0.95rem;
            background: #f5f5f5;
        }

        /* Footer Styles */
        .site-footer {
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
        transition: color 0.2s;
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

        /* Animations */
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

        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }

            .hero-content h1 {
                font-size: 2.2rem;
            }

            .hero-content p {
                font-size: 1.1rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .problems-list,
            .why-list {
                grid-template-columns: 1fr;
            }

            .site-footer {
                padding: 2rem 0 1rem;
            }
            
            .footer-grid {
                gap: 2rem;
            }
            
            .footer-bottom {
                font-size: 0.85rem;
            }
        }
    </style>
</head>
<body>

    <header>
        <div class="container">
            <nav class="navbar">
                <a href="index.php" class="logo">
                    <img src="img/logo.svg" alt="ТехноЛиния" class="logo-img">
                    <span class="logo-text">ТехноЛиния</span>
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

    <section class="hero">
        <div class="hero-content">
            <h1>IT-поддержка для сотрудников завода</h1>
            <p>Быстро. Надёжно. Без простоев.</p>
            <?php if (!isset($_SESSION['user_id'])): ?>
                <a href="register.php" class="btn">Подать заявку</a>
            <?php else: ?>
                <a href="<?php echo (isset($_SESSION['is_admin']) && $_SESSION['is_admin']) ? 'admin.php' : 'dashboard.php'; ?>" class="btn">
                    <?php echo (isset($_SESSION['is_admin']) && $_SESSION['is_admin']) ? 'Панель управления' : 'Мои заявки'; ?>
                </a>
            <?php endif; ?>
        </div>
    </section>

    <div class="container">
        <section class="problems">
            <div class="problems-content">
                <h2>Работаете на производстве и столкнулись с проблемой?</h2>
                <div class="problems-list">
                    <div class="problem-item"><span>🖥️</span> Компьютер не загружается?</div>
                    <div class="problem-item"><span>🖨️</span> Принтер «завис» или не печатает?</div>
                    <div class="problem-item"><span>🖨️</span> Закончился тонер в картридже?</div>
                    <div class="problem-item"><span>📁</span> Не открывается нужный файл или программа?</div>
                    <div class="problem-item"><span>📶</span> Пропал интернет или сеть?</div>
                    <div class="problem-item"><span>🔒</span> Забыли пароль от учётной записи?</div>
                </div>
                <p style="margin-top: 2rem; font-size: 1.2rem; color: #555;">
                    Не тратьте время на поиск решений — мы уже рядом!<br>
                    Наша команда обеспечивает оперативную IT-поддержку для всех подразделений завода — от цехов до офиса.
                </p>
            </div>
        </section>

        <section class="services">
            <h2 class="section-title">Что мы решаем?</h2>
            <div class="solutions-grid">
                <div class="solution-card">
                    <h3>Проблемы с Windows</h3>
                    <p>Сбои, обновления, настройка учётных записей, восстановление системы</p>
                </div>
                <div class="solution-card">
                    <h3>Обслуживание принтеров и МФУ</h3>
                    <p>Замена картриджей, устранение засоров, настройка драйверов</p>
                </div>
                <div class="solution-card">
                    <h3>Заправка картриджей</h3>
                    <p>Всегда в наличии совместимые и оригинальные варианты</p>
                </div>
                <div class="solution-card">
                    <h3>Подключение оборудования</h3>
                    <p>Сканеры, терминалы, промышленные ПК</p>
                </div>
                <div class="solution-card">
                    <h3>Корпоративные программы</h3>
                    <p>1С, SAP, внутренние системы завода</p>
                </div>
                <div class="solution-card">
                    <h3>Сетевые неполадки</h3>
                    <p>Потеря связи, доступ к серверам и общим папкам</p>
                </div>
            </div>
        </section>

        <section class="why-us">
            <div class="container">
                <h2 class="section-title">Почему выбирают нас?</h2>
                <div class="why-list">
                    <div class="why-item"><strong>✅</strong> Быстрый выезд на место — в течение 15–30 минут</div>
                    <div class="why-item"><strong>✅</strong> Знание специфики производства — понимаем, что простои = убытки</div>
                    <div class="why-item"><strong>✅</strong> Гарантия на все работы — если проблема вернётся, исправим бесплатно</div>
                    <div class="why-item"><strong>✅</strong> Чёткая отчётность — каждая заявка фиксируется и контролируется</div>
                    <div class="why-item"><strong>✅</strong> Поддержка в рабочее и нерабочее время — по согласованному графику</div>
                </div>
            </div>
        </section>

        <section class="contact-info">
            <h2>Нужна помощь прямо сейчас?</h2>
            <p>Подайте заявку через внутреннюю систему или позвоните нам напрямую — мы на связи!</p>
            <div class="contact-details">
                📞 Телефон поддержки: <a href="tel:+73436842525">+7 (34368) 4-25-25</a><br>
                📞 Горячая линия: <a href="tel:+79126452525">+7 (912) 645-25-25</a><br>
                ✉️ Email: <a href="mailto:support@tehnolinia.ru">support@tehnolinia.ru</a><br>
                📍 Локация: г. Верхняя Пышма, ул. Промышленная, д. 12, офис 305
            </div>
        </section>
    </div>

    <footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col logo-col">
                <a href="index.php" class="footer-logo">
                    <img src="img/logo.svg" alt="ТехноЛиния" class="logo-img">
                    <span class="footer-logo-text">ТехноЛиния</span>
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

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('.solution-card').forEach(card => {
                observer.observe(card);
            });
        });
    </script>
</body>
</html>