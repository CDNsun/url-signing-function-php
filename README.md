# CDNsun URL Signing for PHP

A PHP library for signing CDNsun URLs and paths.

## Requirements

PHP 5.6 or later with the Filter and Reflection extensions.

## Installation

Copy `url-signer.php` into your application directory.

## Configuration

Pass your CDN domain without a scheme or path and your URL Signing Key to `CDNsun\UrlSigner`. The examples read the key from `CDNSUN_URL_SIGNING_KEY`. The scheme defaults to `https`. Pass `http` as the third argument to use HTTP.

## Usage

Call `signUrl` or `signHlsUrl` for a full URL, or `signPath` or `signHlsPath` for a path. Pass a file path and an optional array with `expires` (a positive UNIX timestamp in seconds), `ip` (an IPv4 address) or `encode_path` (set to `true` for a raw UTF-8 path instead of an already encoded path).

### Sign a URL

```php
<?php

require_once __DIR__ . '/url-signer.php';

$signer = new CDNsun\UrlSigner('cdn.mycompany.com', getenv('CDNSUN_URL_SIGNING_KEY'));
echo $signer->signUrl('/images/photo.jpg') . PHP_EOL;
```

### Sign a URL with expiration

```php
echo $signer->signUrl('/images/photo.jpg', ['expires' => time() + 3600]) . PHP_EOL;
```

### Sign an HLS URL

```php
echo $signer->signHlsUrl('/streams/live/playlist.m3u8') . PHP_EOL;
```

### Sign an HLS URL with expiration

```php
echo $signer->signHlsUrl('/streams/live/playlist.m3u8', ['expires' => time() + 3600]) . PHP_EOL;
```

## Error handling

The signer throws `InvalidArgumentException` if the configuration, path or options are invalid.

## Documentation

[CDNsun URL Signing](https://cdnsun.com/knowledgebase/cdn-static/setting-a-url-signing-protect-your-cdn-content)
