<?php
    require_once __DIR__ . '/../database/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ассортимент блокнотов - POLUTOVA SASHA</title>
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

    <main>
        <div class="all-profil">
            <div class="div-login">
                <?php if (isset($_SESSION['login'])): ?>
                    Ваш логин: <?php echo htmlspecialchars($_SESSION['login']); ?>
                <?php else: ?>
                    Нет аккаунта
                <?php endif; ?>
            </div>
            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="div-logout">
                    <a href="logout.php" class="a-logout">Выйти</a>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- <div class="user-ribbon">
            <div class="user-ribbon-content">
                <?php if (isset($_SESSION['login'])): ?>
                    Ваш логин: <strong><?= htmlspecialchars($_SESSION['login']) ?></strong>
                    &nbsp;|&nbsp;
                    <a href="logout.php" class="logout-link">Выйти</a>
                <?php else: ?>
                    Нет аккаунта
                <?php endif; ?>
            </div>
        </div>

        <p class="ribbon">
            <span class="text"><strong class="bold">Special Offer:</strong> Recieve bonus rewards points for signing up</span>
        </p> -->

        <?php if (isset($_SESSION['user_id'])): ?>
        <div class="zagolovok">Ваши заявки на индивидуальный заказ</div>
        <div class="table-wrapper">
        <?php
        $user_id = $_SESSION['user_id'];

        // Подготовленный запрос для получения заказов пользователя
        $stmt = $conn->prepare("
            SELECT notesInd_id, construction, format, page, img, referencesForNote, color, clasp, bookmark, keychain, pencilCase, comment, price, status, created_at
            FROM notesIndividual
            WHERE user_id = ?
            ORDER BY created_at DESC
        ");

        if ($stmt) {
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                echo "<table>";
                echo "<thead>";
                echo "<tr>";
                echo "<th>Конструкция</th>";
                echo "<th>Формат</th>";
                echo "<th>Вид страниц</th>";
                echo "<th>Логотип</th>";
                echo "<th>Референс</th>";
                echo "<th>Цвет</th>";
                echo "<th>Застёжка</th>";
                echo "<th>Закладка</th>";
                echo "<th>Брелок</th>";
                echo "<th>Пенал</th>";
                echo "<th>Комментарий</th>";
                echo "<th>Цена</th>";
                echo "<th>Статус</th>";
                echo "<th>Дата создания</th>";
                echo "</tr>";
                echo "</thead>";
                echo "<tbody>";

                while ($row = $result->fetch_assoc()) {
                    $formatted_price = number_format($row['price'], 0, '', ' ') . ' ₽';
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['construction']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['format']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['page']) . "</td>";
                    echo "<td>";
                    if ($row['img']) {
                        // Показываем ссылку на изображение
                        echo "<a href='../" . htmlspecialchars($row['img']) . "' target='_blank'>Просмотр</a>";
                        // Или можно встроить изображение: echo "<img src='".htmlspecialchars($row['img'])."' alt='Обложка' style='max-width: 100px; max-height: 100px;'>";
                    } else {
                        echo "Нет";
                    }
                    echo "</td>";
                    echo "<td>";
                    if ($row['referencesForNote']) {
                        echo "<a href='../" . htmlspecialchars($row['referencesForNote']) . "' target='_blank'>Просмотр</a>";
                    } else {
                        echo "Нет";
                    }
                    echo "</td>";
                    echo "<td>" . htmlspecialchars($row['color']) . "</td>";
                    // echo "<td>" . htmlspecialchars($row['price']) . "</td>";
                    echo "<td>" . ($row['clasp'] ? 'Да' : 'Нет') . "</td>";
                    echo "<td>" . ($row['bookmark'] ? 'Да' : 'Нет') . "</td>";
                    echo "<td>" . ($row['keychain'] ? 'Да' : 'Нет') . "</td>";
                    echo "<td>" . ($row['pencilCase'] ? 'Да' : 'Нет') . "</td>";
                    echo "<td>" . (htmlspecialchars($row['comment']) ?: "Нет") . "</td>";
                    echo "<td class='price-cell'>" . $formatted_price . "</td>";
                    echo "<td>" . htmlspecialchars($row['status']) . "</td>";
                    echo "<td>" . date('Y-m-d', strtotime($row['created_at'])) . "</td>";
                    echo "</tr>";
                }

                echo "</tbody>";
                echo "</table>";
            } else {
                echo "<p class='no-orders'>У вас пока нет индивидуальных заказов.</p>";
            }
            $stmt->close();
        } else {
            echo "<p class='error-display'>Ошибка при загрузке заказов: " . $conn->error . "</p>";
        }
        ?>
        </div>
        <?php if (isset($_SESSION['user_id'])): ?>
    <div class="zagolovok" style="margin-top: 40px;">Ваши заказы из ассортимента</div>
    <div class="table-wrapper">
    <?php
    $user_id = $_SESSION['user_id'];

    $stmt2 = $conn->prepare("
        SELECT 
            n.name, 
            n.description, 
            n.price, 
            n.img,
            r.status, 
            r.created_at
        FROM readyNoteOrders r
        JOIN notesAssortment n ON r.notesAssortment_id = n.notesAssortment_id
        WHERE r.user_id = ?
        ORDER BY r.created_at DESC
    ");

    if ($stmt2) {
        $stmt2->bind_param("i", $user_id);
        $stmt2->execute();
        $result2 = $stmt2->get_result();

        if ($result2->num_rows > 0) {
            echo "<table>";
            echo "<thead>";
            echo "<tr>";
            echo "<th>Название</th>";
            echo "<th>Описание</th>";
            echo "<th>Цена</th>";
            echo "<th>Изображение</th>";
            echo "<th>Статус</th>";
            echo "<th>Дата заказа</th>";
            echo "</tr>";
            echo "</thead>";
            echo "<tbody>";

            while ($row = $result2->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['description']) . "</td>";
                echo "<td>" . htmlspecialchars($row['price']) . " р.</td>";
                echo "<td>";
                if ($row['img']) {
                    echo "<a href='../" . htmlspecialchars($row['img']) . "' target='_blank'>Просмотр</a>";
                } else {
                    echo "Нет";
                }
                echo "</td>";
                echo "<td>" . htmlspecialchars($row['status']) . "</td>";
                echo "<td>" . date('Y-m-d', strtotime($row['created_at'])) . "</td>";
                echo "</tr>";
            }

            echo "</tbody>";
            echo "</table>";
        } else {
            echo "<p class='no-orders'>У вас пока нет заказов из ассортимента.</p>";
        }
        $stmt2->close();
    } else {
        echo "<p class='error-display'>Ошибка при загрузке заказов из ассортимента: " . $conn->error . "</p>";
    }
?>
</div>
<?php endif; ?>
    <?php else: ?>
        <p class='no-orders'>Для просмотра заказов необходимо <a href="../авторизация/register-html.php" class='no-orders'>войти в аккаунт</a>.</p>
    <?php endif; ?>
    </main>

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
<script src="script.js"></script>
</html>