-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Хост: MySQL-8.0
-- Время создания: Ноя 18 2025 г., 07:47
-- Версия сервера: 8.0.41
-- Версия PHP: 8.2.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `web8-12-11-2025`
--

-- --------------------------------------------------------

--
-- Структура таблицы `isHeating`
--

CREATE TABLE `isHeating` (
  `id` int NOT NULL,
  `title` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `isHeating`
--

INSERT INTO `isHeating` (`id`, `title`) VALUES
(1, 'Присутствует'),
(2, 'Отсутствует');

-- --------------------------------------------------------

--
-- Структура таблицы `isWater`
--

CREATE TABLE `isWater` (
  `id` int NOT NULL,
  `title` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `isWater`
--

INSERT INTO `isWater` (`id`, `title`) VALUES
(1, 'Присутствует'),
(2, 'Отсутствует');

-- --------------------------------------------------------

--
-- Структура таблицы `placement`
--

CREATE TABLE `placement` (
  `id` int NOT NULL,
  `count_animal` int NOT NULL,
  `type_animal_id` int NOT NULL,
  `room_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `placement`
--

INSERT INTO `placement` (`id`, `count_animal`, `type_animal_id`, `room_id`) VALUES
(1, 12, 2, 3),
(2, 23, 1, 4),
(3, 23, 1, 4),
(4, 10, 1, 5),
(5, 4, 2, 5),
(6, 12, 5, 3),
(7, 1, 7, 4),
(8, 2, 6, 5);

-- --------------------------------------------------------

--
-- Структура таблицы `room`
--

CREATE TABLE `room` (
  `id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `number` int NOT NULL,
  `isWater` int NOT NULL,
  `isHeating` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `room`
--

INSERT INTO `room` (`id`, `title`, `number`, `isWater`, `isHeating`) VALUES
(3, 'Пастбище', 2, 2, 2),
(4, 'Клетка', 3, 1, 1),
(5, 'приматы', 12, 1, 2);

-- --------------------------------------------------------

--
-- Структура таблицы `type_animal`
--

CREATE TABLE `type_animal` (
  `id` int NOT NULL,
  `food_per_day` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `family` varchar(2552) NOT NULL,
  `consituent` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `type_animal`
--

INSERT INTO `type_animal` (`id`, `food_per_day`, `title`, `family`, `consituent`) VALUES
(1, 13, 'Обезьяна', 'Приматы', 'Весь мир'),
(2, 132, 'Бегемот', 'карликовый гиппопотам', 'Африка'),
(4, 2, 'в', 'в', 'в'),
(5, 12, 'новый гиппопотам', 'карликовый гиппопотам', 'Африка'),
(6, 13, 'Бульдог', 'псовые', 'Европа-Азия'),
(7, 2, 'волк', 'псовые', 'весь мир');

-- --------------------------------------------------------

--
-- Структура таблицы `user`
--

CREATE TABLE `user` (
  `id` int NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` text NOT NULL,
  `password` varchar(255) NOT NULL,
  `login` varchar(255) NOT NULL,
  `authKey` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `phone` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `user`
--

INSERT INTO `user` (`id`, `username`, `email`, `password`, `login`, `authKey`, `phone`) VALUES
(1, '1111', '1111@1.ri', '$2y$13$S1XCRNy4yuTxHZuS2RnIZeFMTQjVB3zOyDxZg9vpt68qVOyH4Y1bK', '1111', 'ToaaMVBVizWv1f8vKaE1dJ5AILAIlJVM', '1111');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `isHeating`
--
ALTER TABLE `isHeating`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `isWater`
--
ALTER TABLE `isWater`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `placement`
--
ALTER TABLE `placement`
  ADD PRIMARY KEY (`id`),
  ADD KEY `room_id` (`room_id`),
  ADD KEY `type_animal_id` (`type_animal_id`);

--
-- Индексы таблицы `room`
--
ALTER TABLE `room`
  ADD PRIMARY KEY (`id`),
  ADD KEY `isHeating` (`isHeating`),
  ADD KEY `isWater` (`isWater`);

--
-- Индексы таблицы `type_animal`
--
ALTER TABLE `type_animal`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `isHeating`
--
ALTER TABLE `isHeating`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `isWater`
--
ALTER TABLE `isWater`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `placement`
--
ALTER TABLE `placement`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT для таблицы `room`
--
ALTER TABLE `room`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `type_animal`
--
ALTER TABLE `type_animal`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `user`
--
ALTER TABLE `user`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `placement`
--
ALTER TABLE `placement`
  ADD CONSTRAINT `placement_ibfk_1` FOREIGN KEY (`room_id`) REFERENCES `room` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `placement_ibfk_2` FOREIGN KEY (`type_animal_id`) REFERENCES `type_animal` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `room`
--
ALTER TABLE `room`
  ADD CONSTRAINT `room_ibfk_1` FOREIGN KEY (`isHeating`) REFERENCES `isHeating` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `room_ibfk_2` FOREIGN KEY (`isWater`) REFERENCES `isWater` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
