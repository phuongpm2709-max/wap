<?php

class sfRedisCache extends sfCache
{
    protected $redis;

    public function initialize($options = array())
    {
        parent::initialize($options);

        if (!class_exists('Redis')) {
            throw new sfInitializationException('Redis class not found. Did you enable the extension?');
        }

        $this->redis = new Redis();
        $host = isset($options['host']) ? $options['host'] : '127.0.0.1';
        $port = isset($options['port']) ? $options['port'] : 6379;

        if (!$this->redis->connect($host, $port)) {
            throw new sfCacheException("Unable to connect to Redis server at $host:$port");
        }

        return true;
    }

    public function get($key, $default = null)
    {
        $value = $this->redis->get($key);
        return false === $value ? $default : unserialize($value);
    }

    public function set($key, $data, $lifetime = null)
    {
        $value = serialize($data);

        return $lifetime
            ? $this->redis->setex($key, $lifetime, $value)
            : $this->redis->set($key, $value);
    }

    public function has($key)
    {
        return $this->redis->exists($key);
    }

    public function remove($key)
    {
        return $this->redis->del($key);
    }

    public function clean($mode = sfCache::ALL)
    {
        return $this->redis->flushDB();
    }

    public function removePattern($pattern)
    {
        // Redis không hỗ trợ native pattern delete, nên ta cần giả lập
        $keys = $this->redis->keys($pattern);
        foreach ($keys as $key) {
            $this->redis->del($key);
        }
    }

    public function getTimeout($key)
    {
        return $this->redis->ttl($key); // trả về thời gian hết hạn còn lại
    }

    public function getLastModified($key)
    {
        // Redis không lưu timestamp last modified, bạn cần lưu thủ công nếu cần
        // Ở đây trả về thời điểm hiện tại như mặc định
        return time();
    }
}
