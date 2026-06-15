<?php
    require_once __DIR__ . '/../database/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Индивидуальный заказ - POLUTOVA SASHA</title>
    <link rel="stylesheet" href="styleZak.css">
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

    <h1>Конструктор заказа</h1>

    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="error-display">
            <?php echo htmlspecialchars($_SESSION['error_message']); ?>
            <?php unset($_SESSION['error_message']); ?>
        </div>
    <?php endif; ?>

    <?php if (!isset($_SESSION['user_id'])): ?>
        <div class="error-display-2">
            Для оформления индивидуального заказа необходимо <a href="../авторизация/register-html.php" style="text-decoration: underline; color: #FF9F1C; ">войти в аккаунт</a>.
        </div>
    <?php endif; ?>

    <div class="all-div">
        <form action="zakaz.php" method="post" enctype="multipart/form-data" class="all-all"> 
            
        <div class="form-columns">
            <div class="form-main">
                <select class="dropdown" id="construction" name="construction">
                    <option value="" class="option-c">Конструкция</option>
                    <option value="book" class="option-c">Книжный переплет</option>
                    <option value="ring" class="option-c">Кольцевой механизм</option>
                    <option value="mid" class="option-c">Мидори</option>
                </select>
                <!-- <img src="./str.png" alt="" class="option-strelka1"> -->

                <select class="dropdown" id="format" name="format">
                    <option value="" class="option-c">Формат</option>
                    <option value="a5" class="option-c">А5</option>
                    <option value="a6" class="option-c">А6</option>
                    <option value="qq" class="option-c">Квадратный</option>
                    <option value="midor" class="option-c">Мидори</option>
                </select>
                <!-- <img src="./str.png" alt="" class="option-strelka2"> -->

                <select class="dropdown" id="page" name="page">
                    <option value="" class="option-c">Вид странцц</option>
                    <option value="potter" class="option-c">Гарри Поттер</option>
                    <option value="note" class="option-c">Ежедневник</option>
                    <option value="trevel" class="option-c">Тревел</option>
                    <option value="zap" class="option-c">Для записей (другое)</option>
                </select>

                <label for="photo" class="label-text">Лого на обложке</label>
                <input type="file" id="photoInput" accept="image/*" name="photo" class="inp-photo"> 

                <label for="photoref" class="label-text">Референсы</label>
                <input type="file" id="photoref" accept="image/*" name="photoref" class="inp-photo"> 

                <label for="color" class="label-text">Цвет</label>
                <input type="color" id="color" name="color" class="all-input"> 

                <textarea class="inp" placeholder="Комментарий...(пожелания, способ доставки)" name="comment"></textarea>

                <!-- Блок отображения цены -->
                <div class="price-preview">
                    <div class="label-text">Примерная цена:</div>
                    <div class="label-text" id="calculated-price">— ₽</div> <br><br>
                    <input type="hidden" id="final-price" name="price" value="">
                    <div class="label-text-mini-price">* окончательная стоимость будет уточнена после обсуждения деталей</div>
                </div>

                <input type="hidden" name="action" value="order_individual">
            </div>

            <!-- ЧЕКБОКСЫ -->
            <div class="all-div2">
                <div class="div-for-checkbox">
                    <label for="clasp" class="label-text">Застёжка</label>
                    <input type="checkbox" id="clasp" name="clasp" class="input-checkbox"> 
                </div>
                <div class="div-for-checkbox">
                    <label for="bookmark" class="label-text">Закладка</label>
                    <input type="checkbox" id="bookmark" name="bookmark" class="input-checkbox"> 
                </div>
                <div class="div-for-checkbox">
                    <label for="keychain" class="label-text">Брелок</label>
                    <input type="checkbox" id="keychain" name="keychain" class="input-checkbox"> 
                </div>
                <div class="div-for-checkbox">
                    <label for="pencilCase" class="label-text">Пенал</label>
                    <input type="checkbox" id="pencilCase" name="pencilCase" class="input-checkbox"> 
                </div>   
            </div>
        </div>

            <button type="submit" class="but">ОТПРАВИТЬ ЗАКАЗ</button>       
        </form>

        <!-- КАРТИНКИ -->
        <div class="all-div3">
            <a href="../ассортимент/indexNOTE.php" class="a-alldiv3">
            Или закажите блокнот из ассортимента:
            <div class="div-for-noteassor">
                <img src="../notes/11.png" alt="" class="photo-assor">
                <img src="../notes/22.png" alt="" class="photo-assor">
                <img src="../notes/33.png" alt="" class="photo-assor">
                <img src="../notes/44.png" alt="" class="photo-assor">
                <img src="../notes/55.png" alt="" class="photo-assor">
                <img src="../notes/66.png" alt="" class="photo-assor">
            </div>
            </a>
        </div>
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
<script src="scriptZak.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    <?php if (!empty($_SESSION['success_message'])): ?>
        // Показываем красивое уведомление
        const successToast = document.createElement('div');
        successToast.innerHTML = '<?= addslashes($_SESSION['success_message']) ?>';
        successToast.style.cssText = `
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: #4caf50;
            color: white;
            padding: 14px 28px;
            border-radius: 8px;
            font-family: 'Cormorant Infant', serif;
            font-size: 18px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.25);
            z-index: 10000;
            opacity: 0;
            animation: fadeInOut 4s forwards;
            text-align: center;
        `;

        // Добавляем анимацию
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeInOut {
                0% { opacity: 0; }
                10% { opacity: 1; }
                90% { opacity: 1; }
                100% { opacity: 0; }
            }
        `;
        document.head.appendChild(style);

        document.body.appendChild(successToast);

        // Очищаем сессию через JS (опционально, но лучше — через PHP)
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>
});
</script>
</html>