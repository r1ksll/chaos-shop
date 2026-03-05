-- phpMyAdmin SQL Dump
-- version 4.7.3
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Мар 05 2026 г., 22:43
-- Версия сервера: 5.6.37
-- Версия PHP: 5.5.38

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `chaos_shop`
--

-- --------------------------------------------------------

--
-- Структура таблицы `cart_items`
--

CREATE TABLE `cart_items` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `selected_size` varchar(50) DEFAULT NULL,
  `selected_color` varchar(50) DEFAULT NULL,
  `quantity` int(11) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Структура таблицы `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description` text,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `parent_id` int(11) DEFAULT NULL,
  `order` int(11) DEFAULT '0',
  `type` varchar(50) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `is_active`, `parent_id`, `order`, `type`, `gender`, `created_at`, `updated_at`) VALUES
(1, 'Мужская одежда', 'mens-clothing', NULL, NULL, 1, NULL, 0, NULL, 'male', '2026-02-10 16:47:46', '2026-02-10 16:47:46'),
(2, 'Женская одежда', 'womens-clothing', NULL, NULL, 1, NULL, 0, NULL, 'female', '2026-02-10 16:47:46', '2026-02-10 16:47:46'),
(3, 'Мужская обувь', 'mens-shoes', NULL, NULL, 1, 1, 0, 'Обувь', 'male', '2026-02-10 16:47:46', '2026-02-10 16:47:46'),
(4, 'Мужские брюки-джинсы', 'mens-pants-jeans', NULL, NULL, 1, 1, 0, 'Брюки-джинсы', 'male', '2026-02-10 16:47:46', '2026-02-10 16:47:46'),
(5, 'Мужская верхняя одежда', 'mens-outerwear', NULL, NULL, 1, 1, 0, 'Верхняя одежда', 'male', '2026-02-10 16:47:46', '2026-02-10 16:47:46'),
(6, 'Женская обувь', 'womens-shoes', NULL, NULL, 1, 2, 0, 'Обувь', 'female', '2026-02-10 16:47:46', '2026-02-10 16:47:46'),
(7, 'Женские брюки-джинсы', 'womens-pants-jeans', NULL, NULL, 1, 2, 0, 'Брюки-джинсы', 'female', '2026-02-10 16:47:46', '2026-02-10 16:47:46'),
(8, 'Женская верхняя одежда', 'womens-outerwear', NULL, NULL, 1, 2, 0, 'Верхняя одежда', 'female', '2026-02-10 16:47:46', '2026-02-10 16:47:46');

-- --------------------------------------------------------

--
-- Структура таблицы `favorites`
--

CREATE TABLE `favorites` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Структура таблицы `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_02_10_171756_update_categories_table', 2),
(5, '2026_02_10_171757_update_products_table', 2);

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_number` varchar(50) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `payment_status` varchar(20) DEFAULT 'unpaid',
  `shipping_address` text,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `customer_name` varchar(100) DEFAULT NULL,
  `notes` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Структура таблицы `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(200) NOT NULL,
  `article` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `size` varchar(50) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Структура таблицы `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `article` varchar(50) NOT NULL,
  `name` varchar(200) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `short_description` text,
  `price` decimal(10,2) NOT NULL,
  `old_price` decimal(10,2) DEFAULT NULL,
  `sizes` text,
  `colors` text,
  `size_chart` text,
  `is_new` tinyint(1) DEFAULT '0',
  `is_popular` tinyint(1) DEFAULT '0',
  `stock` int(11) DEFAULT '0',
  `sku` varchar(255) DEFAULT NULL,
  `material` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `is_active` tinyint(1) DEFAULT '1',
  `is_featured` tinyint(1) DEFAULT '0',
  `views` int(11) DEFAULT '0',
  `sales_count` int(11) DEFAULT '0',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `images` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `products`
--

INSERT INTO `products` (`id`, `category_id`, `article`, `name`, `slug`, `description`, `short_description`, `price`, `old_price`, `sizes`, `colors`, `size_chart`, `is_new`, `is_popular`, `stock`, `sku`, `material`, `created_at`, `updated_at`, `is_active`, `is_featured`, `views`, `sales_count`, `deleted_at`, `images`) VALUES
(1, 5, 'OUTN0125A03', 'Бомбер Dad\'s Fit', NULL, 'Бомбер Dad\'s Fit — новое понятие в словаре линии Garderobe.', NULL, '49900.00', NULL, 'XS,S,M,L', 'Черный,Синий,Хаки', NULL, 1, 1, 15, NULL, NULL, '2026-02-10 16:47:46', '2026-03-05 15:22:46', 1, 0, 44, 0, NULL, 'images/product/g1.jpg'),
(2, 4, 'TRDN0225A148', 'Джинсы Regular Fit', NULL, 'Классические джинсы regular fit из премиального денима.', NULL, '26900.00', NULL, '28,30,32,34', 'Черный,Синий,Светло-синий', NULL, 0, 1, 25, NULL, NULL, '2026-02-10 16:47:46', '2026-03-05 13:53:09', 1, 0, 26, 0, NULL, 'images/product/g2.jpg'),
(3, 8, 'COAT0125A001', 'Строгое пальто мини', NULL, 'Элегантное пальто мини длины для делового стиля.', NULL, '49900.00', NULL, 'XS,S,M', 'Черный,Бежевый,Серый', NULL, 1, 0, 8, NULL, NULL, '2026-02-10 16:47:46', '2026-03-05 12:00:50', 1, 0, 9, 0, NULL, 'images/product/g4.jpg'),
(4, 6, 'SHOE0125A045', 'Кожаные ботинки', NULL, 'Стильные кожаные ботинки на осень-зиму.', NULL, '35900.00', NULL, '38,39,40,41', 'Черный,Коричневый', NULL, 0, 1, 12, NULL, NULL, '2026-02-10 16:47:46', '2026-03-05 15:22:17', 1, 0, 6, 0, NULL, 'images/product/g3.jpg'),
(5, 8, '133123133', 'Строгое пальто мини', NULL, 'Новая вариация знаковой модели  классическое строгое пальто с английским воротником в длине мини. Универсальная посадка позволяет носить изделие не только женщинам, но и мужчинам. У пальто прямой оверсайз-силуэт и смещенная застежка. Также у модели есть дополнительная пуговица, благодаря которой можно приталивать силуэт. Еще одна пуговица пришита к лацкану — так воротник фиксируется в закрытом положении для защиты от ветра. Изделие полностью обработано подкладом. Есть два кармана с клапанами.', NULL, '35000.00', NULL, 'XS,S,M,L', 'Черный,Синий,Хаки', NULL, 0, 0, 30, NULL, NULL, '2026-03-05 14:41:06', '2026-03-05 18:43:21', 1, 0, 0, 0, NULL, 'images/product/g5.jpg'),
(6, 6, '234234234234234', 'Кожаные сапоги-чулки', NULL, 'Один из любимых стайлинг-трюков  туфли, надетые поверх чулок в тон. К десятилетию модного Дома мы решили увековечить его и создали сапоги, имитирующие этот эффект. Мягкая кожа стрейч-шевро облегает ногу и подчеркивает искусственно созданный контур туфель с круглым носом. Их украшает бантик — игривый элемент бельевой фурнитуры, который неожиданно появляется в дизайне обуви.', NULL, '40000.00', NULL, '36,37,38', 'Черный', NULL, 0, 0, 30, NULL, NULL, '2026-03-05 14:47:16', '2026-03-05 14:48:01', 1, 0, 1, 0, NULL, 'images/product/g6.jpg'),
(7, 6, '77777777', 'Ботильоны-трубы', NULL, 'Демисезонные ботильоны-трубы выполнены из натуральной кожи наппа. Этот материал отличают мягкость, пластичность, но вместе с тем — прочность и долговечность. Подошва модели более плотная, выполнена из кожи черного цвета. Каблук высотой 8 см — золотой стандарт он устойчивый и обеспечивает комфортный взъем. Широкое голенище позволяет заправить в сапоги даже самые просторные брюки. Такой силуэт визуально вытягивает ноги, особенно в сочетании с леггинсами. Температурный режим — от +15°C до 5°C, с теплым носком — от 5°C до 0°C.', NULL, '50000.00', NULL, '36,37,38', 'Черный,Синий,Хаки', NULL, 0, 0, 50, NULL, NULL, '2026-03-05 14:54:59', '2026-03-05 18:55:20', 1, 0, 0, 0, NULL, 'images/product/g7.jpg'),
(8, 7, '88888888', 'Брюки со складками', NULL, 'Новая версия широких брюк-бананов, давно ставших классикой модного Дома. Брюки сохранили характерный силуэт: они заужены книзу, но стали более объемными. У изделия есть два кармана, спрятанных в объеме боковых складок. Брюки застегиваются на молнию и брючный крючок.', NULL, '20000.00', NULL, 'XS,S,M,L', 'Черный,Синий,Хаки', NULL, 0, 0, 30, NULL, NULL, '2026-03-05 14:57:27', '2026-03-05 18:57:46', 1, 0, 0, 0, NULL, 'images/product/g8.jpg'),
(9, 8, '9999999999', 'Пиджак-пальто плоского кроя', NULL, 'Если посмотреть на пальто в анфас, оно напомнит бумажную одежду для кукол. Мы назвали такой эффект плоским кроем: он достигается посредством оверсайз-посадки, скрывающей изгибы тела, и прямого угла широкого плеча. По бокам изделия вшиты шнурки, которые можно затягивать, чтобы пальто обрело объем, а силуэт перешел в разряд приталенных. Модель выполнена из итальянской костюмной ткани, которая хорошо держит форму и не мнется.', NULL, '40000.00', NULL, 'XS,S,M,L', 'Черный', NULL, 0, 0, 40, NULL, NULL, '2026-03-05 14:59:44', '2026-03-05 19:00:09', 1, 0, 0, 0, NULL, 'images/product/g9.jpg'),
(10, 8, '10', 'Строгое пальто мини', NULL, 'Новая вариация знаковой модели  классическое строгое пальто с английским воротником в длине мини. Универсальная посадка позволяет носить изделие не только женщинам, но и мужчинам. У пальто прямой оверсайз-силуэт и смещенная застежка. Также у модели есть дополнительная пуговица, благодаря которой можно приталивать силуэт. Еще одна пуговица пришита к лацкану — так воротник фиксируется в закрытом положении для защиты от ветра. Изделие полностью обработано подкладом. Есть два кармана с клапанами.', NULL, '40000.00', NULL, 'XS,S,M,L', 'Черный,Синий,Хаки', NULL, 0, 0, 90, NULL, NULL, '2026-03-05 15:01:58', '2026-03-05 15:01:58', 1, 0, 0, 0, NULL, NULL),
(11, 8, '11', 'Меховое пальто D-силуэта', NULL, 'Среди бестселлеров модного Дома встречаются изделия, получившие название за сходство с какой-либо буквой. Силуэт этого пальто в профиль напоминает вид латинской буквы D: его форма слегка заужена снизу, тем самым подчеркивая скругленность спинки. Рукава и контур плеч продолжают идею силуэта — они повторяют естественные изгибы тела. Есть и другие особенности кроя: например, к изнанке можно пристегнуть съемные подплечники, чтобы усилить покатую структуру плеч. В качестве застежки — шубные крючки.', NULL, '30000.00', NULL, 'XS,S,M,L', 'Черный,Синий,Хаки', NULL, 0, 0, 50, NULL, NULL, '2026-03-05 15:03:15', '2026-03-05 19:03:33', 1, 0, 0, 0, NULL, 'images/product/g11.jpg'),
(12, 4, '12', 'Прямые трикотажные брюки', NULL, 'У этих брюк свободная универсальная посадка: они рассчитаны как на женскую, так и на мужскую фигуру. Их длину можно регулировать — для этого низ брючин обработан резинкой со стоппером. Есть два глубоких кармана. Пояс на широкой эластичной резинке, а для дополнительной фиксации посадки предусмотрен шнурок, который завязывается с внутренней стороны.', NULL, '2000.00', NULL, 'XS,S,M,L', 'Черный', NULL, 0, 0, 30, NULL, NULL, '2026-03-05 15:26:09', '2026-03-05 19:26:28', 1, 0, 0, 0, NULL, 'images/product/g12.jpg'),
(13, 5, '13', 'Шуба-бомбер', NULL, 'Укороченная шуба прямого силуэта. От куртки-бомбера из линии Garderobe ей достался характерный элемент — рубашечный воротник. Изделие выполнено из гладкого и блестящего экомеха с винтажным характером, внутренняя сторона шубы полностью обработана подкладкой из искусственного шелка. Для создания минималистичного облика вещи мы использовали застежку на крючки в цвет материала. Рекомендуемый температурный режим — от 0°C до −10°C, с теплым свитером — до −15°C.', NULL, '40000.00', NULL, 'XS,S,M,L', 'Черный,Синий,Хаки', NULL, 0, 0, 80, NULL, NULL, '2026-03-05 15:28:07', '2026-03-05 19:28:27', 1, 0, 0, 0, NULL, 'images/product/g13.jpg'),
(14, 4, '14', 'Брюки со складками', NULL, 'Новая версия широких брюк-бананов, давно ставших классикой модного Дома. Брюки сохранили характерный силуэт: они заужены книзу, но стали более объемными. У изделия есть два кармана, спрятанных в объеме боковых складок. Брюки застегиваются на молнию и брючный крючок.', NULL, '30000.00', NULL, 'XS,S,M,L', 'Черный,Синий,Хаки', NULL, 0, 0, 80, NULL, NULL, '2026-03-05 15:30:46', '2026-03-05 19:31:08', 1, 0, 0, 0, NULL, 'images/product/g14.jpg'),
(15, 4, '15', 'Юбка-кюлоты', NULL, 'За счет конструкции складок и свободного силуэта эти брюки можно ошибочно принять за юбку. Пояс посажен на корсажную ленту, на случай дополнительной фиксации посадки предусмотрены шлевки для ремня. У брюк есть два функциональных кармана и один карман-обманка. Застегиваются на петлю-пуговицу и брючные крючки.', NULL, '20000.00', NULL, 'XS,S,M,L', 'Черный,Синий,Хаки', NULL, 0, 0, 70, NULL, NULL, '2026-03-05 15:33:29', '2026-03-05 19:33:46', 1, 0, 0, 0, NULL, 'images/product/g15.jpg'),
(16, 4, '16', 'Классические брюки в полоску', NULL, 'Строгие костюмные брюки в интерпретации. У них универсальная посадка, прямой крой, пояс со шлевками, обработанный корсажной лентой, неразглаживаемые стрелки, застежка на молнию и крючок, два функциональных кармана спереди и один сзади. Брюки выполнены из костюмной полушерсти в тонкую полоску.', NULL, '20000.00', NULL, 'XS,S,M,L', 'Черный', NULL, 0, 0, 60, NULL, NULL, '2026-03-05 15:35:36', '2026-03-05 19:35:58', 1, 0, 0, 0, NULL, 'images/product/g16.jpg'),
(17, 5, '17', 'Пиджак Dropped Shoulder', NULL, 'В ходе экспериментов над формой пиджака его плечи были разведены в стороны настолько сильно, что в какой-то момент потеряли привычные очертания. Так появился дизайн-прием Dropped Shoulders: с английского словосочетание переводится как «упавшие плечи». Пиджак застегивается на пуговицы и внутри обработан подкладом. Есть два функциональных боковых кармана и один нагрудный, который по канонам портновского мастерства застрочен.', NULL, '45000.00', NULL, 'XS,S,M,L', 'Черный', NULL, 0, 0, 20, NULL, NULL, '2026-03-05 15:37:36', '2026-03-05 19:37:56', 1, 0, 0, 0, NULL, 'images/product/g17.jpg'),
(18, 5, '18', 'Твидовый карго-жакет', NULL, 'Одна из самых узнаваемых моделей модного Дома. Классический твидовый жакет будто решительно увеличили в размере, отчего из-под нижнего борта и рукавов высвободилась необработанная сатиновая подкладка. Открытые срезы соседствуют со сложной отделкой швов, которая выполняется вручную. У изделия есть две пары накладных функциональных карманов. Застегивается на крупные кнопки.', NULL, '50000.00', NULL, 'XS,S,M,L', 'Черный', NULL, 0, 0, 30, NULL, NULL, '2026-03-05 15:39:28', '2026-03-05 19:39:44', 1, 0, 0, 0, NULL, 'images/product/g18.jpg');

-- --------------------------------------------------------

--
-- Структура таблицы `product_images`
--

CREATE TABLE `product_images` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `image_path` varchar(500) NOT NULL,
  `is_main` tinyint(1) DEFAULT '0',
  `order_num` int(11) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image_path`, `is_main`, `order_num`, `created_at`, `updated_at`) VALUES
(1, 1, 'images/product/g1.jpg', 1, 1, '2026-02-10 16:47:46', '2026-02-10 20:16:04'),
(2, 1, 'products/bomber-2.jpg', 0, 2, '2026-02-10 16:47:46', '2026-02-10 16:47:46'),
(3, 2, 'images/product/g2.jpg', 1, 1, '2026-02-10 16:47:46', '2026-02-10 20:19:07'),
(4, 3, 'images/product/g4.jpg', 1, 1, '2026-02-10 16:47:46', '2026-02-10 20:29:45'),
(5, 4, 'images/product/g3.jpg', 1, 1, '2026-02-10 16:47:46', '2026-02-10 20:20:45'),
(6, 5, 'images/product/g5.jpg', 1, 0, '2026-03-05 14:41:06', '2026-03-05 18:44:16'),
(7, 6, 'images/product/g6.jpg', 1, 0, '2026-03-05 18:50:44', '2026-03-05 18:51:47'),
(8, 7, 'images/product/g7.jpg', 1, 0, '2026-03-05 14:54:59', '2026-03-05 18:55:34'),
(9, 8, 'images/product/g8.jpg', 1, 0, '2026-03-05 14:57:27', '2026-03-05 18:57:57'),
(10, 9, 'images/product/g9.jpg', 1, 0, '2026-03-05 14:59:44', '2026-03-05 19:00:23'),
(11, 10, 'images/product/g10.jpg', 1, 0, '2026-03-05 15:01:58', '2026-03-05 19:04:00'),
(12, 11, 'images/product/g11.jpg', 1, 0, '2026-03-05 15:03:15', '2026-03-05 19:03:46'),
(13, 12, 'images/product/g12.jpg', 1, 0, '2026-03-05 15:26:09', '2026-03-05 19:26:37'),
(14, 13, 'images/product/g13.jpg', 1, 0, '2026-03-05 15:28:07', '2026-03-05 19:28:36'),
(15, 14, 'images/product/g14.jpg', 1, 0, '2026-03-05 15:30:46', '2026-03-05 19:31:16'),
(16, 15, 'images/product/g15.jpg', 1, 0, '2026-03-05 15:33:29', '2026-03-05 19:34:00'),
(17, 16, 'images/product/g16.jpg', 1, 0, '2026-03-05 15:35:36', '2026-03-05 19:36:05'),
(18, 17, 'images/product/g17.jpg', 1, 0, '2026-03-05 15:37:36', '2026-03-05 19:38:03'),
(19, 18, 'images/product/g18.jpg', 1, 0, '2026-03-05 15:39:28', '2026-03-05 19:39:56');

-- --------------------------------------------------------

--
-- Структура таблицы `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('LnDYUGVUoMXcZNxiMJTf4ndvpR8Hlw4TqcAUsQtT', 9, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 YaBrowser/25.12.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiODhxeUZYQWVjeXgxeFBDWHoya1hNWTFzaVIxOWFmWkRHemhIekNUdyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6OTt9', 1772739631);

-- --------------------------------------------------------

--
-- Структура таблицы `sliders`
--

CREATE TABLE `sliders` (
  `id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subtitle` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_path` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `link` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `button_text` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order` int(11) DEFAULT '0',
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `sliders`
--

INSERT INTO `sliders` (`id`, `title`, `subtitle`, `image_path`, `link`, `button_text`, `order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'New in Stock', 'Новая коллекция', 'images/slider/s1.jpg', '/shop', 'Смотреть', 1, 1, '2026-02-10 19:26:27', '2026-02-10 19:26:27'),
(2, 'Garderobe Fall Winter 25/26', 'Коллекция осень-зима', 'images/slider/s2.jpg', '/category/mens-clothing', 'Купить', 2, 1, '2026-02-10 19:26:27', '2026-02-10 19:26:27'),
(3, 'Special Offer', 'Скидки до 50%', 'images/slider/s3.webp', '/shop', 'В каталог', 3, 1, '2026-02-10 19:26:27', '2026-02-10 19:49:04');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT '0',
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `is_admin`, `password`, `phone`, `first_name`, `last_name`, `birth_date`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@chaos.com', 1, '$2y$12$UiFhfGWfRIrlf0siBmz5juUv5rOHNnoUlpO1otO25lAjJ1mawEm82', '+7 (977) 777-77-77', 'admin', 'admin', '2026-02-25', '2026-03-05 12:56:22', '2026-03-05 17:11:58'),
(9, 'r1ksll', 'vivghh@mail.ru', 0, '$2y$12$JNR3fo7/kn./HgyABdAZZ.6jIuhG5ql/oP0Bu.jpj7WBEbeNYk/1C', '+7 (982) 121-36-16', 'Камиль', 'Канделов', '2026-03-03', '2026-03-05 13:46:28', '2026-03-05 13:46:28');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Индексы таблицы `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Индексы таблицы `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_favorite` (`user_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Индексы таблицы `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Индексы таблицы `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `article` (`article`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `category_id` (`category_id`);

--
-- Индексы таблицы `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Индексы таблицы `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Индексы таблицы `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
--
-- AUTO_INCREMENT для таблицы `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
--
-- AUTO_INCREMENT для таблицы `favorites`
--
ALTER TABLE `favorites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
--
-- AUTO_INCREMENT для таблицы `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
--
-- AUTO_INCREMENT для таблицы `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT для таблицы `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT для таблицы `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;
--
-- AUTO_INCREMENT для таблицы `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;
--
-- AUTO_INCREMENT для таблицы `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `favorites_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `favorites_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
