CREATE DATABASE IF NOT EXISTS diplom_bd;
USE diplom_bd;

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    lastname VARCHAR(150) NOT NULL,
    phone VARCHAR(25) NOT NULL,
    email VARCHAR(100) NOT NULL,
    login VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE notesIndividual (
    notesInd_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    construction ENUM('Книжный переплёт', 'Кольцевой механизм', 'Мидори') NOT NULL,
    format ENUM('A5', 'A6', 'Квадратный', 'Мидори') NOT NULL,
    page ENUM('Гарри Поттер', 'Ежедневник', 'Тревел', 'Для записей(другое)') NOT NULL,
    img VARCHAR(255),
    referencesForNote VARCHAR(255),
    color VARCHAR(100),
    clasp BOOLEAN,
    bookmark BOOLEAN,
    keychain BOOLEAN,
    pencilCase BOOLEAN,
    comment TEXT,
    price INT NOT NULL,
    status ENUM('В ожидании', 'Принят', 'Готов', 'Отменён') NOT NULL DEFAULT 'В ожидании',
    is_deleted TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE ON UPDATE CASCADE
);

INSERT INTO users (name, lastname, phone, email, login, password) VALUES (
  'Admin',
  'Admin',
  '+7(000)-000-00-00',
  'admin@example.com',
  'Admin', 
  '$2y$10$gBENnmcXzJafMKUPlXfgK.cvuH8AdrDAYa6t3zfW/kI47KY8LaCRO' 
  -- AdminNote123
);

CREATE TABLE notesAssortment (
    notesAssortment_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description VARCHAR(255) NOT NULL,
    img VARCHAR(255) NOT NULL,
    price INT NOT NULL
);

INSERT INTO notesAssortment (name, description, img, price) VALUES
    ('Анна', 'страницы Гарри Поттера; на кольцевом механизме; хлястик; А6', 'notes/11.png', 3900),
    ('Записки странствий', 'тревел; мидори; с брелком', 'notes/22.png', 3800),
  	('Записки мастерицы', 'страницы рукодельницы; книжный переплёт; А5', 'notes/33.png', 2800),
    ('Учителю', 'страницы планер для учителя; книжный переплёт; пенал; А5', 'notes/44.png', 2500),
    ('Записки странствий №2', 'тревел; мидори', 'notes/55.png', 4200),
    ('Ежедневник хоумстейджера', 'ежедневник; кольцевой механизм; А5', 'notes/66.png', 5500),
    ('It’s a new day', 'мидори; с брелком; с хлястиком', 'notes/77.png', 4200),
    ('Moments', 'страницы ежедневника; кольцевой механизм; хлястик; А5', 'notes/88.png', 3100),
    ('Жизнь начинается с любви', 'страницы для мамы; книжный переплёт; А5', 'notes/99.png', 2000),
    ('Искусство в записях', 'мидори; с ручкой', 'notes/10.png', 3200),
    ('Магия в каждом слове', 'страницы Гарри Поттера; кольцевой механизм; А6', 'notes/111.png', 3900),
    ('I.M.', 'страницы мужской блокнот; кольцевой механизм; А6', 'notes/122.png', 3900);

CREATE TABLE readyNoteOrders (
    readyNoteOrders_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    notesAssortment_id INT NOT NULL,
    status ENUM('В ожидании', 'Принят', 'Готов', 'Отменён') NOT NULL DEFAULT 'В ожидании',
    is_deleted TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (notesAssortment_id) REFERENCES notesAssortment(notesAssortment_id) ON DELETE CASCADE
);