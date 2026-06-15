<?php
require_once __DIR__ . '/../database/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error_message'] = 'Неправильный запрос.';
    header("Location: register-html.php"); 
    exit;
}

$action = $_POST['action'] ?? '';

if ($action === 'register') {
    $name = trim($_POST['name'] ?? '');
    $lastname = trim($_POST['lastname'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    $errors = [];

    // Простая валидация
    if (empty($name)) {
        $errors[] = 'Поле "Имя" обязательно для заполнения';
    }
    if (empty($lastname)) {
        $errors[] = 'Поле "Фамилия" обязательно для заполнения';
    }
    if (empty($phone)) {
        $errors[] = 'Поле "Телефон" обязательно для заполнения';
    }
    if (empty($email)) {
        $errors[] = 'Поле "Email" обязательно для заполнения';
    }
    if (empty($login)) {
        $errors[] = 'Поле "Логин" обязательно для заполнения';
    }
    if (empty($password)) {
        $errors[] = 'Поле "Пароль" обязательно для заполнения';
    }

    // Проверка уникальности логина *только если логин не пустой*
    if (!empty($login)) {
        $stmt = $conn->prepare("SELECT user_id FROM users WHERE login = ?");
        if (!$stmt) {
            $errors[] = 'Ошибка подготовки SQL при проверке логина: ' . $conn->error;
        } else {
            $stmt->bind_param("s", $login);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $errors[] = 'Этот логин уже используется.';
            }
            $stmt->close();
        }
    }

    // Проверка уникальности email *только если email не пустой*
    if (!empty($email)) {
        $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        if (!$stmt) {
            $errors[] = 'Ошибка подготовки SQL при проверке email: ' . $conn->error;
        } else {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $errors[] = 'Этот email уже зарегистрирован.';
            }
            $stmt->close();
        }
    }

    // Проверяем, есть ли ошибки после *всех* проверок
    if (!empty($errors)) {
        // Если есть ошибки, объединяем их в одну строку и отправляем обратно
        $_SESSION['error_message'] = implode("\n", $errors); // \n для переноса строк
        header("Location: register-html.php"); // Убедись, что путь правильный
        exit;
    }

    // Хешируем пароль
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Подготовленный запрос для вставки
    $stmt = $conn->prepare("INSERT INTO users (name, lastname, phone, email, login, password) VALUES (?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        $_SESSION['error_message'] = 'Ошибка подготовки SQL при регистрации: ' . $conn->error;
        header("Location: register-html.php"); 
        exit;
    }
    $stmt->bind_param("ssssss", $name, $lastname, $phone, $email, $login, $hashedPassword);

    if ($stmt->execute()) {
        $new_user_id = $conn->insert_id;
        $_SESSION['user_id'] = $new_user_id;
        $_SESSION['login'] = $login; 

        // Удаляем возможные старые сообщения об ошибках
        unset($_SESSION['error_message']);

        // Редирект на главную или личный кабинет
        header("Location: ../личный кабинет/index.php"); 
        exit; 
    } else {
        $_SESSION['error_message'] = 'Ошибка регистрации: ' . $stmt->error;
        header("Location: register-html.php"); 
        exit; 
    }
    $stmt->close();

} elseif ($action === 'login') {
    // --- Обработка ВХОДА ---
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    $errors = [];

    if (empty($login)) {
        $errors[] = 'Поле "Логин" обязательно для заполнения.';
    }
    if (empty($password)) {
        $errors[] = 'Поле "Пароль" обязательно для заполнения.';
    }

    // Проверяем, есть ли ошибки в начальных данных
    if (!empty($errors)) {
        // Если есть ошибки, объединяем их в одну строку и отправляем обратно
        $_SESSION['error_message'] = implode("\n", $errors); // \n для переноса строк
        header("Location: register-html.php"); // Убедись, что путь правильный
        exit;
    }

    // Подготовленный запрос для поиска пользователя по логину
    $stmt = $conn->prepare("SELECT user_id, password FROM users WHERE login = ?");
    if (!$stmt) {
        $_SESSION['error_message'] = 'Ошибка подготовки SQL при входе: ' . $conn->error;
        header("Location: register-html.php"); 
        exit;
    }
    $stmt->bind_param("s", $login);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        if (password_verify($password, $user['password'])) {
            // Успешный вход
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['login'] = $login;

            // Удаляем возможные старые сообщения об ошибках
            unset($_SESSION['error_message']);

            if ($_SESSION['login'] === 'Admin') {
                // Редирект администратора на админ-панель
                header("Location: ../авторизация/admin.php"); // Убедись, что путь к admin.php правильный
            } else {
                // Редирект обычного пользователя на личный кабинет
                header("Location: ../личный кабинет/index.php");
            }
            exit;
        } else {
            // Неверный пароль
            $_SESSION['error_message'] = 'Неверный пароль.';
        }
    } else {
        // Пользователь не найден
        $_SESSION['error_message'] = 'Пользователь с таким логином не найден.';
    }

    $stmt->close();

    // Если мы дошли до этой строки, значит, вход не удался (неверный пароль или нет пользователя)
    // $_SESSION['error_message'] уже установлен выше
    header("Location: register-html.php"); // Убедись, что путь правильный
    exit;

} else {
    // Если action не 'register' и не 'login'
    $_SESSION['error_message'] = 'Неизвестное действие.';
    header("Location: register-html.php"); // Убедись, что путь правильный
    exit;
}

$conn->close();
?>