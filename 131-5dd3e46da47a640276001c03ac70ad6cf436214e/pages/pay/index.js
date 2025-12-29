
// Элементы DOM
const phoneInputOwn = document.getElementById('phone_own');
const phoneInput = document.getElementById('phone');
const amountInput = document.getElementById('amount');
const amountButtons = document.querySelectorAll('.amount-btn');
const submitBtn = document.getElementById('submitBtn');
const paymentForm = document.getElementById('paymentForm');
const formCurrency = document.getElementById('form-currency');
let exchangeRate = null;
var isTmcell = false;

// Загрузка данных из куки
function loadFromCookies() {
    const savedPhoneOwn = getCookie('own_phone');
    const savedPhone = getCookie('tmcell_phone');
    const savedAmount = getCookie('tmcell_amount');
    const savedWifiRegion = getCookie('wifi_region');
    const savedWifiPhone = getCookie('wifi_phone');
    const savedCurrency = getCookie('currency', 'RUB');

    if (savedPhone && isTmcell)
            phoneInput.value = savedPhone;

    if (savedPhoneOwn)
        if (!phoneInputOwn.value.trim())
            phoneInputOwn.value = savedPhoneOwn;
    if (savedAmount) amountInput.value = savedAmount;
    if (savedCurrency) formCurrency.value = savedCurrency;

    if (!isTmcell) {
        if (savedWifiRegion) document.getElementById('region-select').value = savedWifiRegion;
        if (savedWifiPhone) phoneInput.value = savedWifiPhone;
    }
    
    //updateSubmitButton();
}

// Сохранение данных в куки
function saveToCookies() {
    setCookie('own_phone', phoneInputOwn.value, 369);
    if (isTmcell)
        setCookie('tmcell_phone', phoneInput.value, 369);

    if (!isTmcell) {
        var regionSelect = document.getElementById('region-select');
        setCookie('wifi_region', regionSelect.value, 369);
        setCookie('wifi_phone', phoneInput.value, 369);
    }
    setCookie('tmcell_amount', amountInput.value, 369);
}

// Слушаем изменение валюты
window.addEventListener('currencyChanged', (event) => {
    const savedCurrency = getCookie('currency', 'RUB');
    if (savedCurrency) formCurrency.value = savedCurrency;
    fetchExchangeRate();
});


// Слушаем изменение языка
window.addEventListener('languageChanged', (event) => {
    const savedCurrency = getCookie('currency', 'RUB');
    fetchExchangeRate(true);
});

// Функция загрузки курса валют
async function fetchExchangeRate(dontRefresh = false) {
    try {

        if (!dontRefresh) {
            var response = await fetch('/api/getexchangerate.php?currency=' + getCookie('currency', 'RUB') + '&' + 'service_id=' + document.getElementById('serviceId').value);
            var data = await response.json();
            
            if (data.success) {
                exchangeRate = data.rate;
            } else {
                alert('Ошибка при получении курса');    
            }
        }
    
        //console.log('Курс TMT к RUB:', exchangeRate);
        // Обновляем кнопку после получения курса
        updateSubmitButton();
        calculateCurrency();

    } catch (error) {
        console.error('Ошибка при получении курса:', error);
        alert('Ошибка при получении курса');
        // Используем курс по умолчанию, если API не доступен
        exchangeRate = 100;
    }
}

function calculateCurrency() {
    const amount = parseFloat(document.getElementById('amount').value);

    if (amount < 10) {
        document.getElementById("warning_minimum").removeAttribute('hidden');
    } else {
        document.getElementById("warning_minimum").setAttribute('hidden', '');
    }
}

// Функция обновления текста кнопки
function updateSubmitButton() {
    const amount = parseFloat(document.getElementById('amount').value);
    const submitBtnText = document.getElementById('submitBtnText');
    const balancePayBtnText = document.getElementById('bonusBtnText');
    const percentBtnText = document.getElementById('percentText');
    const balance = parseFloat(document.getElementById('user_balance').value);
    
    if (amount && !isNaN(amount) && exchangeRate) {
        calculateCurrency();
        var currencyAmount = amount * exchangeRate;
        currencyAmount = parseFloat(currencyAmount.toFixed(2));

        //bonus btn
        var currencyAmountBonus = currencyAmount - (balance * exchangeRate);
        if (currencyAmountBonus < 0) {
            //dollar bolsa birzat etmeli
            currencyAmountBonus = 10;
        }
        currencyAmountBonus = parseFloat(currencyAmountBonus.toFixed(2));
        
        // Получаем текущий перевод для кнопки
        const lang = document.documentElement.lang || 'tk';
        const btnText = translations[lang]?.replenish_btn;
        const fromBalanceText = translations[lang]?.pay_from_balance_btn;
        submitBtnText.textContent = `${btnText} ${currencyAmount} ${getCurrencySymbol(getCookie('currency', 'RUB'))}`;
        balancePayBtnText.textContent = `${fromBalanceText} ${currencyAmountBonus} ${getCurrencySymbol(getCookie('currency', 'RUB'))}`;

        var percent = 100;
        if (currencyAmountBonus != 10) {
            percent = ((currencyAmount - currencyAmountBonus) / currencyAmount) * 100;
            percent = parseFloat(percent.toFixed(0));
        }

        percentBtnText.textContent = `-${percent}%`;

    } else {
        const lang = document.documentElement.lang || 'tk';
        submitBtnText.textContent = translations[lang]?.replenish_btn;
        balancePayBtnText.textContent = translations[lang]?.pay_from_balance_btn;
    }
}

// Функция для проверки номера TMCELL
function isValidTmcellNumber(phone) {
    return /^\+9936[1-5]\d{6}$|^\+99371\d{5}$/.test(phone);
}

// Инициализация при загрузке
document.addEventListener('DOMContentLoaded', function() {
    isTmcell = /TMCELL/i.test(document.getElementById('operatorName')?.textContent || '');
    loadFromCookies();
    fetchExchangeRate();

    document.getElementById('phone').addEventListener('paste', function(e) {
        e.preventDefault();
        const pastedText = (e.clipboardData || window.clipboardData).getData('text');
        let cleaned = pastedText.replace(/[^\d+]/g, ''); // Удаляем ВСЁ, кроме цифр и +

        // 2. Удаляем российскую 8 в начале (если есть)
        if (cleaned.startsWith('8') && cleaned.length === 9) {
            cleaned = cleaned.substring(1); // Удаляем первую 8
        }

        // Автодобавление + если вставлен номер без +
        if (cleaned.startsWith('993') && cleaned.length === 11) {
            cleaned = '+' + cleaned;
        }

        // Автодобавление +993 если вставлен номер без кода страны
        if (/^(6[1-5]|71)/.test(cleaned)) {
            cleaned = '+993' + cleaned;
        }

        // Проверка длины и формата
        if (/^\+993(6[1-5]|71)\d{6}$/.test(cleaned)) {
            this.value = cleaned; // Записываем очищенное значение
        } else {
            this.setCustomValidity('Nädogry telefon belgisi!');
            this.reportValidity();
        }
    });

    document.getElementById('phone').addEventListener('keydown', function(e) {
        const value = this.value.replace(/\D/g, '');
        const cursorPos = this.selectionStart;
        
        // Разрешаем служебные клавиши
        if ([8, 9, 13, 16, 17, 18, 20, 27, 37, 38, 39, 40, 46].includes(e.keyCode)) {
            return true;
        }
        
        // Автоматически добавляем + в начале для TMCELL
        if (cursorPos === 0 && isTmcell) {
            var buff = '';

            if (isTmcell) {
                if (e.key === '7' || e.key === '6')
                    buff = e.key;
            } else {
                buff = e.key;
            }

            this.value = '+993' + buff;
            this.setSelectionRange(5, 5);
            e.preventDefault();
            return false;
        }
        
        // Для TMCELL - жесткий контроль ввода
        if (isTmcell) {
            const digit = String.fromCharCode(e.keyCode);
            const position = cursorPos - 1; // Позиция в цифрах (исключая +)
            
            // Правила для каждой позиции
            const positionRules = [
                (d) => d === '9',    // 1-я цифра после + (позиция 1)
                (d) => d === '9',    // 2-я цифра (позиция 2)
                (d) => d === '3',    // 3-я цифра (позиция 3)
                (d) => ['6','7'].includes(d), // 4-я цифра
                (d) => {             // 5-я цифра
                    const fourthDigit = this.value[4]; // 4-я цифра (индекс 4)
                    if (fourthDigit === '6') return ['1','2','3','4','5'].includes(d);
                    if (fourthDigit === '7') return d === '1';
                    return false;
                },
                (d) => /\d/.test(d), // Остальные цифры (6-12)
                (d) => /\d/.test(d),
                (d) => /\d/.test(d),
                (d) => /\d/.test(d),
                (d) => /\d/.test(d),
                (d) => /\d/.test(d),
                (d) => /\d/.test(d)
            ];
            
            // Проверяем можно ли ввести цифру на текущей позиции
            if (position >= 0 && position < positionRules.length) {
                if (!positionRules[position](digit)) {
                    e.preventDefault();
                    return false;
                }
            } else if (position >= positionRules.length) {
                e.preventDefault();
                return false;
            }
        } 
    });

    //send clicked button information
    let lastClickedButton = null;
    document.querySelectorAll('#paymentForm button[type="submit"]').forEach(btn => {
      btn.addEventListener('click', () => {
        lastClickedButton = btn.value;
      });
    });

    // Валидация при отправке формы
    document.getElementById('paymentForm').addEventListener('submit', function(e) {
        e.preventDefault();
        var phone = document.getElementById('phone').value;
        const phoneOwn = document.getElementById('phone_own').value;
        const agreementCheckbox = document.querySelector('input[name="agreement"]');

         if(lastClickedButton) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'use_balance';
            input.value = lastClickedButton;
            this.appendChild(input);
          }

        // Проверка для TMCELL
        if (isTmcell) {
            const tmcellRegex = /^\+993(6[1-5]|71)\d{6}$/;
            if (!tmcellRegex.test(phone)) {
                alert(translations[document.documentElement.lang]?.phone_error || 'Nädogry telefon belgisi!');
                return;
            }
      
            if (!phone || phone.length != 12) {
                alert(translations[document.documentElement.lang]?.phone_error || 'Nädogry telefon belgisi!');
                return;
            }
        } 

        if (!isTmcell) {
            var regionSelect = document.getElementById('region-select');

            // Проверяем, выбрано ли что-то кроме пустого значения
            if (!regionSelect.value) {
                alert(translations[document.documentElement.lang]?.please_select_region || 'Ýaşaýan sebitinizi saýlaň');
                regionSelect.focus();
                return;
            }

            var homeNumber = '+993' + regionSelect.value + phone;

            const homePhoneRegex = /^\+993([1-5][1-6])\d{6}$/;
            if (!homePhoneRegex.test(homeNumber)) {
                alert(translations[document.documentElement.lang]?.phone_error || 'Nädogry telefon belgisi!');
                return;
            }

            phone = homeNumber;
        }
        
        if (!phone || phone.length < 5) {
            alert(translations[document.documentElement.lang]?.phone_error || 'Nädogry telefon belgisi!');
            return;
        }
        
        if (!phoneOwn || phoneOwn.length < 7) {
            alert(translations[document.documentElement.lang]?.phone_error || 'Nädogry telefon belgisi!');
            return;
        }

        if (amountInput.value < 10) {
            alert(translations[document.documentElement.lang]?.minimum_pay || 'Nädogry mukdar!');
            return;
        }

          
        if (!agreementCheckbox.checked) {
            const agreementContainer = document.querySelector('.agreement-container');
            agreementContainer.style.backgroundColor = 'rgba(255, 59, 48, 0.1)';
            
            setTimeout(() => {
              agreementContainer.style.backgroundColor = 'rgba(0, 102, 204, 0.05)';
            }, 2000);

            // Плавная прокрутка к чекбоксу
            agreementContainer.scrollIntoView({ 
              behavior: 'smooth', 
              block: 'center'
            });

            return;
        }

        if (getCookie('user_email'))
            document.getElementById('emailInput').value = getCookie('user_email');

        document.getElementById('paymentMethodModal').classList.remove('modal-hidden');
        saveToCookies();
        //this.submit();
    });


    // Обработчик выбора метода оплаты
    document.querySelectorAll('.method-btn').forEach(methodBtn => {
        methodBtn.addEventListener('click', function() {
            const selectedMethod = this.dataset.method;
            const emailValue = document.getElementById('emailInput').value.trim();

            // Проверка валидности email
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(emailValue)) {
                alert(translations[document.documentElement.lang]?.email_error || "Dogry e-poçta adresini giriziň.");
                document.getElementById('emailInput').focus();
                return;
            }

            // Добавляем скрытое поле email
            document.getElementById('userEmail').value = emailValue;

            // Добавляем способ оплаты
            document.getElementById('paymentMethod').value = selectedMethod;

            // Закрываем окно
            document.getElementById('paymentMethodModal').classList.add('modal-hidden');

            // Отправляем форму через функцию
            setCookie('user_email', emailValue, 30);
            document.getElementById('paymentForm').submit();
        });
    });


    const modal = document.getElementById('paymentMethodModal');
    const modalContent = document.querySelector('.modal-content');

    // Закрытие при клике вне модального окна
    modal.addEventListener('click', function(e) {
      if (!modalContent.contains(e.target)) {
        modal.classList.add('modal-hidden');
      }
    });

    // Маска для телефона
    document.getElementById('phone_own').addEventListener('input', function(e) {
        let value = this.value.replace(/\D/g, '');
        value = '+' + value;
        this.value = value;
    });

    // Выбор суммы
    document.querySelectorAll('.amount-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('amount').value = this.textContent;
            updateSubmitButton();
        });
    });

    // Изменение суммы вручную
    document.getElementById('amount').addEventListener('input', updateSubmitButton);
});