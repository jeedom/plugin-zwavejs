<?php

class eqLogic {}
class cmd {}
class system {
	public static function ps($_name) { return array('running'); }
}
class config {
	public static $driverStatus = 0;
	public static function byKey($_key, $_plugin, $_default = null) {
		return $_key === 'driverStatus' ? self::$driverStatus : $_default;
	}
}
function __($_text, $_file) { return $_text; }

require dirname(__DIR__) . '/core/class/zwavejs.class.php';

if (!zwavejs::isRunning() || zwavejs::health()[0]['state'] !== false) {
	throw new Exception('A running daemon with an uninitialized driver must fail health');
}
config::$driverStatus = 1;
if (zwavejs::health()[0]['state'] !== true) {
	throw new Exception('An initialized driver must pass health');
}

echo "Z-Wave driver health checks passed\n";
