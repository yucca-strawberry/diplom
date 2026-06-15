<?php
    require_once __DIR__ . '/../database/config.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="../iconsall/icon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Infant:ital,wght@0,300..700;1,300..700&display=swap" rel="stylesheet">
</head>
<body>
    <nav>
        <a href="../главная/index.html"><img src="../iconsall/logo.png" alt="" class="logot"></a>

        <div class="all">
            <div class="div-hr-v"></div>
            <a href="../ассортимент/indexNOTE.php" class="a1">АССОРТИМЕНТ</a>
            <div class="div-hr-v"></div>
            <a href="../заказ/indexZak.php" class="a1">КОНСТРУКТОР ЗАКАЗА </a>
            <div class="div-hr-v"></div>
            <a href="../авторизация/register-html.php" class="a1">РЕГИСТРАЦИЯ</a>
            <div class="div-hr-v"></div>
            <a href="../личный кабинет/index.php" class="a1">ЛИЧНЫЙ КАБИНЕТ</a>
            <div class="div-hr-v"></div>
        </div>
        
        <div class="div-tele">
            <img src="../iconsall/tele.png" alt="" class="tel">
            <div class="a1">
                <a href="tel:" class="a-nomer-nav">+7 (918) 519-08-66</a>
            </div>
        </div>
    </nav>

    <div class="burger" id="burger">
        <div class="linee"></div>
        <div class="linee"></div>
        <div class="linee"></div>
    </div>

    <div id="menu">
        <a href="../ассортимент/indexNOTE.php" class="a1">АССОРТИМЕНТ</a>
        <a href="../заказ/indexZak.php" class="a1">КОНСТРУКТОР ЗАКАЗА </a>
        <a href="../авторизация/register-html.php" class="a1">РЕГИСТРАЦИЯ</a>
        <a href="../личный кабинет/index.php" class="a1">ЛИЧНЫЙ КАБИНЕТ</a>
        <a href="../главная/index.html" class="a1">ГЛАВНАЯ</a>
        <br>
        <div class="a1">
            <a href="tel:" class="a-nomer-nav">+7 (918) 519-08-66</a>
        </div>
    </div>

    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="error-display">
            <?php echo htmlspecialchars($_SESSION['error_message']); ?>
            <?php unset($_SESSION['error_message']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="success-display">
            <?php echo htmlspecialchars($_SESSION['success_message']); ?>
            <?php unset($_SESSION['success_message']);  ?>
        </div>
    <?php endif; ?>

    <div class="form-container">
        <div class="all-for-register">
            <div class="registr">Регистрация</div>
            <div class="vhod">Вход</div>
        </div>
    
        <form id="register-form" method="post" action="register-vhod.php">
            <input type="hidden" name="action" value="register"> <!-- Скрытое поле действия -->
        <div class="form-group">
            <label for="name">Ваше имя</label>
            <input type="text" id="name" name="name" required pattern="[А-Яа-яЁё\s]+" title="Только кириллические символы и пробелы">
            <div class="form-hint">Только кириллические символы и пробелы</div>
        </div>
        <div class="form-group">
            <label for="lastname">Ваша фамилия</label>
            <input type="text" id="lastname" name="lastname" required pattern="[А-Яа-яЁё\s]+" title="Только кириллические символы и пробелы">
            <div class="form-hint">Только кириллические символы и пробелы</div>
        </div>
        <div class="form-group">
            <label for="phone">Телефон</label>
            <input type="tel" id="phone" name="phone" required pattern="\+7\(\d{3}\)-\d{3}-\d{2}-\d{2}" placeholder="+7(XXX)-XXX-XX-XX">
            <div class="form-hint">Формат: +7(XXX)-XXX-XX-XX</div>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="login">Логин</label>
            <input type="text" id="login" name="login" required>
        </div>
        <div class="form-group">
            <label for="password">Пароль</label>
            <input type="password" id="password" name="password" required minlength="6">
        </div>
        <button type="submit" class="btn-primary">Зарегистрироваться</button>
        </form>
    
    <!-- Форма входа -->
    <form id="login-form" style="display: none;" method="post" action="register-vhod.php">
        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="error-display">
                <?php echo htmlspecialchars($_SESSION['error_message']); unset($_SESSION['error_message']); ?>
            </div>
        <?php endif; ?>
        <input type="hidden" name="action" value="login">
      <div class="form-group">
        <label for="login-v">Логин</label>
        <input type="text" id="login-v" name="login" required>
      </div>
      <div class="form-group">
        <label for="password-v">Пароль</label>
        <input type="password" id="password-v" name="password" required>
      </div>
      <button type="submit" class="btn-primary">Войти</button>
    </form>
    </div>

    <footer>
        <div class="all-fot">
            <div class="div-tele">
                <img src="../iconsall/telee.png" alt="" class="tel2">
                <div class="nomer">
                    <a href="tel:" class="a-nomer">+7 (918) 519-08-66</a>
                </div>
            </div>

            <div class="all-soc">
                <a href="https://ok.ru/profile/563712978797"><img src="../iconsall/ok.png" alt="" class="social"></a>
                <a href="https://vk.com/polutova_sasha?from=search"><img src="../iconsall/vk.png" alt="" class="social"></a>
            </div>
        </div>

        <div class="div-hr-2"></div>
        <div class="text-fot">©2025 All rights reserved</div>
    </footer>

</body>
<script src="main.js"></script>
</html>