<?php
require_once __DIR__ . '/config.php';

/**
 * Get a shared MySQLi database connection.
 */
function getDBConnection(): mysqli
{
    static $conn = null;

    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        // Fallback for legacy database name casing
        if ($conn->connect_error) {
            $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, 'Petshop_management');
        }

        if ($conn->connect_error) {
            die('Database connection failed: ' . htmlspecialchars($conn->connect_error));
        }

        $conn->set_charset('utf8mb4');
    }

    return $conn;
}

/**
 * Execute a prepared statement and return the result.
 */
function dbQuery(mysqli $conn, string $sql, string $types = '', array $params = []): mysqli_result|bool
{
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        return false;
    }

    if ($types !== '' && !empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    if ($result !== false) {
        return $result;
    }

    return $stmt->affected_rows >= 0;
}
