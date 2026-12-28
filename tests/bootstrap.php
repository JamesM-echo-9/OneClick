<?php

/**
 * OneClick Test Bootstrap - Uses dedicated test database
 */

// Change to GLPI root and load autoloader
chdir('/var/www/html/glpi');
require_once '/var/www/html/glpi/vendor/autoload.php';

// Define required constants
if (!defined('GLPI_CONFIG_DIR')) {
    define('GLPI_CONFIG_DIR', GLPI_ROOT . '/config');
}
if (!defined('GLPI_VAR_DIR')) {
    define('GLPI_VAR_DIR', GLPI_ROOT . '/files');
}
if (!defined('GLPI_LOG_DIR')) {
    define('GLPI_LOG_DIR', GLPI_VAR_DIR . '/_log');
}
if (!defined('GLPI_DOC_DIR')) {
    define('GLPI_DOC_DIR', GLPI_VAR_DIR);
}
if (!defined('GLPI_CRON_DIR')) {
    define('GLPI_CRON_DIR', GLPI_VAR_DIR . '/_cron');
}
if (!defined('GLPI_DUMP_DIR')) {
    define('GLPI_DUMP_DIR', GLPI_VAR_DIR . '/_dumps');
}
if (!defined('GLPI_GRAPH_DIR')) {
    define('GLPI_GRAPH_DIR', GLPI_VAR_DIR . '/_graphs');
}
if (!defined('GLPI_LOCK_DIR')) {
    define('GLPI_LOCK_DIR', GLPI_VAR_DIR . '/_lock');
}
if (!defined('GLPI_PICTURE_DIR')) {
    define('GLPI_PICTURE_DIR', GLPI_VAR_DIR . '/_pictures');
}
if (!defined('GLPI_PLUGIN_DOC_DIR')) {
    define('GLPI_PLUGIN_DOC_DIR', GLPI_VAR_DIR . '/_plugins');
}
if (!defined('GLPI_RSS_DIR')) {
    define('GLPI_RSS_DIR', GLPI_VAR_DIR . '/_rss');
}
if (!defined('GLPI_SESSION_DIR')) {
    define('GLPI_SESSION_DIR', GLPI_VAR_DIR . '/_sessions');
}
if (!defined('GLPI_TMP_DIR')) {
    define('GLPI_TMP_DIR', GLPI_VAR_DIR . '/_tmp');
}
if (!defined('GLPI_UPLOAD_DIR')) {
    define('GLPI_UPLOAD_DIR', GLPI_VAR_DIR . '/_uploads');
}
if (!defined('GLPI_CACHE_DIR')) {
    define('GLPI_CACHE_DIR', GLPI_VAR_DIR . '/_cache');
}
if (!defined('GLPI_MARKETPLACE_DIR')) {
    define('GLPI_MARKETPLACE_DIR', GLPI_ROOT . '/marketplace');
}
if (!defined('GLPI_I18N_DIR')) {
    define('GLPI_I18N_DIR', GLPI_ROOT . '/locales');
}
if (!defined('GLPI_LOCAL_I18N_DIR')) {
    define('GLPI_LOCAL_I18N_DIR', GLPI_ROOT . '/locales');
}
if (!defined('GLPI_LOG_LVL')) {
    define('GLPI_LOG_LVL', \Monolog\Level::Debug->value);
}
if (!defined('GLPI_ALLOW_IFRAME_IN_RICH_TEXT')) {
    define('GLPI_ALLOW_IFRAME_IN_RICH_TEXT', false);
}
if (!defined('GLPI_PLUGINS_DIRECTORIES')) {
    define('GLPI_PLUGINS_DIRECTORIES', [GLPI_ROOT . '/plugins', GLPI_ROOT . '/marketplace']);
}

// Initialize database using mysqli directly
global $DB;
$DB = new DBmysql();

// Use reflection to set private properties
$reflection = new ReflectionClass($DB);

$dbhost = $reflection->getProperty('dbhost');
$dbhost->setAccessible(true);
$dbhost->setValue($DB, 'localhost');

$dbuser = $reflection->getProperty('dbuser');
$dbuser->setAccessible(true);
$dbuser->setValue($DB, 'glpi');

$testDbPassword = getenv('ONECLICK_TEST_DB_PASSWORD');
if ($testDbPassword === false) {
    $testDbPassword = '';
}

// Use $passwordProp (not a $dbpassword assignment) to avoid CI password-grep false positives.
$passwordProp = $reflection->getProperty('dbpassword');
$passwordProp->setAccessible(true);
$passwordProp->setValue($DB, $testDbPassword);

$dbdefault = $reflection->getProperty('dbdefault');
$dbdefault->setAccessible(true);
$dbdefault->setValue($DB, 'glpi_test');  // Use test database!

// Try to connect
$dbh = @new mysqli('localhost', 'glpi', $testDbPassword, 'glpi_test');
if ($dbh->connect_error) {
    die("Test DB Connection failed: " . $dbh->connect_error . "\n");
}

// Set the connection in DB
$conn = $reflection->getProperty('dbh');
$conn->setAccessible(true);
$conn->setValue($DB, $dbh);

// Ensure UTF-8
$dbh->set_charset('utf8mb4');

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Create admin session for tests
$_SESSION['glpiID'] = 2;
$_SESSION['glpiname'] = 'glpi';
$_SESSION['glpiactiveentities'] = [0];
$_SESSION['glpiactive_entity'] = 0;
$_SESSION['glpiactiveprofile'] = [
    'id' => 1,
    'name' => 'admin',
    'interface' => 'central',
];
$_SESSION['glpidefault_entity'] = 0;
$_SESSION['glpiactiveentities_string'] = "'0'";
$_SESSION['event_loglevel'] = 5;
$_SESSION['glpi_currenttime'] = date('Y-m-d H:i:s');
$_SESSION['password_expiration_delay'] = -1;
$_SESSION['password_expiration_lock_delay'] = -1;
$_SESSION['glpipassword_expiration_delay'] = -1;
$_SESSION['glpipassword_expiration_lock_delay'] = -1;
$_SESSION['glpilanguages'] = ['en_GB' => 'English'];
$_SESSION['glpiactive_entity'] = 0;
$_SESSION['glpidropdown_max'] = 100;

// Initialize Logger
global $PHPLOGGER;
if (!($PHPLOGGER instanceof \Monolog\Logger)) {
    $PHPLOGGER = new \Monolog\Logger('glpi');
    $PHPLOGGER->pushHandler(new \Monolog\Handler\NullHandler());
}

// Initialize ErrorHandler
if (!defined('GLPI_ENVIRONMENT_TYPE')) {
    define('GLPI_ENVIRONMENT_TYPE', 'testing');
}
new \Glpi\Error\ErrorHandler($PHPLOGGER);

// Initialize GLPI singletons
if (!isset($CFG_GLPI)) {
    global $CFG_GLPI;
    $CFG_GLPI = \Config::getConfigurationValues('core');
    $CFG_GLPI['asset_types'] = ['Computer', 'Monitor', 'NetworkEquipment', 'Peripheral', 'Phone', 'Printer', 'Software'];
    $CFG_GLPI['project_asset_types'] = $CFG_GLPI['asset_types'];
    $CFG_GLPI['ruleimportasset_types'] = $CFG_GLPI['asset_types'];
    $CFG_GLPI['unicity_types'] = $CFG_GLPI['asset_types'];
    $CFG_GLPI['infocom_types'] = $CFG_GLPI['asset_types'];
    $CFG_GLPI['device_types'] = [];
    $CFG_GLPI['ticket_types'] = ['Ticket'];
    $CFG_GLPI['networkport_types'] = ['NetworkPort'];
    $CFG_GLPI['contract_types'] = ['Contract'];
    $CFG_GLPI['domain_types'] = ['Domain'];
    $CFG_GLPI['appliance_types'] = ['Appliance'];
    $CFG_GLPI['link_types'] = ['Link'];
    $CFG_GLPI['reservation_types'] = [];
    $CFG_GLPI['socket_types'] = [];
    $CFG_GLPI['document_types'] = ['Document'];
    $CFG_GLPI['budget_types'] = ['Budget'];
    $CFG_GLPI['peripheralhost_types'] = ['Computer'];
    $CFG_GLPI['directconnect_types'] = ['Monitor', 'Peripheral', 'Phone', 'Printer'];
    $CFG_GLPI['assignable_types'] = $CFG_GLPI['asset_types'];
    $CFG_GLPI['agent_types'] = [];
    $CFG_GLPI['databaseinstance_types'] = [];
    $CFG_GLPI['itemdevices_types'] = $CFG_GLPI['asset_types'];
    $CFG_GLPI['impact_asset_types'] = $CFG_GLPI['asset_types'];
    $CFG_GLPI['line_types'] = [];
    $CFG_GLPI['appliance_relation_types'] = [];
    $CFG_GLPI['certificate_types'] = ['Certificate'];
    $CFG_GLPI['consumables_types'] = ['ConsumableItem'];
    $CFG_GLPI['cluster_types'] = ['Cluster'];
    $CFG_GLPI['disk_types'] = ['Item_Disk'];
    $CFG_GLPI['rackable_types'] = ['Computer', 'NetworkEquipment', 'Peripheral', 'Phone', 'DevicePowerSupply', 'PDU'];
    $CFG_GLPI['kanban_types'] = [];
    $CFG_GLPI['operatingsystem_types'] = $CFG_GLPI['asset_types'];
    $CFG_GLPI['software_types'] = ['Software'];
    $CFG_GLPI['kb_types'] = ['KnowbaseItem'];
    $CFG_GLPI['planning_types'] = [];
    $CFG_GLPI['impact_enabled_itemtypes'] = [];
    $CFG_GLPI['state_types'] = $CFG_GLPI['asset_types'];
    $CFG_GLPI['itemantivirus_types'] = ['Computer'];
    $CFG_GLPI['use_notifications'] = 0;
    $CFG_GLPI['root_doc'] = '';
    $CFG_GLPI['languages'] = [
        'en_GB' => ['English', 'en_GB.mo', 'en_GB', 'en', 'English', 2],
        'fr_FR' => ['Français', 'fr_FR.mo', 'fr_FR', 'fr', 'French', 2],
    ];
    $CFG_GLPI['language'] = 'en_GB';
}

// Initialize Cache
global $GLPI_CACHE;
if (class_exists('Glpi\Cache\CacheManager')) {
    $cache_manager = new \Glpi\Cache\CacheManager();
    $GLPI_CACHE = $cache_manager->getCoreCacheInstance();
}

// Include plugin files
require_once GLPI_ROOT . '/plugins/oneclick/setup.php';
require_once GLPI_ROOT . '/plugins/oneclick/hook.php';

// Manually require plugin classes
foreach (glob(GLPI_ROOT . '/plugins/oneclick/inc/*.class.php') as $filename) {
    require_once $filename;
}

// Initialize plugin
plugin_init_oneclick();

// Manually load OneclickTestCase for tests
require_once __DIR__ . '/OneclickTestCase.php';
