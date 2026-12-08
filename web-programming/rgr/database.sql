CREATE DATABASE IF NOT EXISTS variant_14 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE variant_14;

CREATE TABLE IF NOT EXISTS courses (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(120) NOT NULL,
  content TEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  hours INT UNSIGNED NOT NULL,
  CONSTRAINT chk_course_hours CHECK (hours BETWEEN 4 AND 200)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS contacts (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(191) NOT NULL,
  address VARCHAR(255) NOT NULL,
  working_hours VARCHAR(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  email VARCHAR(191) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('user','admin') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO courses (id,title,content,created_at,hours) VALUES
(1,'SQL без страха','Собираем запросы для реальных задач: фильтрация, группировка и аккуратное соединение таблиц. В финале создаём небольшой отчёт по данным.','2026-10-01 10:00:00',24),
(2,'Прототип за выходные','Проходим путь от идеи до кликабельного интерфейса: сценарии, наброски экранов и проверка понятности на первых пользователях.','2026-10-02 10:00:00',16),
(3,'JavaScript: события и формы','Учимся оживлять страницы, проверять поля и показывать сообщения об ошибках. Каждый приём закрепляется небольшим упражнением.','2026-10-03 10:00:00',32),
(4,'Чистый PHP для сайта','Разбираем шаблоны, обработку запросов и защиту вывода. Итогом станет небольшой каталог с серверными страницами и формами.','2026-10-04 10:00:00',40),
(5,'Дизайн-система своими руками','Собираем набор цветов, типографику, карточки и состояния кнопок. Проверяем, чтобы страницы выглядели цельно на телефоне и компьютере.','2026-10-05 10:00:00',24),
(6,'Git для командной работы','Создаём осмысленные коммиты, ветки и запросы на слияние. Тренируемся разрешать конфликты без потери чужих изменений.','2026-10-05 10:00:00',12),
(7,'API на практике','Проектируем ответы JSON и коды состояния, подключаем fetch и разбираем ошибки сети на понятном примере с каталогом.','2026-10-07 10:00:00',28),
(8,'Визуализация данных','Превращаем таблицу в понятную историю: выбираем диаграмму, подписываем оси и избавляемся от лишних деталей в отчёте.','2026-10-08 10:00:00',20),
(9,'Доступность интерфейса','Проверяем управление с клавиатуры, подписи форм и контраст. Исправляем типичные проблемы так, чтобы сервисом могли пользоваться все.','2026-10-09 10:00:00',24),
(10,'Безопасность веб-форм','Разбираем CSRF, XSS и проверку входных данных. На примерах учимся отделять доступ пользователя от доступа администратора.','2026-10-10 10:00:00',36),
(11,'Тексты для продукта: «просто»','Пишем названия кнопок и подсказки для интерфейса. Проверяем кавычки, тон сообщений и полезность текста в сложных ситуациях.','2026-10-11 10:00:00',8),
(12,'HTML как данные','Разбираем, почему строка <script>Тест</script> должна остаться обычным текстом. Закрепляем безопасный вывод в PHP и JavaScript.','2026-10-12 10:00:00',4);

INSERT INTO contacts (id,name,email,address,working_hours) VALUES
(1,'Учебный отдел','study@example.test','Онлайн-консультации','Пн–Пт, 09:00–18:00'),
(2,'Поддержка студентов','help@example.test','Центр обучения, аудитория 14','Пн–Сб, 10:00–17:00');
