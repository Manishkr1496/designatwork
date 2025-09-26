<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the
 * installation. You don't have to use the web site, you can
 * copy this file to "wp-config.php" and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * MySQL settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://codex.wordpress.org/Editing_wp-config.php
 *
 * @package WordPress
 */

// ** MySQL settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define('DB_NAME', 'designatwork');

/** MySQL database username */
define('DB_USER', 'root');

/** MySQL database password */
define('DB_PASSWORD', '123456');

/** MySQL hostname */
define('DB_HOST', 'localhost');

/** Database Charset to use in creating database tables. */
define('DB_CHARSET', 'utf8mb4');

/** The Database Collate type. Don't change this if in doubt. */
define('DB_COLLATE', '');

/**#@+
 * Authentication Unique Keys and Salts.
 *
 * Change these to different unique phrases!
 * You can generate these using the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}
 * You can change these at any point in time to invalidate all existing cookies. This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define('AUTH_KEY',         'P!.w.@27PyS2_i(usomiqg={w7X0%iG/t$yz1!Wp!mJ`w?UUt~1#,h^aF3ATL /Z');
define('SECURE_AUTH_KEY',  'E4$gPuYPZsXd$*&.E h%W=Pa8!r,DlI3OK)Tkr6_>P*S?B zISnnae665Y8/UgB[');
define('LOGGED_IN_KEY',    'zHvG]2lIz8ZgjDo.Xj:Vm2nImHUkZMAt#kg$F|!T_[N5R3F^l:{)9WDs.O&L0W|8');
define('NONCE_KEY',        'WkRbuJO=Q,fnr95{v+8UW{)V$p&VHhR0Ev1#<C9?F~ggGm^v*MIQN]Pd(GX/_nK.');
define('AUTH_SALT',        'DqPE0D4t``i MaQp;:eP1k4omu+L>j6Un;3e6pl1XI;){Ep.Or<p>{2;wes_]d>)');
define('SECURE_AUTH_SALT', 'haWQLkjtCf5:s?aaaK6V/r|H4S*WeT3-,tY=&c *rb.$O&hMe[_@:47N:iWz{g0^');
define('LOGGED_IN_SALT',   '9)?m<n!u#~6{xPce$5NHUYA_3`kWps[/;B(9M!ns]a?~ilS2yJ@KxF7G$Gyb(8CG');
define('NONCE_SALT',       'fi^/&oFP&fnoaqRuj)`zdzQ)%W{!FH[cp}oI1CDi,fq9Gr_pCl5&K0qk`p}uzc>_');

/**#@-*/

/**
 * WordPress Database Table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix  = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the Codex.
 *
 * @link https://codex.wordpress.org/Debugging_in_WordPress
 */
define('WP_DEBUG', false);

/* That's all, stop editing! Happy blogging. */

/** Absolute path to the WordPress directory. */
if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/');

/** Sets up WordPress vars and included files. */
require_once(ABSPATH . 'wp-settings.php');
