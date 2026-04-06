<?php
if (!defined('ROOT_PATH'))   define('ROOT_PATH',   dirname(__DIR__));
if (!defined('SRC_PATH'))    define('SRC_PATH',    ROOT_PATH . '/src');
if (!defined('PUBLIC_PATH')) define('PUBLIC_PATH', ROOT_PATH . '/public');
if (!defined('CONFIG_PATH')) define('CONFIG_PATH', ROOT_PATH . '/config');
if (!defined('LOG_PATH'))    define('LOG_PATH',    ROOT_PATH . '/logs');

if (!defined('SESSION_TIMEOUT'))   define('SESSION_TIMEOUT',   3600);
if (!defined('SESSION_NAME'))      define('SESSION_NAME',      'PMS_SESSION');
if (!defined('DEFAULT_PER_PAGE'))  define('DEFAULT_PER_PAGE',  15);
if (!defined('MIN_PASSWORD_LEN'))  define('MIN_PASSWORD_LEN',  4);

// User types
define('ROLE_ADMIN',   'admin');
define('ROLE_OFFICER', 'officer');
define('ROLE_WARDEN',  'warden');

// Prisoner status
define('PRISONER_IN',          'in');
define('PRISONER_OUT',         'out');
define('PRISONER_TRANSFERRED', 'transferred');
define('PRISONER_RELEASED',    'released');
define('PRISONER_ESCAPED',     'escaped');

// Visit status
define('VISIT_SCHEDULED',  'Scheduled');
define('VISIT_COMPLETED',  'Completed');
define('VISIT_CANCELLED',  'Cancelled');
define('VISIT_NOSHOW',     'No-Show');

// Error log file
if (!defined('ERROR_LOG_FILE')) define('ERROR_LOG_FILE', LOG_PATH . '/error.log');
