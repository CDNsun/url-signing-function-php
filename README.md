# Token generator for URL Signing (PHP)


USAGE
```
php UrlSigningCli.php -r <CDN domain> -p <file path> -k <URL Signing Key> [-s <scheme>] [-e <expiration time> ] [-i <IP>] [-t <output type>]
```

PARAMETERS

* CDN domain
  * CDN service domain
  * example: 'cdn.mycompany.com'
* file path
  * e.g. '/images/photo.jpg'
* URL Signing Key
  * URL Signing Key from the https://cdnsun.com/cdn/settings page
  * example: 'jfXNDdkOp2'
* scheme (optional) 
  * http or https
  * default: https  
* expiration time (optional)
  * expiration time of token, UNIX timestamp format.
  * example: 2524647600
* IP (optional)
  * Allow access only to the specified IP address
  * example: '1.2.3.4'
* output type (optional)
  * URL, PATH, HLS_URL, HLS_PATH
  * default: URL

MORE DETAILS
* https://cdnsun.com/knowledgebase/cdn-static/setting-a-url-signing-protect-your-cdn-content



TO GENERATE TOKEN WITH EXPIRATION TIME
```
php UrlSigningCli.php -r 'cdn.mycompany.com' -p '/images/photo.jpg' -k 'jfXNDdkOp2' -e 2524647600
```
Output:
```
https://cdn.mycompany.com/images/photo.jpg?secure=2pyoHHAAMh6nuyUG_udsrQ&expires=2524647600
```

TO GENERATE TOKEN WITH EXPIRATION TIME AND IP
```
php UrlSigningCli.php -r 'cdn.mycompany.com' -p '/images/photo.jpg' -k 'jfXNDdkOp2' -e 2524647600 -i '1.2.3.4'
```
Output:
```
https://cdn.mycompany.com/images/photo.jpg?secure=SV784v0XUxSqcR9iHgC83w&expires=2524647600&ip=1.2.3.4
```

TO GENERATE TOKEN
```
php UrlSigningCli.php -r 'cdn.mycompany.com' -p '/images/photo.jpg' -k 'jfXNDdkOp2'
```
Output:
```
https://cdn.mycompany.com/images/photo.jpg?secure=2s8dEHLINBQiTO_wVWFkxQ
```

TO GENERATE TOKEN WITH EXPIRATION TIME FOR HLS
```
php UrlSigningCli.php -r 'cdn.mycompany.com' -p '/live/mystream.m3u8' -k 'jfXNDdkOp2' -e 2524647600 -t 'HLS_URL'
```
Output:
```
https://cdn.mycompany.com/secure=CXITd76v_DDnSmAvgOXzAg&expires=2524647600/live/mystream.m3u8
```

CONTACT

* W: https://cdnsun.com
* E: info@cdnsun.com  
