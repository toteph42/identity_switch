<?php
declare(strict_types=1);

/*
 * 	Identity switch RoundCube Bundle
 *
 *	@copyright	(c) Florian Daeumling, Germany. All right reserved
 * 	@license 	https://www.gnu.org/licenses/gpl-3.0.en.html
 */

class identity_switch_cfg extends identity_switch_prefs
{
	static protected $_defaults = [];				// defaults configuration array
    static protected $_cache = null;				// cache handler

	const TABLE = 'identity_switch';				// where to store data in $_SESSION

	// special variables stored in RundCube to cover parallel AJAX-Requests
	const VOLATILE = [ '_unseen', '_checked', '_notify' ];

	// log levels
	const LVL_ERROR = 0;
	const LVL_EXEC	= 1;
	const LVL_DEBUG	= 2;

	/**
	 * 	Initialize Plugin
	 *
	 * 	{@inheritDoc}
	 * 	@see rcube_plugin::init()
	 */
	function init(): void
	{
		parent::init();

		// configuration already available?
		if (isset($_SESSION[self::TABLE]))
			return;

		$rc = rcmail::get_instance();

		// load default config
		self::_load_conf();

		// save global configuration parameters
		foreach (self::$_defaults as $key => $arr)
		{
			if (!is_array($arr))
			{
				self::write_log(__FILE__, __LINE__, self::LVL_ERROR,
							   'Only arrays were allowed in "identity_switch" config files - stopping execution');
				exit();
			}
			foreach ($arr as $k => $v)
			{
				if (substr($k, 0, 4) == 'cfg_')
				{
					self::set('cfg', substr($k, 4), $v);
					unset(self::$_defaults[$key][$k]);
				} elseif (substr($k, 0, 4) != 'isw_')
					unset(self::$_defaults[$key][$k]);
			}
		}

		// load identity configuration for default identity
		$r = $rc->user->get_identity();
		if (!isset($r['email']))
		{
			self::write_log(__FILE__, __LINE__, self::LVL_ERROR,
							'Cannot catch default user email - stopping execution');
			exit();
		}
		self::get_config(0, $r['email']);

		// load preferences for all other known identities
		$iid = self::get('cfg', 'iid');
		$sql = 'SELECT `identity_id`, `email`'.
			   ' FROM '.$rc->db->table_name('identities', true).
			   ' WHERE `user_id` = ? AND `del` = 0';
		$q   = $rc->db->query($sql, $rc->user->ID);
		while ($rec = $rc->db->fetch_assoc($q))
			// skip default identity
			if ((int)$rec['identity_id'] != $iid)
				self::get_config((int)$rec['identity_id'], $rec['email']);
	}

	/**
	 * 	Load configuration files
	 */
	private function _load_conf(): void
	{
		$rc = rcmail::get_instance();

		// load default config
		foreach ( [ 'defaults.inc.php', 'config.inc.php' ] as $file)
		{
			parent::load_config($file);
			self::$_defaults = array_replace_recursive(self::$_defaults, $rc->config->get('identity_switch.config', []));
		}
	}

	/**
	 * 	Get configuration for identity
	 *
	 * 	@param 	int $iid
	 * 	@param 	string $email
	 *  @return array $rec
	 */
	public function get_config(int $iid, string $email): array {

		$rc = rcmail::get_instance();

		// load default configuration?
		if (!$iid)
		{
			$cfg = $rc->user->get_identity();
			$iid = (int)$cfg['identity_id'];
			self::set('cfg', 'iid', $iid);							// save active identity id
			self::set('cfg', 'default_iid', $iid);					// save default identity
			self::set('cfg', 'init', false);						// initial new mail check performed

			// set the proper default user data
			self::set($iid, 'isw_label', $cfg['name']);
			self::set($iid, 'isw_imap_user', $_SESSION['username']);
			self::set($iid, 'isw_imap_pass', $_SESSION['password']);
			self::set($iid, 'isw_imap_host', $_SESSION['storage_host']);
			self::set($iid, 'isw_imap_port', $_SESSION['storage_port']);
			self::set($iid, 'isw_imap_auth', $_SESSION['storage_ssl']);
			self::set($iid, 'isw_imap_language', '');
			self::set($iid, 'isw_refresh_interval', $rc->config->get('refresh_interval'));
			$h = $rc->config->get('smtp_host');
			if ($p = strpos($h, '//'))
			{
				self::set($iid, 'isw_smtp_auth', substr($h, 0, $p - 1));
				$h = substr($h, $p + 2);
			}
			else
				self::set($iid, 'isw_smtp_auth', '');
			if ($p = strpos($h, ':'))
			{
				self::set($iid, 'isw_smtp_port', substr($h, $p + 1));
				$h = substr($h, 0, $p);
			}
			else
				self::set($iid, 'isw_smtp_port', 25);
			self::set($iid, 'isw_smtp_host', $h);
			self::set($iid, 'isw_smtp_user', $rc->config->get('smtp_user'));
			self::set($iid, 'isw_smtp_pass', $rc->config->get('smtp_pass'));
		}

		// load preferences
		self::_create_config($iid, $email);

		$conf = self::get($iid);

		// 3.1 patch to rename some variables ->
		$chg = false;
		foreach ( [ 'isw_imap_ssl', 'isw_smtp_ssl' ] as $k)
		{
			if (isset($conf[$k]))
			{
				$k1 = substr($k, 0, 9).'auth';
				self::set($iid, $k1, $conf[$k1] = $conf[$k]);
				foreach ([ $k, substr($k, 0, 9).'auth_pw' ] as $k)
				{
					self::del($iid, $k);
					unset($conf[$k]);
					$chg = true;
				}
			}
		}
		foreach ([ 'isw_gssapi_context', 'isw_gssapi_cn' ] as $k)
		{
			if (isset($conf[$k]))
			{
				self::del($iid, $k);
				unset($conf[$k]);
				$chg = true;
			}
		}
		// 3.1.1
		if (empty($conf['isw_imap_delimiter']))
		{
			self::set($iid, 'isw_imap_delimiter', '.');
			$chg = true;
		}
		if ($chg)
			self::save_config($iid);
		// <- 3.1

		return $conf;
	}

	/**
	 * 	Create configuration for an identity
	 *
	 * 	@param int $iid
	 * 	@param string $email
	 */
	private function _create_config(int $iid, string $email): void
	{
		$rc = rcmail::get_instance();

		// static call frim identity_switch_prefs.php
		if (!isset(self::$_defaults['*']))
			self::_load_conf();

		$cfg = self::$_defaults['*'];
		$txt = 'catch all';
		if (isset(self::$_defaults[$email]))
		{
			$cfg = array_merge($cfg, self::$_defaults[$email]);
			$txt = 'full';
		}
		// get domain of identity
		elseif (($p = strstr($email, '@')) && ($dom = substr($p, 1)) && isset(self::$_defaults[$dom]))
		{
			$cfg = array_merge($cfg, self::$_defaults[$dom]);
			$txt = 'domain';
		}
		self::write_log(__FILE__, __LINE__, self::LVL_DEBUG,
						sprintf('%03d', $iid).': Applying predefined configuration - '.$txt.' match.');

		// save default $iid
		$did = self::get('cfg', 'default_iid');

		foreach ($cfg as $k => $v)
		{
			// do not swap temporary configuration parameters
			if (substr($k, 0, 1) == '_')
				continue;

			// parameter already set?
			if (isset($_SESSION[self::TABLE][$iid][$k]))
				continue;

			// load RoundCube default?
			// we'll cannot use rcube_config, since RoundCube merges in user preferences and they may
			// override system defaults (e.g. refresh_interval). So we take default value from default identity
			if (gettype($v) == 'string' && $v === 'default')
				$v = self::get($did, $k);
			// encrypt passwords
			elseif (strpos($k, 'pass') && $v != '%p')
				$v = $rc->encrypt($v);

			// split host names
			if ($k == 'isw_imap_host' || $k == 'isw_smtp_host')
			{
				$k = substr($k, 0, 9);
				if (strpos((string)$v, ':') > 0)
					$t = rcube_utils::parse_host_uri($v);
				else
					$t = [ $v, self::get($did, $k.'auth'), self::get($did, $k.'port') ];
				self::set($iid, $k.'host', $t[0]);
				self::set($iid, $k.'auth', $t[1]);
				self::set($iid, $k.'port', $t[2]);
			} else
				self::set($iid, $k, $v);
		}

		// override saved configuration
		$sql = ' SELECT `identity_switch_prefs`'.
			   ' FROM '.$rc->db->table_name('identities', true).
			   ' WHERE `identity_id` = ? AND `user_id` = ?';
		$q   = $rc->db->query($sql, $iid, $rc->user->ID);
		if (($r = $rc->db->fetch_assoc($q)) && isset($r['identity_switch_prefs']))
		{
			foreach ((array)json_decode($r['identity_switch_prefs'], true) as $k => $v)
			{
				self::set($iid, $k, $v);
				self::_log_conf($iid, $k, $v);
			}
		}
	}

	/**
	 * 	Log configuration
	 *
	 * 	@param array $arr
	 */
	private function _log_conf(int $iid, string $k, mixed $v): void
	{
		if (is_array($v))
		{
			foreach ($v as $k1 => $v1)
				if (is_array($v1))
					self::_log_conf($iid, $k1, $v1);
				else
					self::write_log(__FILE__, __LINE__, self::LVL_DEBUG,
									sprintf('%03d', $iid).': Updating configuration "['.$k.']['.$k1.'] = "'.$v1.'"');
		} else
			self::write_log(__FILE__, __LINE__, self::LVL_DEBUG,
							sprintf('%03d', $iid).': Updating configuration "'.$k.'" = "'.$v.'"');
	}

	/**
	 * 	Save configuration
	 *
	 * 	@param int $iid
	 */
	protected function save_config(int $iid): void
	{
		$rc  = rcmail::get_instance();

		$sql = 'UPDATE '.$rc->db->table_name('identities', true).
			   ' SET `identity_switch_prefs` = ? '.
			   ' WHERE `identity_id` = ? AND `user_id` = ?';

		$prefs = self::get($iid);
		// any label available?
		if (!$prefs['isw_label'] || $prefs['isw_label'] == '')
			$prefs = null;
		else {
			// delete default preferences
			$diid = self::get('cfg', 'default_iid');
			if ($iid != $diid)
				$prefs = @array_diff_assoc($prefs, self::get($diid));
			// be sure to delete all internal temporary parameters
			foreach ($prefs as $k => $v)
			{
				if (substr($k, 0, 1) == '_')
					unset($prefs[$k]);
			}
			$v;
		}
		$q = $rc->db->query($sql, json_encode($prefs), $iid, $rc->user->ID);
		if ($rc->db->affected_rows($q) === false)
			$this->write_log(__FILE__, __LINE__, self::LVL_ERROR, sprintf('%03d', $iid).': Error saving data');
	}

	/**
	 * 	Get variable
	 *
	 * 	@param  string|int $sect
	 * 	@param  string|int $var
	 *  @param  bool
	 * 	@return string|int|bool|array|null
	 */
	protected function get(mixed $sect = null, mixed $var = null, bool $errchk = true): mixed
	{
		if (($t = gettype($sect)) != 'string' && $t != 'integer' && $t != 'NULL')
		{
			self::write_log(__FILE__, __LINE__, self::LVL_ERROR, 'Variable type "'.$t.'" invalid for variable "'.$sect.'"');
			return null;
		}
		if (($t = gettype($var)) != 'string' && $t != 'integer' && $t != 'NULL')
		{
			self::write_log(__FILE__, __LINE__, self::LVL_ERROR, 'Variable type "'.$t.'" invalid for variable "'.$var.'"');
			return null;
		}

		// get whole table?
		if (!$sect && !$var)
		{
			if (!isset($_SESSION[self::TABLE]))
				$_SESSION[self::TABLE] = [];

			$all = $_SESSION[self::TABLE];
			foreach ($all as $k => $v)
			{
				// is it identity?
				if (is_numeric($k))
					$all[$k] = array_merge($v, self::cache_read($k));
			}
			return $all;
		}

		// get variable?
		// special variable?
		if (in_array($var, self::VOLATILE, true))
		    return self::cache_read($sect)[$var];

		// get variable?
		if ($sect && $var)
		{
			if (array_key_exists($var, $_SESSION[self::TABLE][$sect]))
				return $_SESSION[self::TABLE][$sect][$var];
			else
				return null;
		}
		// get section?
		elseif (isset($_SESSION[self::TABLE][$sect]))
		    return is_int($sect) ? array_merge($_SESSION[self::TABLE][$sect], self::cache_read($sect)) :
		           $_SESSION[self::TABLE][$sect];

		// we should never go here
		if ($errchk)
		    self::write_log(__FILE__, __LINE__, self::LVL_ERROR, 'Section "'.$sect.'" Variable "'.$var.'" not found!');

		return null;
	}

	/**
	 * 	Set variable in cache
	 *
	 * 	@param string|int $sect
	 * 	@param array|string|int $var
	 * 	@param string|int|bool|array $val
	 * 	@param string|int|bool $default
	 */
	protected function set(mixed $sect, mixed $var, mixed $val = null, mixed $default = null): void
	{
		if (($t = gettype($sect)) != 'string' && $t != 'integer')
		{
			self::write_log(__FILE__, __LINE__, self::LVL_ERROR, 'Variable type "'.$t.'" invalid for variable "'.$sect.'"');
			return;
		}
		if (($t = gettype($var)) != 'string' && $t != 'integer' && $t != 'array')
		{
			self::write_log(__FILE__, __LINE__, self::LVL_ERROR, 'Variable type "'.$t.'" invalid for variable "'.$var.'"');
			return;
		}

		// cache special varibales
		if (in_array($var, self::VOLATILE, true))
		{
		    self::cache_write($sect, $var, $val);
		    return;
		}

		// table defied?
		if (!isset($_SESSION[self::TABLE]))
			$_SESSION[self::TABLE] = [];

		if (is_array($var))
		{
			if (!isset($_SESSION[self::TABLE][$sect]))
				$_SESSION[self::TABLE][$sect] = [];
			foreach ($var as $k => $v)
				$_SESSION[self::TABLE][$sect][$k] = is_null($v) ? $default : $v;
		} else
			$_SESSION[self::TABLE][$sect][$var] = $val;
	}

	/**
	 * 	Delete cached variable
	 *
	 * 	@param string|int $sect
	 * 	@param string $var
	 */
	protected function del(string|int|null $sect = null, ?string $var = null): void
	{
		if (!$sect && !$var)
			unset($_SESSION[self::TABLE]);

		if ($sect && $var)
			unset($_SESSION[self::TABLE][$sect][$var]);
		elseif ($sect)
			unset($_SESSION[self::TABLE][$sect]);
	}

	/**
	 * 	Cache key: per browser session and identity.
 	 * 	Thus, parallel requests of different identities never overwrite each other,
	 * 	and multiple sessions of the same user do not get in each other's way.
	 */

	/**
	 * 	Return unique key for cache
	 *
	 *	@param int $iid
	 * 	@return string
	 */
	protected function cache_key(int $iid): string
	{
    	return $iid.'_'.substr(md5(session_id()), 0, 12);
	}

	/**
	 * 	Read from cache
	 *
	 * 	@param int $iid
	 * 	@return array
	 */
	protected function cache_read(int $iid): array
	{
		// allocate cache handler
		if (!self::$_cache)
	    	self::$_cache = rcmail::get_instance()->get_cache('identity_switch', self::get('cfg', 'cache'), 86400, true);

		$v = self::$_cache->get(self::cache_key($iid));
	    return array_merge([ '_unseen' => 0, '_checked' => 0, '_notify' => false ],
	                       is_array($v) ? $v : [] );
	}

	/**
	 * 	Write to cache
	 *
	 * 	@param int $iid
	 * 	@param string $var
	 * 	@param mixed $val
	 */
	protected function cache_write(int $iid, string $var, mixed $val): void
	{
	    $v       = $this->cache_read($iid);
	    $v[$var] = $val;
	    self::$_cache->set($this->cache_key($iid), $v);
	}

	/**
	 * 	Write log message
	 *
	 * 	@param string $file		File name
	 * 	@param string $line		Line number
	 * 	@param string $txt 		Log message
	 * 	@param int	  $lvl		LVL_ERROR; LVL_EXEC (default); LVL_DEBUG
	 */
	static public function write_log(string $file, int $line, int $lvl, string $txt): void
	{
		if (!isset($_SESSION[self::TABLE]['cfg']['logging']))
			return;

		switch ($lvl)
		{
		case self::LVL_ERROR:
			rcmail::get_instance()->write_log('errors', basename($file).'('.$line.'): '.$txt);
			$e = new \Exception;
			error_log(var_export($e->getTraceAsString(), true));

		case self::LVL_EXEC:
			if ($lvl == 0 || $_SESSION[self::TABLE]['cfg']['logging'] > 0)
				rcmail::get_instance()->write_log('identity_switch', basename($file).'('.$line.'): '.$txt);
			break;

		case self::LVL_DEBUG:
			if ($_SESSION[self::TABLE]['cfg']['logging'] == 2)
				rcmail::get_instance()->write_log('identity_switch', basename($file).'('.$line.'): '.$txt);
			break;

		default:
			self::write_log($file, $line, LVL_ERROR, 'Invalid log level ('.$lvl.')');
			break;
		}
	}

}
