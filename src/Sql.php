<?php
namespace Sy\Db;

class Sql {

	/**
	 * @var string
	 */
	private $sql;

	/**
	 * @var array
	 */
	private $params;

	/**
	 * @var array
	 */
	private $analysedParams;

	public function __construct($sql, $params = array()) {
		$this->sql = $sql;
		$this->params = $params;
		$this->analysedParams = array();
		$this->analyse();
	}

	/**
	 * @return string
	 */
	public function getSql() {
		return $this->sql;
	}

	/**
	 * @return array
	 */
	public function getParams() {
		return $this->params;
	}

	private function analyse() {
		if (empty($this->params)) return;
		if (is_numeric(key($this->params))) return;
		array_walk($this->params, array($this, 'analyseParam'));
		$this->params = $this->analysedParams;
	}

	private function analyseParam($value, $key) {
		if (!is_array($value) and !is_int($key)) {
			$this->analysedParams[$key] = $value;
			return;
		}
		$keys = array();
		foreach ($value as $k => $v) {
			$this->analysedParams[$key . $k] = $v;
			$keys[] = $key . $k;
		}
		$this->sql = str_replace($key, implode(',', $keys), $this->sql);
	}

	public function __toString() {
		return $this->getSql() . PHP_EOL . print_r($this->params, true);
	}

}