<?php

require_once __DIR__ . '/UrlSigning.php';

$tests = [
    [
        'name' => 'Token with expiration time',
        'args' => ['https', 'cdn.mycompany.com', '/images/photo.jpg', 'jfXNDdkOp2', 2524647600, '', 'URL'],
        'expected' => 'https://cdn.mycompany.com/images/photo.jpg?secure=2pyoHHAAMh6nuyUG_udsrQ&expires=2524647600',
    ],
    [
        'name' => 'Token with expiration time and IP',
        'args' => ['https', 'cdn.mycompany.com', '/images/photo.jpg', 'jfXNDdkOp2', 2524647600, '1.2.3.4', 'URL'],
        'expected' => 'https://cdn.mycompany.com/images/photo.jpg?secure=SV784v0XUxSqcR9iHgC83w&expires=2524647600&ip=1.2.3.4',
    ],
    [
        'name' => 'Token without expiration time or IP',
        'args' => ['https', 'cdn.mycompany.com', '/images/photo.jpg', 'jfXNDdkOp2', '', '', 'URL'],
        'expected' => 'https://cdn.mycompany.com/images/photo.jpg?secure=2s8dEHLINBQiTO_wVWFkxQ',
    ],
    [
        'name' => 'Token with expiration time for HLS URL',
        'args' => ['https', 'cdn.mycompany.com', '/live/mystream.m3u8', 'jfXNDdkOp2', 2524647600, '', 'HLS_URL'],
        'expected' => 'https://cdn.mycompany.com/secure=CXITd76v_DDnSmAvgOXzAg&expires=2524647600/live/mystream.m3u8',
    ],
];

$failures = [];

foreach ($tests as $index => $test) {
    echo "Running test {$index} ({$test['name']})...\n";

    $actual = generateSignedUrl(
        $test['args'][0],
        $test['args'][1],
        $test['args'][2],
        $test['args'][3],
        $test['args'][4],
        $test['args'][5],
        $test['args'][6]
    );

    echo "  CDN domain: {$test['args'][1]}\n";
    echo "  File path:  {$test['args'][2]}\n";
    echo "  Expires:    " . var_export($test['args'][4], true) . "\n";
    echo "  IP:         " . var_export($test['args'][5], true) . "\n";
    echo "  Type:       {$test['args'][6]}\n";

    // Show the equivalent UrlSigningCli.php command for these parameters
    $cmd = "php UrlSigningCli.php"
        . " -r '" . $test['args'][1] . "'"
        . " -p '" . $test['args'][2] . "'"
        . " -k '" . $test['args'][3] . "'";

    if ($test['args'][0] !== 'https') {
        $cmd .= " -s '" . $test['args'][0] . "'";
    }
    if ($test['args'][4] !== '' && $test['args'][4] !== null) {
        $cmd .= " -e '" . $test['args'][4] . "'";
    }
    if ($test['args'][5] !== '' && $test['args'][5] !== null) {
        $cmd .= " -i '" . $test['args'][5] . "'";
    }
    if ($test['args'][6] !== 'URL') {
        $cmd .= " -t '" . $test['args'][6] . "'";
    }

    echo "  CLI cmd:    {$cmd}\n";
    echo "  Expected:   {$test['expected']}\n";
    echo "  Actual:     {$actual}\n";

    if ($actual !== $test['expected']) {
        echo "  RESULT:     FAILED\n\n";
        $failures[] = [
            'index' => $index,
            'name' => $test['name'],
            'expected' => $test['expected'],
            'actual' => $actual,
        ];
    } else {
        echo "  RESULT:     OK\n\n";
    }
}

if (empty($failures)) {
    echo "All tests passed.\n";
    exit(0);
}

echo "Some tests failed:\n";
foreach ($failures as $failure) {
    echo "- Test {$failure['index']} ({$failure['name']}) failed.\n";
    echo "  Expected: {$failure['expected']}\n";
    echo "  Actual:   {$failure['actual']}\n";
}

exit(1);

?>