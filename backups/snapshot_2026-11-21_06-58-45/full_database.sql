-- Sosnin_log FULL SYSTEM SNAPSHOT
-- Date: 2026-11-21 06:58:45

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `activity_logs`;
CREATE TABLE `activity_logs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned DEFAULT NULL,
  `username` varchar(50) NOT NULL DEFAULT 'Гость',
  `action` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=76 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Журнал аудита действий';

INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('1', NULL, 'guest', 'Ошибка входа', 'Неверные данные для пользователя: anal123 (попытка 1 из 3)', '::1', '2026-10-14 10:26:35');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('2', NULL, 'guest', 'Ошибка входа', 'Неверные данные для пользователя: anal123 (попытка 2 из 3)', '::1', '2026-10-14 10:26:39');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('3', NULL, 'guest', 'Блокировка аккаунта', 'Пользователь anal123 заблокирован из-за 3 неверных попыток', '::1', '2026-10-14 10:26:42');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('4', '3', 'moderator1', 'Успешный вход', 'Пользователь moderator1 вошел в систему', '::1', '2026-10-14 10:27:07');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('5', '3', 'moderator1', 'Успешный вход', 'Пользователь moderator1 вошел в систему', '::1', '2026-11-10 20:21:12');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('6', '3', 'moderator1', 'Успешный вход', 'Пользователь moderator1 вошел в систему', '::1', '2026-11-10 20:44:08');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('7', NULL, 'guest', 'Ошибка входа', 'Неверные данные для пользователя: user1 (попытка 1 из 3)', '::1', '2026-11-10 20:50:46');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('8', '4', 'admin1', 'Успешный вход', 'Пользователь admin1 вошел в систему', '::1', '2026-11-10 20:50:50');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('9', '3', 'moderator1', 'Запуск Selenium тестов', 'Результат: код 1', '::1', '2026-11-10 20:56:19');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('10', '3', 'moderator1', 'Запуск Selenium тестов', 'Код возврата: 1', '::1', '2026-11-10 21:06:16');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('11', '3', 'moderator1', 'Запуск Selenium тестов', 'Код завершения: 1', '::1', '2026-11-10 21:14:09');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('12', NULL, 'guest', 'Ошибка входа', 'Неверные данные для пользователя: user1 (попытка 2 из 3)', '::1', '2026-11-10 21:15:32');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('13', '4', 'admin1', 'Успешный вход', 'Пользователь admin1 вошел в систему', '::1', '2026-11-10 21:15:36');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('14', '3', 'moderator1', 'Запуск Selenium тестов', 'Код завершения: 1', '::1', '2026-11-10 21:15:41');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('15', NULL, 'guest', 'Блокировка аккаунта', 'Пользователь user1 заблокирован из-за 3 неверных попыток', '::1', '2026-11-10 21:22:36');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('16', '4', 'admin1', 'Успешный вход', 'Пользователь admin1 вошел в систему', '::1', '2026-11-10 21:22:39');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('17', '7', 'admin2', 'Успешный вход', 'Пользователь admin2 вошел в систему', '::1', '2026-11-10 21:22:43');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('18', NULL, 'guest', 'Ошибка входа', 'Неверные данные для пользователя: moderator1 (попытка 1 из 3)', '::1', '2026-11-10 21:22:47');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('19', NULL, 'guest', 'Попытка входа заблокированного', 'Пользователь user1 пытался войти в систему', '::1', '2026-11-10 21:22:58');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('20', '6', 'user2', 'Успешный вход', 'Пользователь user2 вошел в систему', '::1', '2026-11-10 21:23:10');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('21', '3', 'moderator1', 'Запуск Selenium тестов', 'Результат: код 1', '::1', '2026-11-10 21:23:23');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('22', '3', 'moderator1', 'Новый пост в ленте', 'Пользователь moderator1 опубликовал запись', '::1', '2026-11-10 22:00:16');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('23', NULL, 'guest', 'Попытка входа заблокированного', 'Пользователь user1 пытался войти в систему', '::1', '2026-11-10 22:00:31');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('24', NULL, 'guest', 'Ошибка входа', 'Неверные данные для пользователя: admin1 (попытка 1 из 3)', '::1', '2026-11-10 22:00:51');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('25', NULL, 'guest', 'Ошибка входа', 'Неверные данные для пользователя: admin1 (попытка 2 из 3)', '::1', '2026-11-10 22:01:01');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('26', '4', 'admin1', 'Успешный вход', 'Пользователь admin1 вошел в систему', '::1', '2026-11-10 22:01:12');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('27', NULL, 'guest', 'Ошибка входа', 'Неверные данные для пользователя: moderator1 (попытка 2 из 3)', '::1', '2026-11-10 23:35:53');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('28', NULL, 'guest', 'Блокировка аккаунта', 'Пользователь moderator1 заблокирован из-за 3 неверных попыток', '::1', '2026-11-10 23:36:00');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('29', '4', 'admin1', 'Успешный вход', 'Пользователь admin1 вошел в систему', '::1', '2026-11-10 23:36:38');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('30', '4', 'admin1', 'Новый комментарий в ленте', 'Пользователь admin1 ответил на пост #1', '::1', '2026-11-10 23:37:03');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('31', NULL, 'guest', 'Ошибка входа', 'Неверные данные для пользователя: user1 (попытка 1 из 3)', '::1', '2026-11-10 23:37:41');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('32', '1', 'user1', 'Успешный вход', 'Пользователь user1 вошел в систему', '::1', '2026-11-10 23:37:51');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('33', '1', 'user1', 'Успешный вход', 'Пользователь user1 вошел в систему', '::1', '2026-11-10 23:51:40');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('34', '1', 'user1', 'Новый пост в ленте', 'Пользователь user1 опубликовал запись', '::1', '2026-11-10 23:52:26');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('35', '1', 'user1', 'Успешный вход', 'Пользователь user1 вошел в систему', '::1', '2026-11-11 00:01:32');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('36', '1', 'user1', 'Новый комментарий в ленте', 'Пользователь user1 ответил на пост #1', '::1', '2026-11-11 00:22:44');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('37', '1', 'user1', 'Новый пост в ленте', 'Пользователь user1 опубликовал запись', '::1', '2026-11-11 00:24:58');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('38', '1', 'user1', 'Обновление профиля', 'Пользователь user1 обновил личные данные и стену', '::1', '2026-11-11 00:25:14');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('39', '1', 'user1', 'Обновление профиля', 'Пользователь user1 обновил личные данные и стену', '::1', '2026-11-11 00:25:27');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('40', '3', 'moderator1', 'Успешный вход', 'Пользователь moderator1 вошел в систему', '::1', '2026-11-11 00:31:39');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('41', '9', 'anal123', 'Успешный вход', 'Пользователь anal123 вошел в систему', '::1', '2026-11-11 00:35:19');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('42', '9', 'anal123', 'Новый комментарий в ленте', 'Пользователь anal123 ответил на пост #3', '::1', '2026-11-11 00:35:32');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('43', '9', 'anal123', 'Новый комментарий в ленте', 'Пользователь anal123 ответил на пост #3', '::1', '2026-11-11 00:35:42');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('44', NULL, 'guest', 'Ошибка входа', 'Неверные данные для пользователя: user1 (попытка 1 из 3)', '::1', '2026-11-11 00:36:03');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('45', '1', 'user1', 'Успешный вход', 'Пользователь user1 вошел в систему', '::1', '2026-11-11 00:36:12');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('46', '1', 'user1', 'Новый комментарий в ленте', 'Пользователь user1 ответил на пост #3', '::1', '2026-11-11 00:36:23');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('47', '1', 'user1', 'Новый комментарий в ленте', 'Пользователь user1 ответил на пост #3', '::1', '2026-11-11 00:36:25');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('48', '1', 'user1', 'Новый комментарий в ленте', 'Пользователь user1 ответил на пост #3', '::1', '2026-11-11 00:36:27');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('49', '3', 'moderator1', 'Успешный вход', 'Пользователь moderator1 вошел в систему', '::1', '2026-11-11 09:52:51');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('50', '3', 'moderator1', 'Экспорт данных', 'Пользователь moderator1 экспортировал таблицу users в CSV', '::1', '2026-11-11 10:09:30');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('51', '3', 'moderator1', 'Экспорт данных', 'Пользователь moderator1 экспортировал таблицу feed_likes в CSV', '::1', '2026-11-11 10:09:51');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('52', '3', 'moderator1', 'Экспорт таблицы', 'Пользователь moderator1 экспортировал таблицу feed_comments в CSV', '::1', '2026-11-11 10:13:45');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('53', '3', 'moderator1', 'Экспорт всей БД', 'Пользователь moderator1 выгрузил полный дамп базы данных (.sql)', '::1', '2026-11-11 10:15:11');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('54', '3', 'moderator1', 'Брендинг сайта', 'Модератор moderator1 изменил логотип/название проекта на «Sosnin_log»', '::1', '2026-11-11 10:34:58');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('55', '3', 'moderator1', 'Брендинг сайта', 'Модератор moderator1 изменил логотип/название проекта на «Sosnin_log»', '::1', '2026-11-11 10:35:05');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('56', '3', 'moderator1', 'Успешный вход', 'Пользователь moderator1 вошел в систему', '::1', '2026-11-20 08:11:00');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('57', '3', 'moderator1', 'Успешный вход', 'Пользователь moderator1 вошел в систему', '::1', '2026-11-20 13:07:32');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('58', '3', 'moderator1', 'Вход в систему', 'Пользователь moderator1 вошел в систему', '::1', '2026-11-20 13:35:36');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('59', '3', 'moderator1', 'Вход в систему', 'Пользователь moderator1 вошел в систему', '::1', '2026-11-20 13:36:02');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('60', '3', 'moderator1', 'Вход в систему', 'Пользователь moderator1 вошел в систему', '::1', '2026-11-20 13:37:55');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('61', '3', 'moderator1', 'Вход в систему', 'Пользователь moderator1 вошел в систему', '::1', '2026-11-20 13:42:30');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('62', '3', 'moderator1', 'Вход в систему', 'Пользователь moderator1 вошел в систему', '::1', '2026-11-20 13:45:07');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('63', '3', 'moderator1', 'Вход в систему', 'Пользователь moderator1 вошел в систему', '::1', '2026-11-20 13:51:09');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('64', '3', 'moderator1', 'Вход в систему', 'Пользователь moderator1 вошел в систему', '::1', '2026-11-20 13:57:09');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('65', '1', 'user1', 'Вход в систему', 'Пользователь user1 вошел в систему', '::1', '2026-11-20 14:00:31');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('66', '1', 'user1', 'Вход в систему', 'Пользователь user1 вошел в систему', '::1', '2026-11-20 14:01:01');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('67', '3', 'moderator1', 'Вход в систему', 'Пользователь moderator1 вошел в систему', '::1', '2026-11-20 22:04:37');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('68', '3', 'moderator1', 'Вход в систему', 'Пользователь moderator1 вошел в систему', '::1', '2026-11-20 22:05:19');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('69', '3', 'moderator1', 'Вход в систему', 'Пользователь moderator1 вошел в систему', '::1', '2026-11-21 12:46:20');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('70', '3', 'moderator1', 'Снимок системы', 'Модератор moderator1 создал полный бекап в backups/snapshot_2026-11-21_06-46-54', '::1', '2026-11-21 12:46:54');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('71', '3', 'moderator1', 'Снимок системы', 'Модератор moderator1 создал полный бекап в backups/snapshot_2026-11-21_06-46-58', '::1', '2026-11-21 12:46:59');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('72', '1', 'user1', 'Вход в систему', 'Пользователь user1 вошел в систему', '::1', '2026-11-21 12:47:52');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('73', '3', 'moderator1', 'Вход в систему', 'Пользователь moderator1 вошел в систему', '::1', '2026-11-21 12:51:17');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('74', '3', 'moderator1', 'Удаление снимка', 'Модератор moderator1 удалил резервную копию snapshot_2026-11-21_06-46-58', '::1', '2026-11-21 12:58:42');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `created_at`) VALUES ('75', '3', 'moderator1', 'Удаление снимка', 'Модератор moderator1 удалил резервную копию snapshot_2026-11-21_06-46-54', '::1', '2026-11-21 12:58:44');

DROP TABLE IF EXISTS `feed_comments`;
CREATE TABLE `feed_comments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `post_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `comment_text` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `post_id` (`post_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `feed_comments` (`id`, `post_id`, `user_id`, `comment_text`, `created_at`) VALUES ('1', '1', '4', 'pisa', '2026-11-10 23:37:03');
INSERT INTO `feed_comments` (`id`, `post_id`, `user_id`, `comment_text`, `created_at`) VALUES ('2', '1', '1', 'ура апдейт', '2026-11-11 00:22:44');
INSERT INTO `feed_comments` (`id`, `post_id`, `user_id`, `comment_text`, `created_at`) VALUES ('3', '3', '9', 'фуууууу', '2026-11-11 00:35:32');
INSERT INTO `feed_comments` (`id`, `post_id`, `user_id`, `comment_text`, `created_at`) VALUES ('4', '3', '9', 'лох', '2026-11-11 00:35:42');
INSERT INTO `feed_comments` (`id`, `post_id`, `user_id`, `comment_text`, `created_at`) VALUES ('5', '3', '1', 'ээээ ты что такое', '2026-11-11 00:36:23');
INSERT INTO `feed_comments` (`id`, `post_id`, `user_id`, `comment_text`, `created_at`) VALUES ('6', '3', '1', 'горов\\аовы\\оа\\ыв', '2026-11-11 00:36:25');
INSERT INTO `feed_comments` (`id`, `post_id`, `user_id`, `comment_text`, `created_at`) VALUES ('7', '3', '1', 'ыыыы', '2026-11-11 00:36:27');

DROP TABLE IF EXISTS `feed_likes`;
CREATE TABLE `feed_likes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `post_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_post_user` (`post_id`,`user_id`),
  KEY `post_id` (`post_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `feed_likes` (`id`, `post_id`, `user_id`, `created_at`) VALUES ('1', '1', '4', '2026-11-10 23:36:57');
INSERT INTO `feed_likes` (`id`, `post_id`, `user_id`, `created_at`) VALUES ('2', '1', '1', '2026-11-11 00:22:34');
INSERT INTO `feed_likes` (`id`, `post_id`, `user_id`, `created_at`) VALUES ('3', '1', '3', '2026-11-11 00:32:10');

DROP TABLE IF EXISTS `feed_posts`;
CREATE TABLE `feed_posts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `likes_count` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `feed_posts` (`id`, `user_id`, `content`, `image_url`, `likes_count`, `created_at`) VALUES ('1', '3', 'biba', NULL, '3', '2026-11-10 22:00:16');
INSERT INTO `feed_posts` (`id`, `user_id`, `content`, `image_url`, `likes_count`, `created_at`) VALUES ('2', '1', 'это что лента', NULL, '0', '2026-11-10 23:52:26');
INSERT INTO `feed_posts` (`id`, `user_id`, `content`, `image_url`, `likes_count`, `created_at`) VALUES ('3', '1', 'ура\r\nроблокс', NULL, '0', '2026-11-11 00:24:58');

DROP TABLE IF EXISTS `friends`;
CREATE TABLE `friends` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `friend_id` int(11) NOT NULL,
  `status` enum('pending','accepted') NOT NULL DEFAULT 'pending',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_friendship` (`user_id`,`friend_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `friends` (`id`, `user_id`, `friend_id`, `status`, `created_at`) VALUES ('1', '3', '9', 'pending', '2026-11-20 13:17:17');

DROP TABLE IF EXISTS `games_catalog`;
CREATE TABLE `games_catalog` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `slug` varchar(64) NOT NULL,
  `title` varchar(150) NOT NULL,
  `category` varchar(50) NOT NULL DEFAULT 'Аркады',
  `description` text DEFAULT NULL,
  `icon` varchar(255) NOT NULL DEFAULT '?',
  `cover_url` varchar(255) DEFAULT NULL,
  `author` varchar(100) NOT NULL DEFAULT 'Sosnin Hub',
  `plays_count` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `games_catalog` (`id`, `slug`, `title`, `category`, `description`, `icon`, `cover_url`, `author`, `plays_count`, `created_at`) VALUES ('1', 'snake', 'Ретро-Змейка', 'Аркады', 'Классическая змейка с ускорением и сбором яблок.', '🐍', NULL, 'Sosnin Hub', '0', '2026-11-11 09:55:33');
INSERT INTO `games_catalog` (`id`, `slug`, `title`, `category`, `description`, `icon`, `cover_url`, `author`, `plays_count`, `created_at`) VALUES ('2', 'rhythm', 'Ритм-Аркада (CyberBeat)', 'Музыкальные', 'Ловите падающие неоновые ноты в такт клавишами D-F-J-K.', '🎵', NULL, 'Sosnin Hub', '0', '2026-11-11 09:55:33');
INSERT INTO `games_catalog` (`id`, `slug`, `title`, `category`, `description`, `icon`, `cover_url`, `author`, `plays_count`, `created_at`) VALUES ('3', 'tower_defense', 'Оборона Базы (Turret TD)', 'Стратегии', 'Стройте защитные башни, отбивайте волны врагов и прокачивайте турели.', '🏰', NULL, 'Sosnin Hub', '0', '2026-11-11 09:55:33');

DROP TABLE IF EXISTS `messages`;
CREATE TABLE `messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `message_text` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `sender_id` (`sender_id`),
  KEY `receiver_id` (`receiver_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `message_text`, `is_read`, `created_at`) VALUES ('1', '3', '1', 'ты негр\\', '1', '2026-11-20 14:00:07');
INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `message_text`, `is_read`, `created_at`) VALUES ('2', '3', '1', 'ты негр', '1', '2026-11-20 14:00:12');
INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `message_text`, `is_read`, `created_at`) VALUES ('3', '3', '1', 'olo', '1', '2026-11-20 22:04:47');
INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `message_text`, `is_read`, `created_at`) VALUES ('4', '3', '1', 'fkj', '1', '2026-11-20 22:04:49');
INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `message_text`, `is_read`, `created_at`) VALUES ('5', '3', '1', 'ало', '1', '2026-11-20 22:04:51');
INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `message_text`, `is_read`, `created_at`) VALUES ('6', '3', '1', 'о', '1', '2026-11-21 12:47:37');
INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `message_text`, `is_read`, `created_at`) VALUES ('7', '1', '3', 'ввава', '1', '2026-11-21 12:50:54');
INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `message_text`, `is_read`, `created_at`) VALUES ('8', '3', '1', 'ehf', '0', '2026-11-21 12:51:22');

DROP TABLE IF EXISTS `notices`;
CREATE TABLE `notices` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `type` enum('info','warning','danger') NOT NULL DEFAULT 'info',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `author_id` int(10) unsigned NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Объявления на доске';


DROP TABLE IF EXISTS `site_settings`;
CREATE TABLE `site_settings` (
  `setting_key` varchar(50) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `site_settings` (`setting_key`, `setting_value`, `updated_at`) VALUES ('site_font_size', '18', '2026-11-20 13:57:37');
INSERT INTO `site_settings` (`setting_key`, `setting_value`, `updated_at`) VALUES ('site_icon', '⚡', '2026-11-20 13:57:52');
INSERT INTO `site_settings` (`setting_key`, `setting_value`, `updated_at`) VALUES ('site_logo_image', '', '2026-11-20 13:57:50');
INSERT INTO `site_settings` (`setting_key`, `setting_value`, `updated_at`) VALUES ('site_logo_size', '20', '2026-11-20 13:58:00');
INSERT INTO `site_settings` (`setting_key`, `setting_value`, `updated_at`) VALUES ('site_name', 'Sosnin_log', '2026-11-11 10:29:58');

DROP TABLE IF EXISTS `unblock_requests`;
CREATE TABLE `unblock_requests` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL COMMENT 'ID заблокированного пользователя',
  `login` varchar(50) NOT NULL COMMENT 'Логин (для удобства отображения)',
  `message` text DEFAULT NULL COMMENT 'Сообщение от пользователя',
  `contact` varchar(100) DEFAULT NULL COMMENT 'Контакт для связи',
  `status` enum('новый','обработан','отклонён') NOT NULL DEFAULT 'новый',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `processed_at` datetime DEFAULT NULL,
  `processed_by` int(10) unsigned DEFAULT NULL COMMENT 'ID модератора/админа, обработавшего запрос',
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `status` (`status`),
  CONSTRAINT `fk_unblock_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Запросы на разблокировку учётных записей';

INSERT INTO `unblock_requests` (`id`, `user_id`, `login`, `message`, `contact`, `status`, `created_at`, `processed_at`, `processed_by`) VALUES ('1', '9', 'anal123', 'я тупой ыыыыыы', 'test@aaa.ti', 'обработан', '2026-10-14 00:31:50', '2026-10-14 00:32:29', '3');
INSERT INTO `unblock_requests` (`id`, `user_id`, `login`, `message`, `contact`, `status`, `created_at`, `processed_at`, `processed_by`) VALUES ('2', '1', 'user1', '324', '2134', 'обработан', '2026-10-14 10:16:23', '2026-10-14 10:16:51', '4');
INSERT INTO `unblock_requests` (`id`, `user_id`, `login`, `message`, `contact`, `status`, `created_at`, `processed_at`, `processed_by`) VALUES ('3', '9', 'anal123', '123124321', '3134', 'обработан', '2026-10-14 10:26:50', '2026-10-14 10:27:10', '3');
INSERT INTO `unblock_requests` (`id`, `user_id`, `login`, `message`, `contact`, `status`, `created_at`, `processed_at`, `processed_by`) VALUES ('4', '1', 'user1', '', 'wdasdasd', 'обработан', '2026-11-10 22:00:42', '2026-11-10 22:01:46', '4');
INSERT INTO `unblock_requests` (`id`, `user_id`, `login`, `message`, `contact`, `status`, `created_at`, `processed_at`, `processed_by`) VALUES ('5', '3', 'moderator1', '', '22', 'обработан', '2026-11-10 23:36:17', '2026-11-10 23:36:43', '4');

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT 'Уникальный ID пользователя (автоинкремент)',
  `login` varchar(50) NOT NULL COMMENT 'Уникальный логин для входа',
  `password` varchar(255) NOT NULL COMMENT 'Хешированный пароль (password_hash)',
  `password_changed_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `registration_date` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'Дата и время регистрации пользователя',
  `last_name` varchar(50) NOT NULL COMMENT 'Фамилия пользователя',
  `first_name` varchar(50) NOT NULL COMMENT 'Имя пользователя',
  `middle_name` varchar(50) DEFAULT NULL COMMENT 'Отчество пользователя',
  `phone` varchar(20) DEFAULT NULL COMMENT 'Номер телефона пользователя',
  `email` varchar(100) NOT NULL COMMENT 'Электронная почта пользователя',
  `is_blocked` enum('нет','да') NOT NULL DEFAULT 'нет' COMMENT 'Статус блокировки: нет = активен, да = заблокирован',
  `failed_login_attempts` int(11) NOT NULL DEFAULT 0,
  `role` enum('user','moderator','admin') NOT NULL DEFAULT 'user' COMMENT 'Роль пользователя: user, moderator, admin, guest',
  `patronymic` varchar(100) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `login` (`login`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Таблица для хранения учётных записей пользователей';

INSERT INTO `users` (`id`, `login`, `password`, `password_changed_at`, `updated_at`, `registration_date`, `last_name`, `first_name`, `middle_name`, `phone`, `email`, `is_blocked`, `failed_login_attempts`, `role`, `patronymic`, `avatar`, `bio`) VALUES ('1', 'user1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-10-12 11:37:49', '2026-11-21 12:47:52', '2026-10-05 10:11:28', 'в', 'даня', NULL, '+79000000002', 'user1@example.com', 'нет', '0', 'user', '', 'uploads/avatars/avatar_1_1794331770.jpg', '');
INSERT INTO `users` (`id`, `login`, `password`, `password_changed_at`, `updated_at`, `registration_date`, `last_name`, `first_name`, `middle_name`, `phone`, `email`, `is_blocked`, `failed_login_attempts`, `role`, `patronymic`, `avatar`, `bio`) VALUES ('3', 'moderator1', '$2y$10$Dv/0eaAgwvpyaaeI6d.1DuxKcVZ3PUY2J80EfeOBSHg0W/GFhFvzG', '2026-10-14 00:23:36', '2026-11-21 12:51:17', '2026-10-05 10:11:28', 'Сос+', 'Арсен', 'Романович', NULL, 'aaas@gmail.com', 'нет', '0', 'moderator', '', 'uploads/avatars/avatar_3_1794331953.jpg', 'бигбоб');
INSERT INTO `users` (`id`, `login`, `password`, `password_changed_at`, `updated_at`, `registration_date`, `last_name`, `first_name`, `middle_name`, `phone`, `email`, `is_blocked`, `failed_login_attempts`, `role`, `patronymic`, `avatar`, `bio`) VALUES ('4', 'admin1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-10-12 11:37:49', '2026-11-10 23:36:38', '2026-10-05 10:11:28', 'Сидоров', 'Сидор', 'Сидорович', '+79000000004', 'admin@example.com', 'нет', '0', 'admin', NULL, NULL, NULL);
INSERT INTO `users` (`id`, `login`, `password`, `password_changed_at`, `updated_at`, `registration_date`, `last_name`, `first_name`, `middle_name`, `phone`, `email`, `is_blocked`, `failed_login_attempts`, `role`, `patronymic`, `avatar`, `bio`) VALUES ('5', 'blocked1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-10-12 11:37:49', '2026-10-12 11:37:49', '2026-10-05 10:11:28', 'Смирнов', 'Алексей', 'Алексеевич', '+79000000005', 'blocked@example.com', 'нет', '0', 'user', NULL, NULL, NULL);
INSERT INTO `users` (`id`, `login`, `password`, `password_changed_at`, `updated_at`, `registration_date`, `last_name`, `first_name`, `middle_name`, `phone`, `email`, `is_blocked`, `failed_login_attempts`, `role`, `patronymic`, `avatar`, `bio`) VALUES ('6', 'user2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-10-12 11:37:49', '2026-11-10 21:23:10', '2026-10-05 10:57:25', 'Кузнецов', 'Дмитрий', 'Сергеевич', '+79000000006', 'user2@example.com', 'нет', '0', 'user', NULL, NULL, NULL);
INSERT INTO `users` (`id`, `login`, `password`, `password_changed_at`, `updated_at`, `registration_date`, `last_name`, `first_name`, `middle_name`, `phone`, `email`, `is_blocked`, `failed_login_attempts`, `role`, `patronymic`, `avatar`, `bio`) VALUES ('7', 'admin2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-10-12 11:37:49', '2026-11-10 21:22:43', '2026-10-05 10:57:25', 'Волкова', 'Анна', 'Петровна', '+79000000007', 'admin2@example.com', 'нет', '0', 'admin', NULL, NULL, NULL);
INSERT INTO `users` (`id`, `login`, `password`, `password_changed_at`, `updated_at`, `registration_date`, `last_name`, `first_name`, `middle_name`, `phone`, `email`, `is_blocked`, `failed_login_attempts`, `role`, `patronymic`, `avatar`, `bio`) VALUES ('9', 'anal123', '$2y$10$Fev.fvhgD9w/cY3Mlgaqce0i7fIXrNFLt/ElWrBA1XD7BQ1dF8CXa', '2026-10-14 00:29:07', '2026-11-11 00:35:19', '2026-10-14 00:29:07', 'sos', 'ixyu', 'tu', '800000007', 'sfdf@test.ru', 'нет', '0', 'user', NULL, NULL, NULL);

SET FOREIGN_KEY_CHECKS = 1;
