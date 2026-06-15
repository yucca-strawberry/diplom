<?php
    require_once __DIR__ . '/../database/config.php';

    // Обработка заказа, если пришёл POST-запрос
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['notesAssortment_id'])) {
    $note_id = (int)$_POST['notesAssortment_id'];

    if (!isset($_SESSION['user_id'])) {
        $_SESSION['error_message'] = 'Войдите в аккаунт, чтобы заказать.';
        header("Location: ../авторизация/register-html.php");
        exit;
    }

    $user_id = $_SESSION['user_id'];

    // Проверка: существует ли блокнот
    $stmt = $conn->prepare("SELECT notesAssortment_id FROM notesAssortment WHERE notesAssortment_id = ?");
    $stmt->bind_param("i", $note_id);
    $stmt->execute();
    if (!$stmt->get_result()->fetch_assoc()) {
        $_SESSION['error_message'] = 'Блокнот не найден.';
        // Останемся на той же странице
    } else {
            // Добавляем заказ
            $stmt3 = $conn->prepare("INSERT INTO readyNoteOrders (user_id, notesAssortment_id) VALUES (?, ?)");
        $stmt3->bind_param("ii", $user_id, $note_id);
        if ($stmt3->execute()) {
            $_SESSION['success_message'] = 'Ваш заказ оформлен!';
        } else {
            $_SESSION['error_message'] = 'Ошибка при оформлении заказа.';
        }
        $stmt3->close();
    }
    $stmt->close();
    header("Location: " . $_SERVER['REQUEST_URI']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ассортимент блокнотов - POLUTOVA SASHA</title>
    <link rel="stylesheet" href="styleNOTE.css">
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
    <!-- <a href="../главная/index.html"><img src="../iconsall/logo-dark.png" alt="" class="logot2"></a> -->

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

    <section class="glavnaya">
        <div class="text-gl">Ассортимент блокнотов <br>
            <span class="text-gl2">наличие</span>
        </div>
        <img src="./glav.png" alt="" class="glav-photo">

        <a href="#str"><img src="strelka.png" alt="" class="str-gl"></a>
        
        <img src="qwerty.png" alt="" class="qw">
    </section>

    <select class="dropdown" id="filterDropdown">
        <option value="const" class="option-c">Конструкция</option>
        <option value="book" class="option-c">Книжный переплет</option>
        <option value="ring" class="option-c">Кольцевой механизм</option>
        <option value="mid" class="option-c">Мидори</option>
    </select>
    
    <img src="./str2.png" alt="" class="option-strelka" id="str">

    <div class="all-grid">
        <div class="c1 ring">
            <img src="../notes/11.png" alt="" class="photo">
            <div class="text">
                “Анна” <br><br>
                страницы Гарри Поттера; на кольцевом механизме; хлястик; А6
            </div>

            <form method="POST" class="all-korzina order-form">
                <input type="hidden" name="notesAssortment_id" value="1">
                <button type="button" class="v-korziny">
                    Заказать
                </button>
                <div class="price2">3 900р.</div>
            </form>
        </div>
        <div class="c2 mid">
            <img src="../notes/22.png" alt="" class="photo hover2">
            <div class="text">
                “Записки странствий” <br><br>
                тревел; мидори; с брелком
            </div>
            
            <form method="POST" class="all-korzina2 order-form">
                <input type="hidden" name="notesAssortment_id" value="2">
                <button type="button" class="v-korziny">
                    Заказать
                </button>
                <div class="price2">3 800р.</div>
            </form>
        </div>
        <div class="c3 book">
            <img src="../notes/33.png" alt="" class="photo hover3">
            <div class="text">
                “Записки мастерицы” <br><br>
                страницы рукодельницы; книжный переплёт; А5
            </div>
            
            <form method="POST" class="all-korzina order-form">
                <input type="hidden" name="notesAssortment_id" value="3">
                <button type="button" class="v-korziny">
                    Заказать
                </button>
                <div class="price2">2 800р.</div>
            </form>
        </div>
        <div class="c4 book">
            <img src="../notes/44.png" alt="" class="photo hover4">
            <div class="text">
                “Учителю” <br><br>
                страницы планер для учителя; книжный переплёт; пенал; А5
            </div>
            
            <form method="POST" class="all-korzina order-form">
                <input type="hidden" name="notesAssortment_id" value="4">
                <button type="button" class="v-korziny">
                    Заказать
                </button>
                <div class="price2">2 500р.</div>
            </form>
        </div>
        <div class="c5 mid">
            <img src="../notes/55.png" alt="" class="photo hover5">
            <div class="text">
                “Записки странствий №2” <br><br>
                тревел; мидори
            </div>
            
            <form method="POST" class="all-korzina2 order-form">
                <input type="hidden" name="notesAssortment_id" value="5">
                <button type="button" class="v-korziny">
                    Заказать
                </button>
                <div class="price2">4 200р.</div>
            </form>
        </div>
        <div class="c6 ring">
            <img src="../notes/66.png" alt="" class="photo hover6">
            <div class="text">
                “Ежедневник хоумстейджера” <br><br>
                ежедневник; кольцевой механизм; А5
            </div>
            
            <form method="POST" class="all-korzina order-form">
                <input type="hidden" name="notesAssortment_id" value="6">
                <button type="button" class="v-korziny">
                    Заказать
                </button>
                <div class="price2">5 500р.</div>
            </form>
        </div>
        <div class="c7 mid ring">
            <img src="../notes/77.png" alt="" class="photo hover7">
            <div class="text">
                “It’s a new day” <br><br>
                мидори; с брелком; с хлястиком
            </div>

            <form method="POST" class="all-korzina2 order-form">
                <input type="hidden" name="notesAssortment_id" value="7">
                <button type="button" class="v-korziny">
                    Заказать
                </button>
                <div class="price2">4 200р.</div>
            </form>
        </div>
        <div class="c8 ring">
            <img src="../notes/88.png" alt="" class="photo hover8">
            <div class="text">
                “Moments” <br><br>
                страницы ежедневника; кольцевой механизм; хлястик; А5
            </div>

            <form method="POST" class="all-korzina order-form">
                <input type="hidden" name="notesAssortment_id" value="8">
                <button type="button" class="v-korziny">
                    Заказать
                </button>
                <div class="price2">3 100р.</div>
            </form>
        </div>
        <div class="c9 book">
            <img src="../notes/99.png" alt="" class="photo hover9">
            <div class="text">
                “Жизнь начинается с любви” <br><br>
                страницы для мамы; книжный переплёт; А5
            </div>

            <form method="POST" class="all-korzina order-form">
                <input type="hidden" name="notesAssortment_id" value="9">
                <button type="button" class="v-korziny">
                    Заказать
                </button>
                <div class="price2">2 000р.</div>
            </form>
        </div>
        <div class="c10 mid">
            <img src="../notes/10.png" alt="" class="photo hover10">
            <div class="text">
                “Искусство в записях” <br><br>
                мидори; с ручкой
            </div>

            <form method="POST" class="all-korzina2 order-form">
                <input type="hidden" name="notesAssortment_id" value="10">
                <button type="button" class="v-korziny">
                    Заказать
                </button>
                <div class="price2">3 200р.</div>
            </form>
        </div>
        <div class="c11 ring">
            <img src="../notes/111.png" alt="" class="photo hover11">
            <div class="text">
                “Магия в каждом слове” <br><br>
                страницы Гарри Поттера; кольцевой механизм; А6
            </div>

            <form method="POST" class="all-korzina order-form">
                <input type="hidden" name="notesAssortment_id" value="11">
                <button type="button" class="v-korziny">
                    Заказать
                </button>
                <div class="price2">3 900р.</div>
            </form>
        </div>
        <div class="c12 ring">
            <img src="../notes/122.png" alt="" class="photo hover12">
            <div class="text">
                “I.M.” <br><br>
                страницы мужской блокнот; кольцевой механизм; А6
            </div>

            <form method="POST" class="all-korzina order-form">
                <input type="hidden" name="notesAssortment_id" value="12">
                <button type="button" class="v-korziny">
                    Заказать
                </button>
                <div class="price2">3 900р.</div>
            </form>
        </div>
    </div>

    <!-- Модальное окно подтверждения -->
<div id="confirmModal" style="
    display: none;
    position: fixed;
    top: 0; left: 0; width: 100%; height: 100%;
    background: rgba(0,0,0,0.6);
    z-index: 2000;
    justify-content: center;
    align-items: center;
">
    <div style="
        background: white;
        padding: 25px 40px;
        border-radius: 12px;
        text-align: center;
        font-family: 'Cormorant Infant', serif;
        font-size: 18px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.3);
    ">
        <p>Вы уверены, что хотите заказать этот блокнот?</p>
        <div style="margin-top: 20px;">
            <button id="confirmYes" style="
                background: #d4af37; color: white; border: none;
                padding: 8px 20px; margin-right: 10px; border-radius: 5px;
                cursor: pointer; font-family: inherit;
            ">Да</button>
            <button id="confirmNo" style="
                background: #f0f0f0; color: #333; border: 1px solid #ccc;
                padding: 8px 20px; border-radius: 5px;
                cursor: pointer; font-family: inherit;
            ">Нет</button>
        </div>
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
<script src="scriptNOTE.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    <?php if (!empty($_SESSION['success_message'])): ?>
        // Показываем красивое уведомление
        const successToast = document.createElement('div');
        successToast.innerHTML = '✅ <?= addslashes($_SESSION['success_message']) ?>';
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