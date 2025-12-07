-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Дек 07 2025 г., 14:52
-- Версия сервера: 10.4.32-MariaDB
-- Версия PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `coursefinderdb`
--

-- --------------------------------------------------------

--
-- Структура таблицы `kretov_courses`
--

CREATE TABLE `kretov_courses` (
  `course_id` int(11) NOT NULL,
  `name` text NOT NULL,
  `discr` text NOT NULL,
  `fulldiscr` text NOT NULL,
  `preview` text DEFAULT NULL,
  `author` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `kretov_courses`
--

INSERT INTO `kretov_courses` (`course_id`, `name`, `discr`, `fulldiscr`, `preview`, `author`) VALUES
(1, 'Создание REST API для чайников', 'Поступайте на курс и учитесь делать REST API', 'Данный курс учит разработке REST API и еще многому чему. Это полное описание. Больше нечего сказать', 'Тут картинк', 1),
(2, 'Базовый курс вязания', 'На этом курсе вы научитесь основам вязания', 'В данном курсе будет рассмотрено 10 различных техник вязания. Под чутким присмотром руководителя, вы свяжите свой первый свитер, варежки, шарф и шапку.', 'Тут тоже картинка', 7),
(3, 'Курсы вязания вторая часть', 'Описание', 'Полное описание', NULL, 2),
(4, 'Курсы вязания третья часть', 'Описание третьей части', 'Полное описание третьей части', NULL, 7),
(5, 'Курсы вязания третья часть', 'Описание третьей части', 'Полное описание третьей части', NULL, 7);

-- --------------------------------------------------------

--
-- Структура таблицы `kretov_roles`
--

CREATE TABLE `kretov_roles` (
  `id` int(11) NOT NULL,
  `role` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `kretov_roles`
--

INSERT INTO `kretov_roles` (`id`, `role`) VALUES
(1, 'Пользователь'),
(2, 'Автор'),
(3, 'Администратор');

-- --------------------------------------------------------

--
-- Структура таблицы `kretov_users`
--

CREATE TABLE `kretov_users` (
  `user_id` int(11) NOT NULL,
  `name` text NOT NULL,
  `surname` text NOT NULL,
  `lastname` text NOT NULL,
  `email` text NOT NULL,
  `password` text NOT NULL,
  `role` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `kretov_users`
--

INSERT INTO `kretov_users` (`user_id`, `name`, `surname`, `lastname`, `email`, `password`, `role`) VALUES
(1, 'Иван', 'Апишников', 'Иванович', 'email@email.email', '', 2),
(2, 'Борис', 'Студентов', 'Борисович', 'student@mail.ru', '', 1),
(3, 'Владислав', 'Студентов', 'Владиславович', '123@inbox.ru', '', 1),
(4, 'Роман', 'Учеников', 'Романович', 'romaromaroman@gmail.com', '', 1),
(5, 'Егор', 'Смилянский', 'Ильич', 'egorship@list.ru', '', 1),
(6, 'Андрей', 'Бирюков', 'Андреевич', 'biruk2710@gmail.com', '', 1),
(7, 'Евгения\r\n', 'Поповская', 'Алексеевна', 'popag115@list.ru', '', 2),
(8, 'Тигран', 'Абрамов', 'Геннадьевич', 'tiger@inbox.ru', '', 1),
(9, 'John', 'Smith', 'Andreevich', 'IMJohn@123', 'John999', 1),
(10, 'Илья', 'Кретов', 'Andreevich', 'admin', '$2y$10$FAQeIlp7j3zS8b2u8nBZouSrmw6dVXNEXcRC/jr6OZF15AFMAFhjS', 3),
(11, 'Василий', 'Ложкин', 'Иванович', 'writer', '$2y$10$Lr0OsofSgOXdpOuHLwuehur3AFXWBkL/72EsoJ74asB5/RKcV/pJy', 2),
(12, 'Кузьма', 'Вилкин', 'Васильевич', 'user', '$2y$10$Kr.e40wllVLsmtFjTdMqCu3Bx5rSrze95C8e0T1IZ5KN0l6cSdCGK', 1);

-- --------------------------------------------------------

--
-- Структура таблицы `kretov_userscourses`
--

CREATE TABLE `kretov_userscourses` (
  `user_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `kretov_userscourses`
--

INSERT INTO `kretov_userscourses` (`user_id`, `course_id`) VALUES
(4, 1),
(3, 1),
(5, 2),
(8, 2);

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `kretov_courses`
--
ALTER TABLE `kretov_courses`
  ADD PRIMARY KEY (`course_id`),
  ADD KEY `author` (`author`);

--
-- Индексы таблицы `kretov_roles`
--
ALTER TABLE `kretov_roles`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `kretov_users`
--
ALTER TABLE `kretov_users`
  ADD PRIMARY KEY (`user_id`),
  ADD KEY `role` (`role`);

--
-- Индексы таблицы `kretov_userscourses`
--
ALTER TABLE `kretov_userscourses`
  ADD KEY `user_id` (`user_id`),
  ADD KEY `course_id` (`course_id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `kretov_courses`
--
ALTER TABLE `kretov_courses`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `kretov_users`
--
ALTER TABLE `kretov_users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `kretov_courses`
--
ALTER TABLE `kretov_courses`
  ADD CONSTRAINT `kretov_courses_ibfk_1` FOREIGN KEY (`author`) REFERENCES `kretov_users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `kretov_users`
--
ALTER TABLE `kretov_users`
  ADD CONSTRAINT `kretov_users_ibfk_1` FOREIGN KEY (`role`) REFERENCES `kretov_roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `kretov_userscourses`
--
ALTER TABLE `kretov_userscourses`
  ADD CONSTRAINT `kretov_userscourses_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `kretov_users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `kretov_userscourses_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `kretov_courses` (`course_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
