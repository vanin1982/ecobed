<?php
/** Enable W3 Total Cache */
define('WP_CACHE', true); // Added by W3 Total Cache

/**
 * Основные параметры WordPress.
 *
 * Скрипт для создания wp-config.php использует этот файл в процессе
 * установки. Необязательно использовать веб-интерфейс, можно
 * скопировать файл в "wp-config.php" и заполнить значения вручную.
 *
 * Этот файл содержит следующие параметры:
 *
 * * Настройки MySQL
 * * Секретные ключи
 * * Префикс таблиц базы данных
 * * ABSPATH
 *
 * @link https://codex.wordpress.org/Editing_wp-config.php
 *
 * @package WordPress
 */

// ** Параметры MySQL: Эту информацию можно получить у вашего хостинг-провайдера ** //
/** Имя базы данных для WordPress */
define('DB_NAME', 'u0450274_1');
define('DISALLOW_FILE_MODS',true);
/** Имя пользователя MySQL */
define('DB_USER', 'u0450274_1');

/** Пароль к базе данных MySQL */
define('DB_PASSWORD', 'Miroslav2016');

/** Имя сервера MySQL */
define('DB_HOST', 'localhost');

/** Кодировка базы данных для создания таблиц. */
define('DB_CHARSET', 'utf8');
define( 'WP_POST_REVISIONS', 0 );
/** Схема сопоставления. Не меняйте, если не уверены. */
define('DB_COLLATE', '');
define('WP_HOME','https://ecobed.ru');
define('WP_SITEURL','https://ecobed.ru');
/**#@+
 * Уникальные ключи и соли для аутентификации.
 *
 * Смените значение каждой константы на уникальную фразу.
 * Можно сгенерировать их с помощью {@link https://api.wordpress.org/secret-key/1.1/salt/ сервиса ключей на WordPress.org}
 * Можно изменить их, чтобы сделать существующие файлы cookies недействительными. Пользователям потребуется авторизоваться снова.
 *
 * @since 2.6.0
 */
define('AUTH_KEY',         'Ym7C-DY!~G&-Wz]->(&3r@E&/:97@Xgm+BZt{rlpDynR:=5BlO9-V3US2fcag3j+');
define('SECURE_AUTH_KEY',  'TZ6+h1!{Rt(J-`-`:Q_kIK=9FkHr*O+ZvtYZ%C5{|fl3;$bN|fkJiaQzP@+r(W1f');
define('LOGGED_IN_KEY',    '7{n-_8PpfMI@}kUIx$jTp[EK^3>:QrE~?s+pF:f]%_ZSuCUWia3C0a?2~1]4ZRdq');
define('NONCE_KEY',        '[Qc++mxik2xZ:P?cKTduUD^D;0H{uMciuB$u8Q}2231(0I*y]o^SoDY4,_tM fd ');
define('AUTH_SALT',        '_SJ.|n-Jetx*XA+t+R+Sw6)RC2JS-vcMoT&u:[3G(mb<W-xd!SzH`l>}^5lNHc+R');
define('SECURE_AUTH_SALT', 'u#7OFN0%D. ae9&u@a_|ffc_{zrVzAVN5$sX7vv7J,A0N{)1GhitInq{Mu7:2>i[');
define('LOGGED_IN_SALT',   'j_3^&3@Q*aLcXnefZ!T|:~E> f@EdTA6}+S>*}|ShVTA?Em*>r3n0$(o]}.3RW*q');
define('NONCE_SALT',       '~R+vI^W{1T%22t[4s+>e6aB*kozkB)$(^-YMK5 j:-(0}:607);W!u#W!]_KtP9s');

/**#@-*/

/**
 * Префикс таблиц в базе данных WordPress.
 *
 * Можно установить несколько сайтов в одну базу данных, если использовать
 * разные префиксы. Пожалуйста, указывайте только цифры, буквы и знак подчеркивания.
 */
$table_prefix  = 'wp_';

/**
 * Для разработчиков: Режим отладки WordPress.
 *
 * Измените это значение на true, чтобы включить отображение уведомлений при разработке.
 * Разработчикам плагинов и тем настоятельно рекомендуется использовать WP_DEBUG
 * в своём рабочем окружении.
 * 
 * Информацию о других отладочных константах можно найти в Кодексе.
 *
 * @link https://codex.wordpress.org/Debugging_in_WordPress
 */
define('WP_DEBUG', false);

/* Это всё, дальше не редактируем. Успехов! */

/** Абсолютный путь к директории WordPress. */
if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/');

/** Инициализирует переменные WordPress и подключает файлы. */
require_once(ABSPATH . 'wp-settings.php');


define('DISABLE_WP_CRON', true);