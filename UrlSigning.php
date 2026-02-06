<?php 
function generateSignedUrl($scheme="https", $cdnDomain, $filePath="", $secretKey="", $expiryTimestamp = "", $clientIp = "", $outputType = "URL") {
    
        if (empty($scheme) || empty($cdnDomain) || empty($filePath) || empty($secretKey)) {
            exit("All arguments scheme, cdnDomain, filePath, secretKey must be non-empty.");
        }
    
        // NOTE: We adhere to ngx_secure_link_module hashing strategy
        // Ref: http://nginx.org/en/docs/http/ngx_http_secure_link_module.html#secure_link
        $searchChars = array('+', '/', '=');
        $replaceChars = array('-', '_', '');
        
        // 1. Setup Token Key
        // 1.1 Append leading slash if missing
        if ($filePath[0] != '/') {    
            $filePath = "/{$filePath}";
        }
        // 1.2 Extract uri, ignore arguments
        if ($pos = strpos($filePath, '?')) {    
            $filePath = substr($filePath, 0, $pos);
        }
        // 1.3 Formulate the token key
        $tokenKey = $expiryTimestamp . $filePath . $secretKey . $clientIp;
        
        // 2. Generate token
        $token = str_replace($searchChars, $replaceChars, base64_encode(md5($tokenKey, TRUE)));
        
        // 3. Generate output based on type
        switch (strtoupper($outputType)) {
            case "PATH":
                // Just the path part starting with /
                $pathStr = "{$filePath}?secure={$token}";
                if (!empty($expiryTimestamp) || $expiryTimestamp === "0" || $expiryTimestamp === 0){
                    $pathStr .= "&expires={$expiryTimestamp}";
                }
                if (!empty($clientIp)) {
                    $pathStr .= "&ip={$clientIp}";
                }
                return $pathStr;
                
            case "HLS_URL":
                // HLS URL format with token in path
                $hlsUrlStr = "{$scheme}://{$cdnDomain}/secure={$token}";
                if (!empty($expiryTimestamp) || $expiryTimestamp === "0" || $expiryTimestamp === 0){
                    $hlsUrlStr .= "&expires={$expiryTimestamp}";
                }
                if (!empty($clientIp)) {
                    $hlsUrlStr .= "&ip={$clientIp}";
                }
                $hlsUrlStr .= "{$filePath}";
                return $hlsUrlStr;
                
            case "HLS_PATH":
                // HLS path format with token in path
                $hlsPathStr = "/secure={$token}";
                if (!empty($expiryTimestamp) || $expiryTimestamp === "0" || $expiryTimestamp === 0){
                    $hlsPathStr .= "&expires={$expiryTimestamp}";
                }
                if (!empty($clientIp)) {
                    $hlsPathStr .= "&ip={$clientIp}";
                }
                $hlsPathStr .= "{$filePath}";
                return $hlsPathStr;
                
            case "URL":
            default:
                // Default URL format with token as query parameter
                $urlStr = "{$scheme}://{$cdnDomain}{$filePath}?secure={$token}";
                if (!empty($expiryTimestamp) || $expiryTimestamp === "0" || $expiryTimestamp === 0){
                    $urlStr .= "&expires={$expiryTimestamp}";
                }
                if (!empty($clientIp)) {
                    $urlStr .= "&ip={$clientIp}";
                }
                return $urlStr;
        }
        
    }

?>
