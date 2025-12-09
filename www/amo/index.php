<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Форма заявки</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="/style.css" rel="stylesheet" />
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-file-contract"></i> Форма заявки</h1>
            <p>Заполните все поля для отправки заявки</p>
        </div>
        
        <div class="form-container">
            <div class="timer-display">
                <i class="fas fa-clock"></i> Время на странице: <span id="timer">0</span> секунд
            </div>
            
            <form id="leadForm" action="submit.php" method="POST">
                <div class="form-group">
                    <label for="name">
                        <i class="fas fa-user"></i> Имя:
                    </label>
                    <input type="text" name="name" id="name" required placeholder="Введите ваше имя">
                    <div class="input-icon">
                        <i class="fas fa-check-circle success-icon"></i>
                        <i class="fas fa-exclamation-circle error-icon"></i>
                    </div>
                    <div class="error-message">Поле "Имя" обязательно для заполнения</div>
                </div>
                
                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope"></i> Email:
                    </label>
                    <input type="email" name="email" id="email" required placeholder="example@domain.com">
                    <div class="input-icon">
                        <i class="fas fa-check-circle success-icon"></i>
                        <i class="fas fa-exclamation-circle error-icon"></i>
                    </div>
                    <div class="error-message" id="email-error">Введите корректный email адрес</div>
                </div>
                
                <div class="form-group">
                    <label for="phone">
                        <i class="fas fa-phone"></i> Телефон:
                    </label>
                    <input type="tel" name="phone" id="phone" required placeholder="+7 (999) 999-99-99">
                    <div class="input-icon">
                        <i class="fas fa-check-circle success-icon"></i>
                        <i class="fas fa-exclamation-circle error-icon"></i>
                    </div>
                    <div class="error-message" id="phone-error">Введите телефон в формате +7 (XXX) XXX-XX-XX</div>
                </div>
                
                <div class="form-group">
                    <label for="price">
                        <i class="fas fa-tag"></i> Цена:
                    </label>
                    <input type="number" name="price" id="price" min="0" step="1" required placeholder="0">
                    <div class="input-icon">
                        <i class="fas fa-check-circle success-icon"></i>
                        <i class="fas fa-exclamation-circle error-icon"></i>
                    </div>
                    <div class="error-message">Введите корректную цену (не менее 0)</div>
                </div>
                
                <input type="hidden" name="time_on_page" id="timeOnPage" value="0">
                
                <button type="submit" class="submit-btn" id="submitBtn">
                    <i class="fas fa-paper-plane"></i> Отправить заявку
                </button>
            </form>
        </div>
     </div>

    <script>
        // Таймер времени на странице
        let timeOnPage = 0;
        const timeOnPageField = document.getElementById('timeOnPage');
        const timerDisplay = document.getElementById('timer');
        
        // Обновление таймера каждую секунду
        setInterval(() => {
            timeOnPage++;
            timeOnPageField.value = timeOnPage;
            timerDisplay.textContent = timeOnPage;
        }, 1000);
        
        const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        const phonePattern = /^\+7\s?\(\d{3}\)\s?\d{3}-\d{2}-\d{2}$/;
        
        const form = document.getElementById('leadForm');
        const nameInput = document.getElementById('name');
        const emailInput = document.getElementById('email');
        const phoneInput = document.getElementById('phone');
        const priceInput = document.getElementById('price');
        const submitBtn = document.getElementById('submitBtn');
        
        // Функция для форматирования телефона
        function formatPhoneInput(input) {
            // Удаляем все нецифровые символы
            let value = input.value.replace(/\D/g, '');
            
            if (value.startsWith('7') || value.startsWith('8')) {
                value = '7' + value.substring(1);
            }
            
            if (value.length > 11) {
                value = value.substring(0, 11);
            }
            
            if (value.length > 0) {
                let formattedValue = '+7';
                
                if (value.length > 1) {
                    formattedValue += ' (' + value.substring(1, 4);
                }
                
                if (value.length >= 5) {
                    formattedValue += ') ' + value.substring(4, 7);
                }
                
                if (value.length >= 8) {
                    formattedValue += '-' + value.substring(7, 9);
                }
                
                if (value.length >= 10) {
                    formattedValue += '-' + value.substring(9, 11);
                }
                
                input.value = formattedValue;
            } else {
                input.value = '';
            }
        }
        
        // Функция для валидации поля
        function validateField(input, pattern = null) {
            const formGroup = input.closest('.form-group');
            const errorMessage = formGroup.querySelector('.error-message');
            const successIcon = formGroup.querySelector('.success-icon');
            const errorIcon = formGroup.querySelector('.error-icon');
            
            if (input.value.trim() === '') {
                formGroup.classList.remove('valid', 'invalid');
                successIcon.style.display = 'none';
                errorIcon.style.display = 'none';
                errorMessage.style.display = 'none';
                return false;
            }
            
            let isValid = true;
            
            if (pattern) {
                isValid = pattern.test(input.value.trim());
            }
            if (input.type === 'email') {
                isValid = emailPattern.test(input.value.trim());
            } else if (input.type === 'tel') {
                isValid = phonePattern.test(input.value.trim());
            } else if (input.type === 'number') {
                isValid = parseFloat(input.value) >= 0;
            }
            
            if (isValid) {
                formGroup.classList.add('valid');
                formGroup.classList.remove('invalid');
                successIcon.style.display = 'inline-block';
                errorIcon.style.display = 'none';
                errorMessage.style.display = 'none';
            } else {
                formGroup.classList.add('invalid');
                formGroup.classList.remove('valid');
                successIcon.style.display = 'none';
                errorIcon.style.display = 'inline-block';
                errorMessage.style.display = 'block';
            }
            
            return isValid;
        }
        
        // Функция для проверки всей формы
        function validateForm() {
            const isNameValid = validateField(nameInput);
            const isEmailValid = validateField(emailInput, emailPattern);
            const isPhoneValid = validateField(phoneInput, phonePattern);
            const isPriceValid = validateField(priceInput);
            
            const isFormValid = isNameValid && isEmailValid && isPhoneValid && isPriceValid;
            
            
            return isFormValid;
        }
        
        // Обработчики событий для полей ввода
        nameInput.addEventListener('input', () => validateField(nameInput));
        nameInput.addEventListener('blur', () => validateField(nameInput));
        
        emailInput.addEventListener('input', () => validateField(emailInput, emailPattern));
        emailInput.addEventListener('blur', () => validateField(emailInput, emailPattern));
        
        phoneInput.addEventListener('input', () => {
            formatPhoneInput(phoneInput);
            validateField(phoneInput, phonePattern);
        });
        phoneInput.addEventListener('blur', () => validateField(phoneInput, phonePattern));
        
        priceInput.addEventListener('input', () => validateField(priceInput));
        priceInput.addEventListener('blur', () => validateField(priceInput));
        
        form.addEventListener('submit', function(event) {
            if (!validateForm()) {
                event.preventDefault();
                alert('Пожалуйста, исправьте ошибки в форме перед отправкой.');
            }         });
        
        validateForm();
    </script>
</body>
</html>