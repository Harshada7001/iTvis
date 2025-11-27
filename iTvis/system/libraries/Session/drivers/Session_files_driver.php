<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class CI_Session_files_driver extends CI_Session_driver implements SessionHandlerInterface {

    /**
     * Save path
     *
     * @var string
     */
    protected string $_save_path;

    /**
     * File handle
     *
     * @var resource|null
     */
    protected $_file_handle = null;

    /**
     * File path prefix
     *
     * @var string|null
     */
    protected ?string $_file_path = null;

    /**
     * Flag for new file
     *
     * @var bool
     */
    protected bool $_file_new = false;

    /**
     * Success and failure constants
     */
    // protected bool $_success = true;
    // protected bool $_failure = false;

    /**
     * Class constructor
     *
     * @param array $params Configuration parameters
     */
    public function __construct(&$params)
    {
        parent::__construct($params);

        if (isset($this->_config['save_path']))
        {
            $this->_config['save_path'] = rtrim($this->_config['save_path'], '/\\');
            ini_set('session.save_path', $this->_config['save_path']);
        }
        else
        {
            log_message('debug', 'Session: "sess_save_path" is empty; using "session.save_path" value from php.ini.');
            $this->_config['save_path'] = rtrim(ini_get('session.save_path'), '/\\');
        }
    }

    /**
     * Open session
     *
     * @param string $save_path Path to session files' directory
     * @param string $name Session cookie name
     * @return bool
     * @throws Exception if directory is not writable or can't be created
     */
    public function open(string $save_path, string $name): bool
    {
        $this->_config['save_path'] = $save_path;

        if (!is_dir($this->_config['save_path']))
        {
            if (!mkdir($this->_config['save_path'], 0700, true))
            {
                throw new Exception("Session: Configured save path '".$this->_config['save_path']."' is not a directory, doesn't exist or cannot be created.");
            }
        }
        elseif (!is_writable($this->_config['save_path']))
        {
            throw new Exception("Session: Configured save path '".$this->_config['save_path']."' is not writable by the PHP process.");
        }

        $this->_file_path = $this->_config['save_path'] . DIRECTORY_SEPARATOR
            . $name // prefix to avoid collisions
            . ($this->_config['match_ip'] ? md5($_SERVER['REMOTE_ADDR']) : '');

        return true;
    }

    /**
     * Read session data and acquire lock
     *
     * @param string $session_id Session ID
     * @return string|false Serialized session data or false on failure
     */
    public function read(string $session_id): string|false
    {
        if ($this->_file_handle === null)
        {
            $session_file = $this->_file_path . $session_id;

            $this->_file_new = !file_exists($session_file);

            $mode = $this->_file_new ? 'w+b' : 'r+b';

            $this->_file_handle = fopen($session_file, $mode);

            if ($this->_file_handle === false)
            {
                log_message('error', "Session: Unable to open file '".$session_file."'.");
                return false;
            }

            if (flock($this->_file_handle, LOCK_EX) === false)
            {
                log_message('error', "Session: Unable to obtain lock for file '".$session_file."'.");
                fclose($this->_file_handle);
                $this->_file_handle = null;
                return false;
            }

            $this->_session_id = $session_id;

            if ($this->_file_new)
            {
                chmod($session_file, 0600);
                $this->_fingerprint = md5('');
                return '';
            }
        }
        elseif ($this->_file_handle === false)
        {
            return false;
        }
        else
        {
            rewind($this->_file_handle);
        }

        $session_file = $this->_file_path . $session_id;
        $session_data = '';

        $length = filesize($session_file);

        if ($length > 0)
        {
            while (!feof($this->_file_handle))
            {
                $buffer = fread($this->_file_handle, $length);
                if ($buffer === false)
                {
                    break;
                }
                $session_data .= $buffer;
            }
        }

        $this->_fingerprint = md5($session_data);

        return $session_data;
    }

    /**
     * Write session data
     *
     * @param string $id Session ID
     * @param string $data Serialized session data
     * @return bool
     */
    public function write(string $id, string $data): bool
    {
        // If session id changed (e.g. regenerate), close old file and reopen
        if ($this->_session_id !== null && ($this->close() === $this->_failure || $this->read($this->_session_id) === $this->_failure))
        {
            return $this->_failure;
        }

        if (!is_resource($this->_file_handle))
        {
            return $this->_failure;
        }
        elseif ($this->_fingerprint === md5($data))
        {
            return (!$this->_file_new && !touch($this->_file_path . $id))
                ? $this->_failure
                : $this->_success;
        }

        if (!$this->_file_new)
        {
            ftruncate($this->_file_handle, 0);
            rewind($this->_file_handle);
        }

        $length = strlen($data);

        if ($length > 0)
        {
            for ($written = 0; $written < $length; $written += $result)
            {
                $result = fwrite($this->_file_handle, substr($data, $written));
                if ($result === false)
                {
                    break;
                }
            }

            if (!is_int($result))
            {
                $this->_fingerprint = md5(substr($data, 0, $written));
                log_message('error', 'Session: Unable to write data.');
                return $this->_failure;
            }
        }

        $this->_fingerprint = md5($data);
        return $this->_success;
    }

    /**
     * Close session (release lock and close file handle)
     *
     * @return bool
     */
    public function close(): bool
    {
        if (isset($this->_file_handle) && is_resource($this->_file_handle))
        {
            flock($this->_file_handle, LOCK_UN);
            fclose($this->_file_handle);
            $this->_file_handle = null;
        }

        return $this->_success;
    }

    /**
     * Destroy the session file
     *
     * @param string $id Session ID
     * @return bool
     */
    public function destroy(string $id): bool
    {
        if ($this->close() === $this->_success)
        {
            if (file_exists($this->_file_path . $id))
            {
                $this->_cookie_destroy();
                return unlink($this->_file_path . $id)
                    ? $this->_success
                    : $this->_failure;
            }
            return $this->_success;
        }
        elseif ($this->_file_path !== null)
        {
            clearstatcache();
            if (file_exists($this->_file_path . $id))
            {
                $this->_cookie_destroy();
                return unlink($this->_file_path . $id)
                    ? $this->_success
                    : $this->_failure;
            }
            return $this->_success;
        }

        return $this->_failure;
    }

    /**
     * Garbage collector
     *
     * @param int $max_lifetime Maximum lifetime of sessions
     * @return int Returns success or failure boolean
     */
    public function gc(int $max_lifetime): int
    {
        if (!is_dir($this->_config['save_path']) || ($directory = opendir($this->_config['save_path'])) === false)
        {
            log_message('debug', "Session: Garbage collector couldn't list files under directory '".$this->_config['save_path']."'.");
            return $this->_failure;
        }

        $ts = time() - $max_lifetime;

        $pattern = sprintf(
            '/^%s[0-9a-f]{%d}$/',
            preg_quote($this->_config['cookie_name'], '/'),
            ($this->_config['match_ip'] === true ? 72 : 40)
        );

        while (($file = readdir($directory)) !== false)
        {
            if (!preg_match($pattern, $file)
                || !is_file($this->_config['save_path'] . DIRECTORY_SEPARATOR . $file)
                || ($mtime = filemtime($this->_config['save_path'] . DIRECTORY_SEPARATOR . $file)) === false
                || $mtime > $ts)
            {
                continue;
            }

            unlink($this->_config['save_path'] . DIRECTORY_SEPARATOR . $file);
        }

        closedir($directory);

        return $this->_success;
    }
}
