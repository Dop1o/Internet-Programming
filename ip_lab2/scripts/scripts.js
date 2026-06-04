document.addEventListener('DOMContentLoaded', function() {
    // Элементы
    const sections = document.querySelectorAll('section');
    const markers = document.querySelectorAll('.marker');
    const burgerMenu = document.querySelector('.burger-menu');
    const sidebar = document.querySelector('.sidebar');
    
    // Переменные для отслеживания скролла
    let isScrolling = false;
    let scrollTimeout;

    // Создаем мобильное меню
    let mobileMenu = document.querySelector('.mobile-menu');
    
    if (!mobileMenu) {
        mobileMenu = document.createElement('div');
        mobileMenu.className = 'mobile-menu';
        mobileMenu.innerHTML = `
            <div class="mobile-menu-header">
                <div class="mobile-logo">
                    <img src="images/logo.png" alt="RITG" class="logo-image">
                </div>
                <button class="mobile-menu-close" aria-label="Закрыть меню">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <nav class="mobile-nav">
                <div class="mobile-nav-section">
                    <h3 class="mobile-nav-title">Навигация</h3>
                    <a href="#main-content-wrapper" class="mobile-nav-link">Главная</a>
                    <a href="#wms-section" class="mobile-nav-link">Услуги</a>
                    <a href="#" class="mobile-nav-link">Портфолио</a>
                    <a href="#" class="mobile-nav-link">Отзывы</a>
                    <a href="#" class="mobile-nav-link">Новости</a>
                    <a href="#" class="mobile-nav-link">Контакты</a>
                </div>
                <div class="mobile-nav-section">
                    <h3 class="mobile-nav-title">Услуги</h3>
                    <a href="#" class="mobile-nav-link">Разработка ПО</a>
                    <a href="#" class="mobile-nav-link">Мобильная разработка</a>
                    <a href="#" class="mobile-nav-link">ИТ-консалтинг</a>
                    <a href="#" class="mobile-nav-link">Автоматизация склада</a>
                    <a href="#" class="mobile-nav-link">Банковское ПО</a>
                    <a href="#" class="mobile-nav-link">Речевые технологии</a>
                </div>
            </nav>
            <div class="mobile-menu-footer">
                <div class="mobile-social">
                    <a href="https://vk.com/blsh1" class="mobile-social-link" aria-label="VK">
                        <i class="fab fa-vk"></i>
                    </a>
                    <a href="#" class="mobile-social-link" aria-label="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="mobile-social-link" aria-label="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                </div>
                <div class="mobile-language">
                    <a href="#" class="mobile-lang-link active">RUS</a>
                    <span class="mobile-lang-separator">/</span>
                    <a href="#" class="mobile-lang-link">ENG</a>
                </div>
            </div>
        `;
        document.body.appendChild(mobileMenu);
    }

    // Создаем оверлей
    let overlay = document.querySelector('.overlay');
    if (!overlay) {
        overlay = document.createElement('div');
        overlay.className = 'overlay';
        document.body.appendChild(overlay);
    }

    // Функция открытия/закрытия меню
    function toggleMenu() {
        burgerMenu.classList.toggle('active');
        mobileMenu.classList.toggle('active');
        overlay.classList.toggle('active');
        
        if (mobileMenu.classList.contains('active')) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = '';
        }
    }

    // Закрытие меню
    function closeMenu() {
        burgerMenu.classList.remove('active');
        mobileMenu.classList.remove('active');
        overlay.classList.remove('active');
        document.body.style.overflow = '';
    }

    // Обработчик клика по бургеру
    if (burgerMenu) {
        burgerMenu.addEventListener('click', function(e) {
            e.stopPropagation();
            toggleMenu();
        });
    }

    // Кнопка закрытия в меню
    const closeButton = document.querySelector('.mobile-menu-close');
    if (closeButton) {
        closeButton.addEventListener('click', closeMenu);
    }

    // Закрытие меню при клике на оверлей
    overlay.addEventListener('click', closeMenu);

    // Закрытие меню при клике на ссылку
    const mobileNavLinks = document.querySelectorAll('.mobile-nav-link');
    mobileNavLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            
            if (targetId && targetId !== '#') {
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    targetElement.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
            
            closeMenu();
        });
    });
});