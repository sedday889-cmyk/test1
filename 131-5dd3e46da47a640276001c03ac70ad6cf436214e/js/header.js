// Вспомогательные функции для куки
function setCookie(name, value, days) {
    const date = new Date();
    date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
    document.cookie = `${name}=${value};expires=${date.toUTCString()};path=/`;
}

function getCookie(name, defaultValue = null) {
    const cookies = document.cookie.split(';');
    for (let cookie of cookies) {
        const [key, value] = cookie.trim().split('=');
        if (key === name) return value;
    }
    return defaultValue;
}

    // Настройки валют и выпадающих меню
let currentCurrency = 'RUB';

// Helper function to update language display flag - MOVED OUTSIDE DOMContentLoaded
function updateLanguageDisplay(lang) {
    const currentLangFlag = document.getElementById('current-lang-flag');
    
    if (currentLangFlag) {
        currentLangFlag.src = getInfoLang(lang)['flag'];
        currentLangFlag.alt = getInfoLang(lang)['lang'];
    } else {
        console.error('❌ Flag element not found: current-lang-flag');
        console.error('   This indicates a DOM structure issue. Check if header.php is loaded correctly.');
    }
}

// Функция загрузки языка
function loadLanguage(lang) {
    document.documentElement.lang = lang;

    // Update language dropdown display
    updateLanguageDisplay(lang);

    // Update submit button if function exists
    if (typeof updateSubmitButton === 'function') {
        updateSubmitButton();
    }

    // Update service language if function exists (for main page)
    if (typeof window.serviceLoader !== 'undefined' && window.serviceLoader.updateServiceLanguage) {
        window.serviceLoader.updateServiceLanguage(lang);
    }

    // Dispatch language change event for other components
    window.dispatchEvent(new CustomEvent('languageChanged', { detail: { language: lang } }));

    // Update profile page dynamic content if function exists
    if (typeof updateDynamicContent === 'function') {
        updateDynamicContent();
    }
}

// Refactored function to toggle a dropdown
function toggleDropdown(type, specificId = null) {
    let dropdown;
    if (specificId) {
        dropdown = document.getElementById(specificId).closest(`.${type}-dropdown`);
    } else {
        dropdown = document.querySelector(`.${type}-dropdown`);
    }
    if (dropdown) {
        dropdown.classList.toggle(`${type}-dropdown-open`);
    }
}

// Function to close dropdowns if open
function closeAllDropdowns(exceptType = null) {
    if (exceptType !== 'currency') {
        document.querySelectorAll('.currency-dropdown').forEach(dropdown => {
            dropdown.classList.remove('currency-dropdown-open');
        });
    }
    if (exceptType !== 'lang') {
        document.querySelector('.lang-dropdown')?.classList.remove('lang-dropdown-open');
    }
}

// Инициализация при загрузке
document.addEventListener('DOMContentLoaded', function () {
    const currencyToggle = document.getElementById('currency-toggle');
    const langToggle = document.getElementById('lang-toggle');
    const menuToggle = document.querySelector('.menu-toggle');

    // --- Dropdown Handlers ---

    // Currency Dropdown (Desktop)
    if (currencyToggle) {
        currencyToggle.addEventListener('click', function (e) {
            e.stopPropagation();
            closeAllDropdowns('currency');
            toggleDropdown('currency', 'currency-toggle');
        });
    }

    // Currency Dropdown (Mobile)
    const currencyToggleMobile = document.getElementById('currency-toggle-mobile');
    if (currencyToggleMobile) {
        currencyToggleMobile.addEventListener('click', function (e) {
            e.stopPropagation();
            closeAllDropdowns('currency');
            toggleDropdown('currency', 'currency-toggle-mobile');
        });
    }

    // Handle currency option clicks for both desktop and mobile
    document.querySelectorAll('.currency-option').forEach(option => {
        option.addEventListener('click', function () {
            const selectedCurrency = this.dataset.currency;
            const selectedCurrencySymbol = this.dataset.currencysymbol;
            if (currentCurrency !== selectedCurrency) {
                currentCurrency = selectedCurrency;
                const currencyDisplay = getDisplayCurrency(selectedCurrency);
                const currentCurrencyElement = document.getElementById('current-currency');
                const currentCurrencyMobileElement = document.getElementById('current-currency-mobile');
                
                if (currentCurrencyElement) {
                    currentCurrencyElement.textContent = currencyDisplay;
                }
                if (currentCurrencyMobileElement) {
                    currentCurrencyMobileElement.textContent = currencyDisplay;
                }
                setCookie('currency', selectedCurrency, 30);

                console.log(`Currency changed to ${selectedCurrency}, updating all currency-aware elements`);

                // Dispatch currency change event for all pages
                window.dispatchEvent(new CustomEvent('currencyChanged', { detail: { currency: selectedCurrency } }));

                // Call page-specific currency update functions if they exist
                if (typeof updateProfileCurrency === 'function') {
                    updateProfileCurrency(selectedCurrency);
                }
                if (typeof updateProfileCurrencyEnhanced === 'function') {
                    updateProfileCurrencyEnhanced(selectedCurrency);
                }
                if (typeof updatePageCurrency === 'function') {
                    updatePageCurrency(selectedCurrency);
                }
            }
            // Close all dropdowns including both currency dropdowns
            closeAllDropdowns();
        });
    });

    // Language Dropdown
    if (langToggle) {
        langToggle.addEventListener('click', function (e) {
            e.stopPropagation();
            closeAllDropdowns('lang');
            toggleDropdown('lang');
        });
    }

    document.querySelectorAll('.lang-option').forEach(option => {
        option.addEventListener('click', function () {
            const selectedLang = this.dataset.lang;
            console.log(`Language option clicked: ${selectedLang}`);
            
            if (selectedLang) {
                setCookie('language', selectedLang, 30);
                loadLanguage(selectedLang);
            } else {
                console.error(`❌ No language data found in clicked option`);
            }
            closeAllDropdowns();
        });
    });

    // Global click listener to close dropdowns
    document.addEventListener('click', function () {
        closeAllDropdowns();
    });

    // --- Mobile Menu ---
    if (menuToggle) {
        menuToggle.addEventListener('click', function () {
            const nav = document.getElementById('mainNav');
            nav.classList.toggle('active');
            
            // Close all dropdowns when mobile menu is toggled
            closeAllDropdowns();
        });
    }

    // Mobile dropdown toggles
    document.querySelectorAll('.dropdown > a').forEach(dropdownToggle => {
        dropdownToggle.addEventListener('click', function (e) {
            // Only handle on mobile
            if (window.innerWidth <= 992) {
                e.preventDefault();
                const dropdown = this.parentElement;
                const isActive = dropdown.classList.contains('active');
                
                // Close all other dropdowns
                document.querySelectorAll('.dropdown').forEach(d => {
                    if (d !== dropdown) {
                        d.classList.remove('active');
                    }
                });
                
                // Toggle current dropdown
                dropdown.classList.toggle('active');
            }
        });
    });

    // Close mobile menu when clicking outside
    document.addEventListener('click', function (e) {
        const nav = document.getElementById('mainNav');
        const menuToggle = document.querySelector('.menu-toggle');
        
        if (nav.classList.contains('active') && 
            !nav.contains(e.target) && 
            !menuToggle.contains(e.target)) {
            nav.classList.remove('active');
            closeAllDropdowns();
        }
    });

    // --- Initial Load ---

    // Load saved language from cookie with validation
    const savedLang = getCookie('language', 'tk');
    
    loadLanguage(savedLang);
    // Note: updateLanguageDisplay is already called inside loadLanguage

    // Load saved currency from cookie
    const savedCurrency = getCookie('currency', 'RUB');
    if (savedCurrency) {
        currentCurrency = savedCurrency;
        const currencyDisplay = getDisplayCurrency(savedCurrency);
        const currentCurrencyElement = document.getElementById('current-currency');
        const currentCurrencyMobileElement = document.getElementById('current-currency-mobile');
        
        if (currentCurrencyElement) {
            currentCurrencyElement.textContent = currencyDisplay;
        }
        if (currentCurrencyMobileElement) {
            currentCurrencyMobileElement.textContent = currencyDisplay;
        }
    }

    // --- Global Functions ---
    window.getCurrentCurrency = () => currentCurrency;
    
    // Expose language debugging functions
    window.updateLanguageDisplay = updateLanguageDisplay;
    window.loadLanguage = loadLanguage;
    
    // Language system initialized successfully

    // --- Mobile Currency Selector Logic ---
    var mobileCurrencySelect = document.getElementById('mobile-currency-select');
    if (mobileCurrencySelect) {
        // Set initial value from current currency or default to TMT
        mobileCurrencySelect.value = currentCurrency || 'RUB';
        
        // Change event
        mobileCurrencySelect.addEventListener('change', function () {
            var selected = this.value;
            if (selected !== currentCurrency) {
                currentCurrency = selected;
                setCookie('currency', selected, 30);
                // Update desktop currency display
                var currentCurrencyElement = document.getElementById('current-currency');
                if (currentCurrencyElement) currentCurrencyElement.textContent = getDisplayCurrency(selected);
                // Update mobile currency display (if any)
                var currentCurrencyMobileElement = document.getElementById('current-currency-mobile');
                if (currentCurrencyMobileElement) currentCurrencyMobileElement.textContent = getDisplayCurrency(selected);
                // Dispatch event and update all currency-aware elements
                window.dispatchEvent(new CustomEvent('currencyChanged', { detail: { currency: selected } }));
                if (typeof updateProfileCurrency === 'function') updateProfileCurrency(selected);
                if (typeof updateProfileCurrencyEnhanced === 'function') updateProfileCurrencyEnhanced(selected);
                if (typeof updatePageCurrency === 'function') updatePageCurrency(selected);
            }
        });
        // Listen for currency changes elsewhere
        window.addEventListener('currencyChanged', function(e) {
            if (e.detail && e.detail.currency && mobileCurrencySelect.value !== e.detail.currency) {
                mobileCurrencySelect.value = e.detail.currency;
            }
        });
    }
});

function getDisplayCurrency(isoCode) {
    const options = document.querySelectorAll('#currency-options .currency-option');

    for (const option of options) {
        const symbol = option.dataset.currencysymbol; 
        const code   = option.dataset.currency;
        if (isoCode == code) {
            const langDisplay = symbol + " " + code;
            return langDisplay;
        }
    }

    return null;
}

function getCurrencySymbol(isoCode) {
    const options = document.querySelectorAll('#currency-options .currency-option');

    for (const option of options) {
        const symbol = option.dataset.currencysymbol; 
        const code   = option.dataset.currency;
        if (isoCode == code) {
            return symbol;
        }
    }

    return null;
}

function getInfoLang(isoCode) {
    const options = document.querySelectorAll('#lang-options .lang-option');

    for (const option of options) {
        if (option.dataset.lang === isoCode) {
            return {
                lang: option.dataset.lang,
                flag: option.querySelector("img").src  // берём src картинки
            };
        }
    }

    return null;
}

function changeLanguage(lang) {
    document.documentElement.lang = lang;
    setCookie('language', lang, 30);
    updateTranslations();
    if (window.updatePopupLanguage) window.updatePopupLanguage();
    if (window.updatePaymentLanguage) window.updatePaymentLanguage();
    // Add more dynamic updaters as needed
    window.dispatchEvent(new CustomEvent('languageChanged', { detail: { language: lang } }));
}

// Standardize language detection
const currentLang = document.documentElement.lang || getCookie('language') || 'tk';

function updateTranslations() {
    const lang = document.documentElement.lang || getCookie('language') || 'tk';
    document.querySelectorAll('[data-translate]').forEach(el => {
        const key = element.getAttribute('data-translate');
        if (translations[lang] && translations[lang][key])
            if (element.tagName === 'INPUT' && element.hasAttribute('placeholder')) {
                element.placeholder = translations[lang][key];
            } else {
                var text = translations[lang][key];
                text = text.replace('{TELEGRAM_CHANNEL}', 'pullyru');
                text = text.replace('{TELEGRAM_CHANNEL}', 'pullyru');
                text = text.replace('{TELEGRAM_CHANNEL}', 'pullyru');
                element.innerHTML = text;
            }
    });
    document.querySelectorAll('[data-translate-placeholder]').forEach(el => {
        const key = element.getAttribute('data-translate-placeholder');
        if (translations[lang] && translations[lang][key]) {
            el.placeholder = translations[lang][key];
        }
    });
    // Add more selectors as needed
}