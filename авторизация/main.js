document.addEventListener('DOMContentLoaded', function() {

    // --- Логика для переключения форм ---
    const registrTab = document.querySelector('.registr');
    const vhodTab = document.querySelector('.vhod');
    const registerForm = document.getElementById('register-form');
    const loginForm = document.getElementById('login-form');

    function showRegister() {
        registerForm.style.display = 'flex';
        loginForm.style.display = 'none';
        registrTab.classList.add('active');
        vhodTab.classList.remove('active');
    }

    function showLogin() {
        registerForm.style.display = 'none';
        loginForm.style.display = 'flex';
        registrTab.classList.remove('active');
        vhodTab.classList.add('active');
    }

    if (registrTab && vhodTab && registerForm && loginForm) { // Проверяем, существуют ли элементы
        registrTab.addEventListener('click', showRegister);
        vhodTab.addEventListener('click', showLogin);
        showRegister(); // Показываем форму регистрации по умолчанию
    } else {
        console.error("Элементы для переключения форм не найдены.");
    }

    // --- Логика для бургера ---
    const burger = document.getElementById('burger');
    const menu = document.getElementById('menu');

    if (burger && menu) { // Проверяем, существуют ли элементы бургера
        burger.addEventListener('click', function() {
            menu.classList.toggle('active');
        });
    } else {
        console.warn("Элементы бургер-меню не найдены. Бургер не будет работать на этой странице.");
        // Если элементов нет, просто не добавляем обработчик - бургер не нужен на этой странице
    }

});


// document.getElementById('burger').addEventListener('click', function() {
//         const menu = document.getElementById('menu');
//         menu.classList.toggle('active'); 
//     });

// document.addEventListener('DOMContentLoaded', function() {
//     const registrTab = document.querySelector('.registr');
//     const vhodTab = document.querySelector('.vhod');
//     const registerForm = document.getElementById('register-form');
//     const loginForm = document.getElementById('login-form');

//     // Функция показать форму регистрации
//     function showRegister() {
//         registerForm.style.display = 'flex';
//         loginForm.style.display = 'none';
//         registrTab.classList.add('active');
//         vhodTab.classList.remove('active');
//     }

//     // Функция показать форму входа
//     function showLogin() {
//         registerForm.style.display = 'none';
//         loginForm.style.display = 'flex';
//         registrTab.classList.remove('active');
//         vhodTab.classList.add('active');
//     }

//     // Назначаем обработчики
//     registrTab.addEventListener('click', showRegister);
//     vhodTab.addEventListener('click', showLogin);

//     // По умолчанию показываем форму регистрации
//     showRegister();
// });

