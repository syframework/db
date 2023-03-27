<?php
namespace Sy\Db;

class PDOManager {

	/**
	 * @var array
	 */
	private static $connections = array();

	/**
	 * @param  string $dsn
	 * @param  string $username
	 * @param  string $passwd
	 * @param  array $options
	 * @return \PDO
	 */
	public static function getPDOInstance($dsn, $username = '', $passwd = '', array $options = array()) {
		$key = md5($dsn . $username . $passwd . serialize($options));
		if (!isset(self::$connections[$key])) {
			$pdo = new \PDO($dsn, $username, $passwd, $options);
			$pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
			self::$connections[$key] = $pdo;
		}
		return self::$connections[$key];
	}

}