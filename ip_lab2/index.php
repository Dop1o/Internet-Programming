<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Автоматизация склада | RITG</title>
</head>
<body>
    <!-- Левый фиксированный сайдбар -->
    <aside class="sidebar">
        <div class="sidebar-top">
            <div class="logo-container">
                <a href="#" class="logo-link">
                    <img src="images/logo.png" alt="RITG" class="logo-image">
                </a>
            </div>

            <button class="burger-menu" aria-label="Меню">
                <span class="burger-line burger-line-top"></span>
                <span class="burger-line burger-line-middle"></span>
                <span class="burger-line burger-line-bottom"></span>
            </button>
        </div>

        <div class="social-icons">
            <a href="https://vk.com/blsh1" class="social-link" aria-label="VK">
                <div class="social-border">
                    <i class="fab fa-vk"></i>
                </div>
            </a>
            <a href="#" class="social-link" aria-label="Facebook">
                <div class="social-border">
                    <i class="fab fa-facebook-f"></i>
                </div>
            </a>
            <a href="#" class="social-link" aria-label="Instagram">
                <div class="social-border">
                    <i class="fab fa-instagram"></i>
                </div>
            </a>
        </div>

        <div class="language-switcher">
            <a href="#" class="lang-link lang-active">RUS</a>
            <span class="lang-separator">/</span>
            <a href="#" class="lang-link">ENG</a>
        </div>
    </aside>

    <!-- Основной контент -->
    <main class="main-content-wrapper" id="main-content-wrapper">
        <section class="section">
            <div class="container">
                <div class="grid">
                    <div class="image">
                        <img src="images/main-image.png" alt="Автоматизация склада" class="img">
                    </div>
                    
                    <div class="text">
                        <h1 class="title">АВТОМАТИЗАЦИЯ СКЛАДА</h1>
                        <p class="description">
                            Научная система автоматизации учета деятельности склада - это отличное решение
                            для вашего складского комплекса
                        </p>
                    </div>
                </div>
                
                <div class="page-markers">
                    <a href="#main-content-wrapper" class="marker marker-active" aria-label="Страница 1"></a>
                    <a href="#wms-section" class="marker" aria-label="Страница 2"></a>
                </div>
            </div>
        </section>

        <!-- Секция 2: Q2-WMS -->
        <section class="wms-section" id="wms-section">
            <div class="wms-container">
                <div class="wms-grid">
                    <div class="wms-content">
                        <div class="wms-text-block">
                            <p class="wms-text">
                                <strong>Q2-WMS</strong> позволяет разграничить права доступа клиента и сотрудника. 
                                Оптимизировать складское пространство за счет анализа загруженности стеллажей. 
                                После этого вы сможете увеличить пропускную способность склада.
                            </p>
                        </div>
                        
                        <div class="wms-text-block">
                            <p class="wms-text">
                                Система Q2-WMS также поможет в генерации отчетов и ведении контроля сотрудников. 
                                Каждый товар закреплен в системе и риск его «исчезновения» сведется к минимуму.
                            </p>
                        </div>
                        
                        <h4 class="services-title">Специалисты RITG гарантируют оказание вам следующих услуг:</h4>
                        
                        <div class="services-list-grid">
                            <ul class="services-list">
                                <li><span>Автоматизированный складской учет</span></li>
                                <li><span>Мониторинг операций и отчетность</span></li>
                                <li><span>Управление персоналом</span></li>
                            </ul>
                            <ul class="services-list">
                                <li><span>Разграничение прав доступа</span></li>
                                <li><span>Оценка работы эффективности персонала</span></li>
                                <li><span>Согласование перечня оборудования</span></li>
                            </ul>
                        </div>
                        
                        <a href="#" class="btn btn-learn-more">
                            Узнать больше <span class="arrow">›</span>
                        </a>
                    </div>
                    
                    <div class="wms-cards">
                        <div class="cards-row">
                            <div class="card">
                                <div class="card-icon">
                                    <img src="images/first-card-image.png" alt="Организация комплектации" class="card-img">
                                </div>
                                <span class="card-title">Организация комплектации</span>
                            </div>
                            <div class="card">
                                <div class="card-icon">
                                    <img src="images/second-card-image.png" alt="Оптимизация бизнес-процессов" class="card-img">
                                </div>
                                <span class="card-title-mid">Оптимизация бизнес-процессов</span>
                            </div>
                        </div>
                        <div class="cards-row cards-row-bottom">
                            <div class="card">
                                <div class="card-icon">
                                    <img src="images/last-card-image.png" alt="Контроль сроков хранения" class="card-img">
                                </div>
                                <span class="card-title">Контроль сроков хранения</span>
                            </div>
                            <div class="card card-hidden"></div>
                        </div>
                    </div>
                </div>
                
                <div class="page-markers page-markers-bottom">
                    <a href="#main-content-wrapper" class="marker" aria-label="Страница 1"></a>
                    <a href="#wms-section" class="marker marker-active" aria-label="Страница 2"></a>
                </div>
            </div>
        </section>

        <!-- Футер -->
        <footer class="footer">
            <div class="footer-container">
                <nav class="footer-nav">
                    <div class="footer-nav-col">
                        <a href="#" class="footer-link">ГЛАВНАЯ</a>
                        <a href="#" class="footer-link">УСЛУГИ</a>
                        <a href="#" class="footer-link">ПОРТФОЛИО</a>
                        <a href="#" class="footer-link">ОТЗЫВЫ</a>
                        <a href="#" class="footer-link">НОВОСТИ</a>
                        <a href="#" class="footer-link">КОНТАКТЫ</a>
                    </div>
                    <div class="footer-nav-col">
                        <a href="#" class="footer-link">РАЗРАБОТКА ПО</a>
                        <a href="#" class="footer-link">МОБИЛЬНАЯ РАЗРАБОТКА</a>
                        <a href="#" class="footer-link">ИТ-КОНСАЛТИНГ</a>
                        <a href="#" class="footer-link">АВТОМАТИЗАЦИЯ СКЛАДА</a>
                        <a href="#" class="footer-link">БАНКОВСКОЕ ПО</a>
                        <a href="#" class="footer-link">РЕЧЕВЫЕ ТЕХНОЛОГИИ</a>
                    </div>
                </nav>
                
                <a href="#" class="btn btn-contact">
                    Связаться с нами
                </a>
            </div>
        </footer>
    </main>

    <script src="scripts/scripts.js" defer></script>
</body>
</html>