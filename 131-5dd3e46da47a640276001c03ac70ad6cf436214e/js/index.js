// Вспомогательные функции для куки
function setCookie(name, value, days) {
    const date = new Date();
    date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
    document.cookie = `${name}=${value};expires=${date.toUTCString()};path=/`;
}

function getCookie(name) {
    const cookies = document.cookie.split(';');
    for (let cookie of cookies) {
        const [key, value] = cookie.trim().split('=');
        if (key === name) return value;
    }
    return null;
}

// Загрузка данных из куки
function loadFromCookies() {
    const savedPhoneOwn = getCookie('own_phone');
    const savedPhone = getCookie('tmcell_phone');
    const savedAmount = getCookie('tmcell_amount');

    if (savedPhoneOwn) phoneInputOwn.value = savedPhoneOwn;
    if (savedPhone) phoneInput.value = savedPhone;
    if (savedAmount) amountInput.value = savedAmount;
    
    updateSubmitButton();
}

// Сохранение данных в куки
function saveToCookies() {
    setCookie('own_phone', phoneInputOwn.value, 30);
    setCookie('tmcell_phone', phoneInput.value, 30);
    setCookie('tmcell_amount', amountInput.value, 30);
}

// Инициализация при загрузке
document.addEventListener('DOMContentLoaded', function() {
    // Устанавливаем туркменский по умолчанию
    const savedLang = localStorage.getItem('lang') || 'tk';
    loadLanguage(savedLang);

    // Обработчики для кнопок языка
    document.querySelectorAll('.lang-switcher button').forEach(btn => {
        btn.addEventListener('click', function() {
            const lang = this.getAttribute('data-lang');
            localStorage.setItem('lang', lang);
            loadLanguage(lang);
        });
    });

    // Мобильное меню
    document.querySelector('.menu-toggle').addEventListener('click', function() {
        document.getElementById('mainNav').classList.toggle('active');
    });

    // Инициализация
    loadFromCookies();


});