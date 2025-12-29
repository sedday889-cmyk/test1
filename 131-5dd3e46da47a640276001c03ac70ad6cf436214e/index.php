<?php
// Управление сессиями должно быть первым, до любого HTML вывода
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/session_manager.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db_connect.php';


// Запускаем безопасную сессию если функции доступны
if (function_exists('startSecureSession')) {
    startSecureSession();
}
?>
<!DOCTYPE html>
<html lang="tk">
<head>
    <?php include($_SERVER['DOCUMENT_ROOT'] . '/includes/header_real.php') ?>
    <link rel="stylesheet" href="<?= BASE_URL ?>/styles/main.css?v=<?=VERSION ?>">
</head>
<body>

    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div style="text-align: center;">
            <div class="loading-spinner"></div>
            <div class="loading-text" data-key="loading.services">Hyzmatlary ýükleýäris...</div>
        </div>
    </div>

    <?php include($_SERVER['DOCUMENT_ROOT'] . '/includes/header.php') ?>

    <center>
        <div class="operators-container" id="operatorsContainer">
            <h1 class="page-title" data-key="pages.operators.title">Hyzmaty saýlaň</h1>

            <div class="operators-grid" id="operatorsGrid">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </center>

    <?php include(__DIR__ . '/includes/footer.php') ?>



    <script>
        // Enhanced loading and animation system
        class ServiceLoader {
            constructor() {
                this.loadingOverlay = document.getElementById('loadingOverlay');
                this.operatorsContainer = document.getElementById('operatorsContainer');
                this.operatorsGrid = document.getElementById('operatorsGrid');
                this.retryCount = 0;
                this.maxRetries = 3;
                this.services = []; // Store services for language updates
            }

            async loadServices() {
                try {
                    // Simulate minimum loading time for smooth UX
                    const [services] = await Promise.all([
                        this.fetchServices(),
                        this.delay(200) // Minimum loading time
                    ]);

                    this.renderServices(services);
                    this.hideLoading();
                } catch (error) {
                    this.handleError(error);
                }
            }

            async fetchServices() {
                // For now, use the PHP-generated content
                // In the future, this could be an AJAX call
                return <?php
                    $serviceSystem = new ServiceSystem($conn);
                    $services = $serviceSystem->getEnabledServices();
                    echo json_encode($services, JSON_UNESCAPED_UNICODE);
                ?>;
            }

            renderServices(services) {
                this.services = services; // Store services for language updates
                this.operatorsGrid.innerHTML = '';

                services.forEach((service, index) => {
                    const card = this.createServiceCard(service, index);
                    this.operatorsGrid.appendChild(card);
                });

                // Trigger staggered animations
                setTimeout(() => {
                    this.operatorsContainer.classList.add('loaded');
                }, 100);
            }

            // Функция обновления языка для сервисов
            updateServiceLanguage(lang) {
                this.services.forEach((service, index) => {
                    const card = document.querySelector(`.operator-card:nth-child(${index + 1})`);
                    if (card) {
                        const nameElement = card.querySelector('.operator-name');
                        const descElement = card.querySelector('.operator-description');
                        const badgeElement = card.querySelector('.operator-badge');

                        if (nameElement) {
                            const serviceName = service[`name_${lang}`] || service.name_tk;
                            nameElement.textContent = serviceName;
                        }

                        if (descElement) {
                            const serviceDesc = service[`description_${lang}`] || service.description_tk;
                            descElement.textContent = serviceDesc;
                        }

                        if (badgeElement && service.is_new == 1) {
                            const badgeText = translations[lang]?.['badges.new'] || 'Täze';
                            badgeElement.textContent = badgeText;
                        }
                    }
                });
            }

            createServiceCard(service, index) {
                const card = document.createElement('a');
                card.className = 'operator-card';
                card.style.animationDelay = `${index * 0.1}s`;

                if (service.name_en === 'Callola') {
                    card.href = 'https://callola.net/';
                    card.target = '_blank';
                } else {
                    card.href = `<?= BASE_URL ?>/pages/pay/index.php?service=${service.id}`;
                }

                // Get current language for initial display
                const currentLang = document.documentElement.lang || 'tk';
                const serviceName = service[`name_${currentLang}`] || service.name_tk;
                const serviceDesc = service[`description_${currentLang}`] || service.description_tk;
                const badgeText = translations[currentLang]?.['badges.new'] || 'Täze';

                card.innerHTML = `
                    <div class="operator-logo-container">
                        <img src="<?= BASE_URL ?>/images/${service.logo}"
                             alt="${serviceName}"
                             class="operator-logo"
                             loading="lazy">
                        ${service.is_new == 1 ? `<div class="operator-badge">${badgeText}</div>` : ''}
                    </div>
                    <div class="operator-info">
                        <div class="operator-name">${serviceName}</div>
                        <div class="operator-description">${serviceDesc}</div>
                    </div>
                `;

                return card;
            }

            hideLoading() {
                this.loadingOverlay.style.opacity = '0';
                setTimeout(() => {
                    this.loadingOverlay.style.display = 'none';
                }, 500);
            }

            handleError(error) {
                console.error('Failed to load services:', error);

                if (this.retryCount < this.maxRetries) {
                    this.retryCount++;
                    setTimeout(() => this.loadServices(), 2000);
                    return;
                }

                this.operatorsGrid.innerHTML = `
                    <div class="error-message">
                        <h3>Hyzmatlary ýüklemekde ýalňyşlyk</h3>
                        <p>Bagyşlaň, hyzmatlary ýükläp bilmedik. Täzeden synanyşyň.</p>
                        <button class="retry-btn" onclick="serviceLoader.loadServices()">
                            Täzeden synanyş
                        </button>
                    </div>
                `;
                this.hideLoading();
            }

            delay(ms) {
                return new Promise(resolve => setTimeout(resolve, ms));
            }
        }

        // Initialize and load services
        const serviceLoader = new ServiceLoader();

        // Make serviceLoader globally accessible for header.js
        window.serviceLoader = serviceLoader;

        // Load services when page is ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => {
                serviceLoader.loadServices();
                updateTranslations();

                // Listen for language changes
                document.addEventListener('languageChanged', function() {
                    updateTranslations();
                });
            });
        } else {
            serviceLoader.loadServices();
            updateTranslations();

            // Listen for language changes
            document.addEventListener('languageChanged', function() {
                updateTranslations();
            });
        }

        // Add smooth scroll for mobile
        if ('scrollBehavior' in document.documentElement.style) {
            document.documentElement.style.scrollBehavior = 'smooth';
        }

        // Add touch feedback for mobile
        if ('ontouchstart' in window) {
            document.body.classList.add('touch-device');

            // Add touch feedback
            document.addEventListener('touchstart', function(e) {
                if (e.target.closest('.operator-card')) {
                    e.target.closest('.operator-card').style.transform = 'translateY(-4px) scale(0.98)';
                }
            });

            document.addEventListener('touchend', function(e) {
                if (e.target.closest('.operator-card')) {
                    e.target.closest('.operator-card').style.transform = '';
                }
            });
        }

        // Performance optimization: Lazy load images
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src || img.src;
                        img.classList.remove('lazy');
                        observer.unobserve(img);
                    }
                });
            });

            // Observe all images when they're added
            const observeImages = () => {
                document.querySelectorAll('img[loading="lazy"]').forEach(img => {
                    imageObserver.observe(img);
                });
            };

            // Initial observation
            setTimeout(observeImages, 1000);
        }
    </script>

    <!-- Include popup script -->
    <script>
        // Make BASE_URL available to popup script
        window.PULLY_BASE_URL = '<?= BASE_URL ?>';
    </script>
    <script src="<?= BASE_URL ?>/includes/popup.js?v=<?= VERSION ?>"></script>
</body>
</html>