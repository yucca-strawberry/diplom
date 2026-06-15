document.getElementById('burger').addEventListener('click', function() {
    const menu = document.getElementById('menu');
    menu.classList.toggle('active'); 
});

// фильтр
document.addEventListener('DOMContentLoaded', function () {
    const dropdown = document.getElementById('filterDropdown');
    const allGrid = document.querySelector('.all-grid');
    const items = Array.from(allGrid.children);

    dropdown.addEventListener('change', function () {
        const selectedValue = dropdown.value;

        // Удаляем класс .transparent у всех элементов
        items.forEach(item => item.classList.remove('filter'));

        if (selectedValue !== 'const') {
            // Добавляем класс .transparent к элементам, которые не соответствуют выбранному типу
            items.forEach(item => {
                if (!item.classList.contains(selectedValue)) {
                    item.classList.add('filter');
                }
            });
        }
    });
});

document.addEventListener('DOMContentLoaded', function () {
    let currentForm = null;

    // Перехватываем клик по кнопке "Заказать"
    document.querySelectorAll('.order-form .v-korziny').forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault(); // Останавливаем отправку

            // Находим родительскую форму
            currentForm = this.closest('.order-form');

            // Показываем модальное окно
            document.getElementById('confirmModal').style.display = 'flex';
        });
    });

    // Обработка "Да"
    document.getElementById('confirmYes').addEventListener('click', function () {
        if (currentForm) {
            currentForm.submit(); // Отправляем форму
        }
        document.getElementById('confirmModal').style.display = 'none';
    });

    // Обработка "Нет"
    document.getElementById('confirmNo').addEventListener('click', function () {
        document.getElementById('confirmModal').style.display = 'none';
    });
});