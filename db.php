<?php
$DB_HOST = getenv('DB_HOST') ?: 'gateway01.ap-southeast-1.prod.aws.tidbcloud.com';
$DB_USER = getenv('DB_USER') ?: 'uq2AqPnXFw624Hv.root';
$DB_PASS = getenv('DB_PASS') ?: 'e6XhknTZAUT8ZMKj';
$DB_NAME = getenv('DB_NAME') ?: 'chelseaportfolio';
$DB_PORT = (int) (getenv('DB_PORT') ?: 4000);

$DB_CA_CERT = getenv('DB_CA_CERT')
    ?: '/etc/ssl/certs/ca-certificates.crt';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    if (!$DB_HOST || !$DB_USER || !$DB_PASS) {
        throw new RuntimeException('Missing database environment variables.');
    }

    $conn = mysqli_init();

    $conn->ssl_set(null, null, $DB_CA_CERT, null, null);

    $conn->real_connect(
        $DB_HOST,
        $DB_USER,
        $DB_PASS,
        $DB_NAME,
        $DB_PORT,
        null,
        MYSQLI_CLIENT_SSL
    );

    $conn->set_charset('utf8mb4');

} catch (Throwable $ex) {
    error_log('Database connection error: ' . $ex->getMessage());
    http_response_code(500);
    exit('Database connection failed. Please check the server configuration.');
}
