<?php
$dbHost = 'localhost';
$dbName = 'travel_package_db';
$dbUser = 'root';
$dbPass = '';

try {
    $pdo = new PDO(
        "mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4",
        $dbUser,
        $dbPass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    die("Database connection failed. Check config.php and make sure MySQL is running.");
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function get_package_id() {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$id || $id < 1) {
        header('Location: index.php');
        exit;
    }
    return $id;
}

function valid_price($price) {
    return is_string($price) && preg_match('/^\d+(?:\.\d{1,2})?$/', $price);
}

function valid_seats($seats) {
    return is_string($seats) && preg_match('/^\d+$/', $seats);
}

function page_header($title) {
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
    echo '<title>' . h($title) . '</title>';
    echo '<style>
        *{box-sizing:border-box}
        body{font-family:Arial,sans-serif;background:#f3f5f8;color:#222;margin:0;padding:30px 15px}
        .container{max-width:950px;margin:0 auto;background:#fff;padding:28px;border-radius:10px;box-shadow:0 2px 12px #00000012}
        h1{margin-top:0;color:#172b4d}
        p{line-height:1.5}
        a{color:#155eef;text-decoration:none;margin-right:10px}
        a:hover{text-decoration:underline}
        .button{display:inline-block;background:#155eef;color:#fff;padding:10px 15px;border-radius:5px;margin:8px 0}
        .button:hover{background:#1047b5;text-decoration:none}
        .danger{color:#c62828}
        table{width:100%;border-collapse:collapse;margin-top:18px}
        th,td{padding:12px;border:1px solid #ddd;text-align:left}
        th{background:#eef2f7}
        input{width:100%;padding:10px;border:1px solid #bbb;border-radius:5px;margin:6px 0 15px;font-size:15px}
        label{font-weight:bold}
        button{background:#155eef;color:#fff;border:0;padding:11px 17px;border-radius:5px;cursor:pointer;font-size:15px}
        button:hover{background:#1047b5}
        .error{background:#ffebee;color:#b71c1c;padding:10px;border-radius:5px;margin:12px 0}
        .details p{padding:9px 0;border-bottom:1px solid #eee}
        @media(max-width:650px){.container{padding:18px;overflow-x:auto}table{font-size:13px}th,td{padding:8px}}
    </style></head><body><main class="container"><h1>' . h($title) . '</h1>';
}

function page_footer() {
    echo '</main></body></html>';
}
?>