<?php

namespace CDNsun;

// version 2.0.0

class UrlSigner
{
    private $origin;
    private $url_signing_key;

    public function __construct($cdn_domain, $url_signing_key, $scheme = 'https')
    {
        if(!is_string($cdn_domain) || !preg_match('/\A[a-zA-Z0-9-]+(?:\.[a-zA-Z0-9-]+)*\.?\z/', $cdn_domain))
        {
            $this->invalidArgument('invalid CDN domain');
        }
        if(!is_string($url_signing_key) || $url_signing_key === '')
        {
            $this->invalidArgument('invalid URL Signing Key');
        }
        if(!in_array($scheme, ['http', 'HTTP', 'https', 'HTTPS'], true))
        {
            $this->invalidArgument('invalid URL scheme');
        }

        $this->origin = strtolower($scheme) . '://' . $cdn_domain;
        $this->url_signing_key = $url_signing_key;
    }

    public function signUrl($path, $options = [])
    {
        return $this->origin . $this->sign($path, $options, false);
    }

    public function signPath($path, $options = [])
    {
        return $this->sign($path, $options, false);
    }

    public function signHlsUrl($path, $options = [])
    {
        return $this->origin . $this->sign($path, $options, true);
    }

    public function signHlsPath($path, $options = [])
    {
        return $this->sign($path, $options, true);
    }

    private function getCheckedOptions($options)
    {
        $defaults = ['expires' => '', 'ip' => '', 'encode_path' => false];
        if(!is_array($options) || array_diff_key($options, $defaults))
        {
            $this->invalidArgument('invalid URL signing options');
        }
        if(array_key_exists('expires', $options) && (!is_int($options['expires']) || $options['expires'] <= 0))
        {
            $this->invalidArgument('expiration must be a positive UNIX timestamp');
        }
        if(array_key_exists('ip', $options) && (!is_string($options['ip']) ||
           !filter_var($options['ip'], FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)))
        {
            $this->invalidArgument('invalid IPv4 address');
        }
        if(array_key_exists('encode_path', $options) && !is_bool($options['encode_path']))
        {
            $this->invalidArgument('encode_path must be a boolean');
        }
        return $options + $defaults;
    }

    private function checkQuery($query)
    {
        foreach(explode('&', $query) as $pair)
        {
            $name = rawurldecode(explode('=', $pair, 2)[0]);
            $name = strtr($name, 'ABCDEFGHIJKLMNOPQRSTUVWXYZ', 'abcdefghijklmnopqrstuvwxyz');
            if(in_array($name, ['secure', 'expires', 'ip'], true))
            {
                $this->invalidArgument('reserved URL signing parameter');
            }
        }
    }

    private function preparePath($path, $encode_path)
    {
        if($path === '' || preg_match('/\A[a-zA-Z][a-zA-Z0-9+.-]*:/', $path))
        {
            $this->invalidArgument('expected a file path');
        }
        if($encode_path)
        {
            if(preg_match('//u', $path) !== 1)
            {
                $this->invalidArgument('invalid UTF-8 file path');
            }
        }
        elseif(preg_match('/[^a-zA-Z0-9._~!$&\'()*+,;=:@%\/-]|%(?![0-9a-fA-F]{2})/', $path) !== 0)
        {
            $this->invalidArgument('invalid encoded file path');
        }

        $segments = explode('/', $path[0] === '/' ? substr($path, 1) : $path);
        foreach($segments as $index => $segment)
        {
            $value = $encode_path ? $segment : rawurldecode($segment);
            if($value === '' || $value === '.' || $value === '..')
            {
                $this->invalidArgument('invalid file path segment');
            }
            if($encode_path)
            {
                $segments[$index] = rawurlencode($segment);
            }
        }
        return '/' . implode('/', $segments);
    }

    private function sign($path, $options, $hls)
    {
        $options = $this->getCheckedOptions($options);
        if(!is_string($path))
        {
            $this->invalidArgument('expected a file path');
        }
        $query = '';
        $fragment = '';
        if(!$options['encode_path'])
        {
            $parts = explode('#', $path, 2);
            $fragment = isset($parts[1]) ? '#' . $parts[1] : '';
            $parts = explode('?', $parts[0], 2);
            $path = $parts[0];
            if(isset($parts[1]))
            {
                $this->checkQuery($parts[1]);
                $query = '?' . $parts[1];
            }
        }

        $path = $this->preparePath($path, $options['encode_path']);
        $signed_path = $path;
        if($hls)
        {
            $slash = strrpos($path, '/');
            $signed_path = $slash === 0 ? '/' : substr($path, 0, $slash);
        }
        $expires = $options['expires'];
        $ip = $options['ip'];
        $digest = md5($expires . $signed_path . $this->url_signing_key . $ip, true);
        $auth = 'secure=' . rtrim(strtr(base64_encode($digest), '+/', '-_'), '=');
        if($expires !== '')
        {
            $auth .= '&expires=' . $expires;
        }
        if($ip !== '')
        {
            $auth .= '&ip=' . $ip;
        }

        if($hls)
        {
            return '/' . $auth . $path . $query . $fragment;
        }
        if($query === '')
        {
            $query = '?';
        }
        elseif($query !== '?' && substr($query, -1) !== '&')
        {
            $query .= '&';
        }
        return $path . $query . $auth . $fragment;
    }

    private function invalidArgument($message)
    {
        $exception = new \InvalidArgumentException($message);
        // PHP 5.6 includes arguments such as the signing key in exception traces.
        $trace = $exception->getTrace();
        if(isset($trace[0]['args']))
        {
            foreach($trace as $index => $frame)
            {
                unset($trace[$index]['args']);
            }
            $property = new \ReflectionProperty('Exception', 'trace');
            if(PHP_VERSION_ID < 80100)
            {
                $property->setAccessible(true);
            }
            $property->setValue($exception, $trace);
        }
        throw $exception;
    }
}
