document.getElementById('burger').addEventListener('click', function() {
    const menu = document.getElementById('menu');
    menu.classList.toggle('active'); 
});

document.addEventListener('DOMContentLoaded', function() {
    // Базовые цены (₽)
    const PRICES = {
        base: 1200, // базовая стоимость изготовления
        construction: {
            book: 1000,   // Книжный переплёт
            ring: 3000,   // Кольцевой механизм
            mid: 2000     // Мидори
        },
        format: {
            a5: 300,
            a6: 250,
            qq: 350,     // Квадратный
            midor: 400   // Мидори
        },
        page: {
            potter: 250, // Гарри Поттер
            note: 200,   // Ежедневник
            trevel: 220, // Тревел
            zap: 180     // Для записей
        },
        extras: {
            clasp: 100,      // Застёжка
            bookmark: 50,    // Закладка
            keychain: 150,   // Брелок
            pencilCase: 200  // Пенал
        }
    };

    // Элементы
    const construction = document.getElementById('construction');
    const format = document.getElementById('format');
    const page = document.getElementById('page');
    const clasp = document.getElementById('clasp');
    const bookmark = document.getElementById('bookmark');
    const keychain = document.getElementById('keychain');
    const pencilCase = document.getElementById('pencilCase');
    const priceDisplay = document.getElementById('calculated-price');
    const priceInput = document.getElementById('final-price');

    // Функция расчёта
    function calculatePrice() {
        let total = PRICES.base;
        let hasSelection = false;

        // Конструкция
        if (construction.value && PRICES.construction[construction.value]) {
            total += PRICES.construction[construction.value];
            hasSelection = true;
        }

        // Формат
        if (format.value && PRICES.format[format.value]) {
            total += PRICES.format[format.value];
            hasSelection = true;
        }

        // Страницы
        if (page.value && PRICES.page[page.value]) {
            total += PRICES.page[page.value];
            hasSelection = true;
        }

        // Дополнения
        if (clasp?.checked) { total += PRICES.extras.clasp; hasSelection = true; }
        if (bookmark?.checked) { total += PRICES.extras.bookmark; hasSelection = true; }
        if (keychain?.checked) { total += PRICES.extras.keychain; hasSelection = true; }
        if (pencilCase?.checked) { total += PRICES.extras.pencilCase; hasSelection = true; }

        // Отображение
        if (hasSelection) {
            priceDisplay.textContent = total.toLocaleString('ru-RU') + ' ₽';
            priceDisplay.style.color = '#E0C58E';
            priceInput.value = total;
        } else {
            priceDisplay.textContent = '— ₽';
            priceDisplay.style.color = '#ffffff';
            priceInput.value = '';
        }
    }

    // События
    [construction, format, page].forEach(el => 
        el?.addEventListener('change', calculatePrice)
    );
    
    [clasp, bookmark, keychain, pencilCase].forEach(el => 
        el?.addEventListener('change', calculatePrice)
    );

    // Инициализация
    calculatePrice();
});