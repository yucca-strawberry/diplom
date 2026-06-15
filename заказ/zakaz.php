<?php
require_once __DIR__ . '/../database/config.php';

// запрос POST и действие 'order_individual'
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_POST['action'] ?? '') !== 'order_individual') {
    $_SESSION['error_message'] = 'Неправильный запрос.';
    header("Location: ../заказ/indexZak.php"); 
    exit;
}

// авторизован ли пользователь
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_message'] = 'Для отправки заказа нужно войти в аккаунт.';
    header("Location: ../авторизация/register-html.php"); 
    exit;
}

$user_id = $_SESSION['user_id'];

// --- Обработка данных формы ---
$action = $_POST['action'] ?? '';

if ($action === 'order_individual') {
    $construction = trim($_POST['construction'] ?? '');
    $format = trim($_POST['format'] ?? '');
    $page = trim($_POST['page'] ?? '');
    $comment = trim($_POST['comment'] ?? '');
    $color = trim($_POST['color'] ?? '');

    // --- СОПОСТАВЛЕНИЕ значений из формы с ENUM в БД ---
    $construction_map = [
        'book' => 'Книжный переплёт',
        'ring' => 'Кольцевой механизм',
        'mid'  => 'Мидори'
    ];
    $format_map = [
        'a5' => 'A5',
        'a6' => 'A6',
        'qq' => 'Квадратный',
        'midor' => 'Мидори'
    ];
    $page_map = [
        'potter' => 'Гарри Поттер',
        'note'   => 'Ежедневник',
        'trevel' => 'Тревел',
        'zap'    => 'Для записей(другое)'
    ];

    // --- ВАЛИДАЦИЯ ---
    $errors = []; 

    // полученные значения из формы существуют в картах
    if (!isset($construction_map[$construction])) {
        $errors[] = 'Выбрана недопустимая конструкция.';
    }
    if (!isset($format_map[$format])) {
        $errors[] = 'Выбран недопустимый формат.';
    }
    if (!isset($page_map[$page])) {
        $errors[] = 'Выбран недопустимый вид страниц.';
    }

    // Обработка чекбоксов
    $clasp = isset($_POST['clasp']) ? 1 : 0;
    $bookmark = isset($_POST['bookmark']) ? 1 : 0;
    $keychain = isset($_POST['keychain']) ? 1 : 0;
    $pencilCase = isset($_POST['pencilCase']) ? 1 : 0;

    // --- ОБРАБОТКА ИЗОБРАЖЕНИЯ ---
    $img_path = null; // Путь к изображению в БД, по умолчанию NULL
    $uploadOk = 1;

    if (isset($_FILES["photo"]) && $_FILES["photo"]["error"] == 0) { // был ли выбран файл и нет ли ошибок
        $target_dir = __DIR__ . "/../notes_individual/"; // папка существует и доступна для записи
        $original_filename = basename($_FILES["photo"]["name"]);
        $imageFileType = strtolower(pathinfo($original_filename, PATHINFO_EXTENSION));

        // является ли файл изображением
        $check = getimagesize($_FILES["photo"]["tmp_name"]);
        if($check === false) {
            $errors[] = 'Файл не является изображением.';
            $uploadOk = 0; 
        }

        if ($_FILES["photo"]["size"] > 5000000) { 
            $errors[] = 'Изображение слишком большое. Максимум 5MB.';
            $uploadOk = 0; 
        }

        $allowed_types = ["jpg", "jpeg", "png", "gif"];
        if(!in_array($imageFileType, $allowed_types)) {
            $errors[] = 'Разрешены только JPG, JPEG, PNG & GIF файлы.';
            $uploadOk = 0; 
        }

        // загрузить файл
        if ($uploadOk == 1) {
            $target_file = $target_dir . $original_filename;

            if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
                $img_path = 'notes_individual/' . $original_filename;
            } else {
                $errors[] = 'Произошла ошибка при загрузке изображения.';
                $uploadOk = 0; 
            }
        }
    } elseif ($_FILES["photo"]["error"] != 4) { // 4 означает "файл не был выбран"
        $errors[] = 'Ошибка при загрузке файла.';
        $uploadOk = 0; 
    }

    // --- Обработка референсов ---
    $ref_path = null;
    if (isset($_FILES["photoref"]) && $_FILES["photoref"]["error"] == 0) {
        $target_dir = __DIR__ . "/../notes_individual/";
        $original_filename = basename($_FILES["photoref"]["name"]);
        $imageFileType = strtolower(pathinfo($original_filename, PATHINFO_EXTENSION));
        
        $check = getimagesize($_FILES["photoref"]["tmp_name"]);
        if ($check === false) {
            $errors[] = 'Файл референсов не является изображением.';
        } elseif ($_FILES["photoref"]["size"] > 5000000) {
            $errors[] = 'Референсы слишком большие. Максимум 5MB.';
        } elseif (!in_array($imageFileType, ["jpg", "jpeg", "png", "gif"])) {
            $errors[] = 'Референсы: разрешены только JPG, JPEG, PNG, GIF.';
        } else {
            $target_file = $target_dir . $original_filename;
            if (!move_uploaded_file($_FILES["photoref"]["tmp_name"], $target_file)) {
                $errors[] = 'Не удалось загрузить референсы.';
            } else {
                $ref_path = 'notes_individual/' . $original_filename;
            }
        }
    } elseif ($_FILES["photoref"]["error"] != 4) {
        $errors[] = 'Ошибка при загрузке референсов.';
    }

    // --- ПРОВЕРКА ОБЯЗАТЕЛЬНЫХ ПОЛЕЙ ПОСЛЕ СОПОСТАВЛЕНИЯ ---
    // Получаем корректные значения для БД
    $db_construction = isset($construction_map[$construction]) ? $construction_map[$construction] : null;
    $db_format = isset($format_map[$format]) ? $format_map[$format] : null;
    $db_page = isset($page_map[$page]) ? $page_map[$page] : null;

    if (empty($db_construction) || empty($db_format) || empty($db_page)) {
        if (empty($db_construction) && !in_array('Выбрана недопустимая конструкция.', $errors)) {
             $errors[] = 'Пожалуйста, выберите конструкцию.';
        }
        if (empty($db_format) && !in_array('Выбран недопустимый формат.', $errors)) {
             $errors[] = 'Пожалуйста, выберите формат.';
        }
        if (empty($db_page) && !in_array('Выбран недопустимый вид страниц.', $errors)) {
             $errors[] = 'Пожалуйста, выберите вид страниц.';
        }
    }

    // --- ОБРАБОТКА ЦЕНЫ ---
    $price = 0;
    if (!empty($_POST['price']) && is_numeric($_POST['price'])) {
        $price = intval($_POST['price']);
        if ($price < 800) { // минимальная реалистичная цена
            $price = 800;
        }
    } else {
        $price = 800; // базовая + минимум опций
    }


    // --- ЗАПИСЬ В БАЗУ ДАННЫХ или ВОЗВРАТ ОШИБОК ---
    if (!empty($errors)) {
        $_SESSION['error_message'] = implode("\n", $errors);
        header("Location: ../заказ/indexZak.php"); 
        exit;
    }

    // Если дошли до этого места, ошибок не было
    $stmt = $conn->prepare("INSERT INTO notesIndividual (user_id, construction, format, page, img, referencesForNote, color, clasp, bookmark, keychain, pencilCase, comment, price) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        $_SESSION['error_message'] = 'Ошибка подготовки SQL: ' . $conn->error;
        header("Location: ../заказ/indexZak.php"); 
        exit;
    }

$stmt->bind_param(
    "issssssiiiisi",
    $user_id,
    $db_construction,
    $db_format,
    $db_page,
    $img_path,
    $ref_path,
    $color,
    $clasp,
    $bookmark,
    $keychain,
    $pencilCase,
    $comment,
    $price
);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = 'Заказ успешно отправлен! <br> Подождите, с Вами свяжутся. <br> Вы можете просмотреть свой заказ и его статус в личном кабинете.';
        header("Location: ../заказ/indexZak.php"); 
        exit;
    } else {
        $_SESSION['error_message'] = 'Ошибка при сохранении заказа: ' . $stmt->error;
        header("Location: ../заказ/indexZak.php"); 
        exit;
    }
    $stmt->close();

} else {
    $_SESSION['error_message'] = 'Неизвестное действие.';
    header("Location: ../заказ/indexZak.php"); 
    exit;
}

$conn->close();
?>