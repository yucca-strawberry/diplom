<?php
require_once __DIR__ . '/../database/config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../авторизация/register-html.php');
    exit;
}

// ПРОВЕРКА, ЯВЛЯЕТСЯ ЛИ ПОЛЬЗОВАТЕЛЬ АДМИНОМ 
$user_id = (int)$_SESSION['user_id'];
$stmt = $conn->prepare("SELECT login FROM users WHERE user_id = ?"); 
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user || $user['login'] !== 'Admin') { 
    header('Location: ../авторизация/admin.php'); 
    exit;
}

// ОБРАБОТКА ИЗМЕНЕНИЯ СТАТУСА ЗАКАЗА 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_status'])) {
    $order_id = (int)($_POST['order_id'] ?? 0);
    $new_status = $_POST['status'] ?? '';

    if ($new_status === 'Удалить') {
        $stmt = $conn->prepare("UPDATE notesIndividual SET is_deleted = 1 WHERE notesInd_id = ?");
        if ($stmt) {
            $stmt->bind_param("i", $order_id);
            if ($stmt->execute()) {
                $_SESSION['success_message'] = '✅ Заказ перемещён в удалённые (скрыт из списка)';
            } else {
                $_SESSION['error_message'] = '❌ Ошибка при скрытии заказа: ' . $conn->error;
            }
            $stmt->close();
        }
    } 
    // Проверяем, что новый статус допустим
    elseif (in_array($new_status, ['В ожидании', 'Принят', 'Готов', 'Отменён'])) {
        $stmt = $conn->prepare("UPDATE notesIndividual SET status = ? WHERE notesInd_id = ?");
        if ($stmt) {
            $stmt->bind_param("si", $new_status, $order_id);
            if ($stmt->execute()) {
                $_SESSION['success_message'] = '✅ Статус заказа успешно обновлён!';
            } else {
                $_SESSION['error_message'] = '❌ Ошибка обновления статуса: ' . $conn->error;
            }
        } else {
            $_SESSION['error_message'] = '❌ Ошибка подготовки запроса обновления.';
        }
    } else {
        $_SESSION['error_message'] = '❌ Недопустимый статус.';
    }
    // Формируем редирект с сохранением фильтра
    $redirect_url = $_SERVER['PHP_SELF'];
    if (!empty($_POST['filter'])) {
        $redirect_url .= '?filter=' . urlencode($_POST['filter']);
    }

    header('Location: ' . $redirect_url);
    exit;
}

// ОБРАБОТКА ИЗМЕНЕНИЯ СТАТУСА ЗАКАЗА ИЗ АССОРТИМЕНТА
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_status_assortment'])) {
    $order_id = (int)($_POST['order_id'] ?? 0);
    $new_status = $_POST['status'] ?? '';

    if ($new_status === 'Удалить') {
        $stmt = $conn->prepare("UPDATE readyNoteOrders SET is_deleted = 1 WHERE readyNoteOrders_id = ?");
        if ($stmt) {
            $stmt->bind_param("i", $order_id);
            if ($stmt->execute()) {
                $_SESSION['success_message'] = '✅ Заказ из ассортимента скрыт!';
            } else {
                $_SESSION['error_message'] = '❌ Ошибка: ' . $conn->error;
            }
            $stmt->close();
        }
    } 
    elseif (in_array($new_status, ['В ожидании', 'Принят', 'Готов', 'Отменён'])) {
        $stmt = $conn->prepare("UPDATE readyNoteOrders SET status = ? WHERE readyNoteOrders_id = ?");
        if ($stmt) {
            $stmt->bind_param("si", $new_status, $order_id);
            $stmt->execute();
            $_SESSION['success_message'] = '✅ Статус заказа из ассортимента обновлён!';
            $stmt->close();
        }
    }
    // Формируем редирект с сохранением фильтра
    $redirect_url = $_SERVER['PHP_SELF'];
    if (!empty($_POST['filter'])) {
        $redirect_url .= '?filter=' . urlencode($_POST['filter']);
    }

    header('Location: ' . $redirect_url);
    exit;
}

// ЕДИНАЯ ЛОГИКА ФИЛЬТРА
$filter = $_GET['filter'] ?? '';
$filter_sql_individual = ''; 
$filter_sql_assortment = ''; 

$status_map = [
    'v-ojidanii' => 'В ожидании',
    'prinyat'    => 'Принят',
    'gotov'      => 'Готов',
    'otmenen'    => 'Отменён'
];

if ($filter === 'delete') {
    // Показываем ТОЛЬКО удалённые
    $filter_sql_individual = " AND ni.is_deleted = 1 ";
    $filter_sql_assortment = " AND r.is_deleted = 1 ";
} elseif (array_key_exists($filter, $status_map)) {
    // Показываем активные с конкретным статусом
    $status_db = $conn->real_escape_string($status_map[$filter]);
    $filter_sql_individual = " AND ni.is_deleted = 0 AND ni.status = '$status_db' ";
    $filter_sql_assortment = " AND r.is_deleted = 0 AND r.status = '$status_db' ";
} else {
    // По умолчанию (пустой фильтр) -> показываем все АКТИВНЫЕ (не удалённые)
    $filter_sql_individual = " AND ni.is_deleted = 0 ";
    $filter_sql_assortment = " AND r.is_deleted = 0 ";
}

// ПОЛУЧЕНИЕ СПИСКА ЗАКАЗОВ 
$sql = "
    SELECT ni.notesInd_id, ni.user_id, ni.construction, ni.format, ni.page, ni.img, 
           ni.referencesForNote, ni.color, ni.clasp, ni.bookmark, ni.keychain, 
           ni.pencilCase, ni.comment, ni.status, ni.created_at, ni.price,  -- ← ДОБАВЛЕНО
           u.name, u.lastname, u.login, u.email
    FROM notesIndividual ni
    LEFT JOIN users u ON ni.user_id = u.user_id
    WHERE 1=1 {$filter_sql_individual}
    ORDER BY ni.created_at DESC
";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Ошибка подготовки SQL: " . $conn->error);
}
$stmt->execute();
$result = $stmt->get_result();

if ($result === false) {
    die("Ошибка выполнения SQL: " . $conn->error);
}

$orders = $result->fetch_all(MYSQLI_ASSOC);

// ПОЛУЧЕНИЕ ЗАКАЗОВ ИЗ АССОРТИМЕНТА 
$sql2 = "
    SELECT r.readyNoteOrders_id, r.user_id, r.status, r.created_at,
           n.name, n.description, n.price, n.img,
           u.name AS user_name, u.lastname, u.login, u.email
    FROM readyNoteOrders r
    JOIN notesAssortment n ON r.notesAssortment_id = n.notesAssortment_id
    LEFT JOIN users u ON r.user_id = u.user_id
    WHERE 1=1 {$filter_sql_assortment}
    ORDER BY r.created_at DESC
";
$stmt2 = $conn->prepare($sql2);
$stmt2->execute();
$assortmentOrders = $stmt2->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt2->close();

// ОБРАБОТКА СООБЩЕНИЙ 
$success_message = $_SESSION['success_message'] ?? '';
unset($_SESSION['success_message']); 
$error_message = $_SESSION['error_message'] ?? ''; 
unset($_SESSION['error_message']); 
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ-панель</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../личный кабинет/style.css">
    <link rel="icon" href="../iconsall/icon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Infant:ital,wght@0,300..700;1,300..700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="all-profil">
        <div class="div-login">
            Админ-панель
        </div>
        <div class="div-logout">
            <a href="../авторизация/logout.php" class="a-logout">Выйти</a>
        </div>
    </div>

    <?php if (!empty($success_message)): ?>
        <div class="message success-message">
            <?= htmlspecialchars($success_message) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($error_message)): ?>
        <div class="message error-display">
            <?= htmlspecialchars($error_message) ?>
        </div>
    <?php endif; ?>

    <form method="GET">
        <select name="filter" id="filterDropdown" onchange="this.form.submit()" class="dropdown">
            <option value="" <?= empty($_GET['filter']) ? 'selected' : '' ?>>Все заказы</option>
            <option value="v-ojidanii" <?= ($_GET['filter'] ?? '') === 'v-ojidanii' ? 'selected' : '' ?>>В ожидании</option>
            <option value="prinyat" <?= ($_GET['filter'] ?? '') === 'prinyat' ? 'selected' : '' ?>>Принят</option>
            <option value="gotov" <?= ($_GET['filter'] ?? '') === 'gotov' ? 'selected' : '' ?>>Готов</option>
            <option value="otmenen" <?= ($_GET['filter'] ?? '') === 'otmenen' ? 'selected' : '' ?>>Отменён</option>
            <option value="delete" <?= ($_GET['filter'] ?? '') === 'delete' ? 'selected' : '' ?>>Удалённые</option>
        </select>
    </form>

    <!--ИНДИВИДУАЛЬНЫЕ ЗАКАЗЫ-->
    <h2 class="zagolovok">Индивидуальные заказы</h2>
    <?php if (empty($orders)): ?>
        <p class="no-orders">Нет заявок на заказ.</p>
    <?php else: ?>
        <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID Заказа</th>
                    <th>Пользователь</th>
                    <th>Конструкция</th>
                    <th>Формат</th>
                    <th>Вид страниц</th>
                    <th>Логотип</th>
                    <th>Референс</th>
                    <th>Цвет</th>
                    <th>Застёжка</th>
                    <th>Закладка</th>
                    <th>Брелок</th>
                    <th>Пенал</th>
                    <th>Комментарий</th>
                    <th>Цена</th>
                    <th>Статус</th>
                    <th>Дата создания</th>
                    <th>Действие</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td class="id-th"><?= htmlspecialchars($order['notesInd_id']) ?></td>
                        <td>
                            <?= htmlspecialchars($order['name'] ?? 'N/A') ?> <?= htmlspecialchars($order['lastname'] ?? '') ?> (ID: <?= $order['user_id'] ?>)<br>
                        </td>
                        <td><?= htmlspecialchars($order['construction']) ?></td>
                        <td><?= htmlspecialchars($order['format']) ?></td>
                        <td><?= htmlspecialchars($order['page']) ?></td>
                        <td>
                            <?php if ($order['img']): ?>
                                <a href="../<?= htmlspecialchars($order['img']) ?>" target="_blank">Просмотр</a>
                            <?php else: ?>
                                Нет
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($order['referencesForNote']): ?>
                                <a href="../<?= htmlspecialchars($order['referencesForNote']) ?>" target="_blank">Просмотр</a>
                            <?php else: ?>
                                Нет
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($order['color']) ?></td>
                        <td><?= $order['clasp'] ? 'Да' : 'Нет' ?></td>
                        <td><?= $order['bookmark'] ? 'Да' : 'Нет' ?></td>
                        <td><?= $order['keychain'] ? 'Да' : 'Нет' ?></td>
                        <td><?= $order['pencilCase'] ? 'Да' : 'Нет' ?></td>

                        <td><?= htmlspecialchars($order['comment'] ?? 'Нет') ?></td>
                        <td class="price-cell"><?= number_format($order['price'], 0, '', ' ') ?> ₽</td>
                        <td><?= htmlspecialchars($order['status']) ?></td>
                        <td><?= date('Y-m-d H:i:s', strtotime($order['created_at'])) ?></td>
                        <td>
                            <!-- Форма для изменения статуса -->
                            <form method="POST" class="form-change-status">
                                <input type="hidden" name="order_id" value="<?= $order['notesInd_id'] ?>">
                                <input type="hidden" name="filter" value="<?= htmlspecialchars($filter) ?>">
                                <select name="status" required class='input-status'>
                                    <option value="В ожидании" <?= $order['status'] === 'В ожидании' ? 'selected' : '' ?>>В ожидании</option>
                                    <option value="Принят" <?= $order['status'] === 'Принят' ? 'selected' : '' ?>>Принят</option>
                                    <option value="Готов" <?= $order['status'] === 'Готов' ? 'selected' : '' ?>>Готов</option>
                                    <option value="Отменён" <?= $order['status'] === 'Отменён' ? 'selected' : '' ?>>Отменён</option>
                                    <option value="Удалить" <?= $order['status'] === 'Удалить' ? 'selected' : '' ?>>Удалить</option>
                                </select>
                                <button type="submit" name="change_status" class='but-status'>Обновить</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    <?php endif; ?>

    <!--ЗАКАЗЫ ИЗ АССОРТИМЕНТА -->
    <h2 class="zagolovok">Заказы из ассортимента</h2>
    <?php if (empty($assortmentOrders)): ?>
        <p class="no-orders" style="text-align: center;">Нет заказов из ассортимента.</p>
    <?php else: ?>
        <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Пользователь</th>
                    <th>Блокнот</th>
                    <th>Описание</th>
                    <th>Цена</th>
                    <th>Изображение</th>
                    <th>Статус</th>
                    <th>Дата</th>
                    <th>Действие</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($assortmentOrders as $order): ?>
                    <tr>
                        <td class="id-th"><?= htmlspecialchars($order['readyNoteOrders_id']) ?></td>
                        <td><?= htmlspecialchars($order['login'] ?? 'N/A') ?></td>
                        <td><?= htmlspecialchars($order['name']) ?></td>
                        <td class="desc-th"><?= htmlspecialchars($order['description']) ?></td>
                        <td><?= htmlspecialchars($order['price']) ?> р.</td>
                        <td>
                            <?php if ($order['img']): ?>
                                <a href="../<?= htmlspecialchars($order['img']) ?>" target="_blank">Просмотр</a>
                            <?php else: ?>Нет<?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($order['status']) ?></td>
                        <td><?= date('Y-m-d H:i', strtotime($order['created_at'])) ?></td>
                        <td>
                            <form method="POST" class="form-change-status">
                                <input type="hidden" name="order_id" value="<?= $order['readyNoteOrders_id'] ?>">
                                <input type="hidden" name="filter" value="<?= htmlspecialchars($filter) ?>">
                                <input type="hidden" name="order_id" value="<?= $order['readyNoteOrders_id'] ?>">
                                <select name="status" required class='input-status'>
                                    <option value="В ожидании" <?= $order['status'] === 'В ожидании' ? 'selected' : '' ?>>В ожидании</option>
                                    <option value="Принят" <?= $order['status'] === 'Принят' ? 'selected' : '' ?>>Принят</option>
                                    <option value="Готов" <?= $order['status'] === 'Готов' ? 'selected' : '' ?>>Готов</option>
                                    <option value="Отменён" <?= $order['status'] === 'Отменён' ? 'selected' : '' ?>>Отменён</option>
                                    <option value="Удалить" <?= $order['status'] === 'Удалить' ? 'selected' : '' ?>>Удалить</option>
                                </select>
                                <button type="submit" name="change_status_assortment" class='but-status'>Обновить</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    <?php endif; ?>
    <br>
</body>
<script src='main.js'></script>
</html>