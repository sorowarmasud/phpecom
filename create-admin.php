<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit();
}

require_once __DIR__ . '/db/config.php';

$passwordColumn = $conn->query("SHOW COLUMNS FROM `user` LIKE 'password'");
$passwordDefinition = $passwordColumn ? $passwordColumn->fetch_assoc() : null;
if (!$passwordDefinition || !preg_match('/^varchar\((\d+)\)$/i', $passwordDefinition['Type'], $matches) || (int) $matches[1] < 255) {
    fwrite(STDERR, "Run db/user-password-migration.sql before creating an admin account.\n");
    exit(1);
}

$adminCount = $conn->query("SELECT COUNT(*) AS total FROM `user` WHERE usertype = 'admin'");
if (!$adminCount || (int) $adminCount->fetch_assoc()['total'] > 0) {
    fwrite(STDERR, "An admin account already exists; refusing to create another bootstrap account.\n");
    exit(1);
}

fwrite(STDOUT, "Admin email: ");
$email = trim((string) fgets(STDIN));
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Enter a valid email address.\n");
    exit(1);
}

$password = bin2hex(random_bytes(16));
$passwordHash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare(
    "INSERT INTO `user` (`frist_name`, `email`, `password`, `address_one`, `usertype`) VALUES ('Administrator', ?, ?, '', 'admin')"
);
if (!$stmt) {
    fwrite(STDERR, 'Could not prepare admin account creation: ' . $conn->error . PHP_EOL);
    exit(1);
}

$stmt->bind_param('ss', $email, $passwordHash);
if (!$stmt->execute()) {
    fwrite(STDERR, 'Could not create admin account: ' . $stmt->error . PHP_EOL);
    $stmt->close();
    exit(1);
}
$stmt->close();

fwrite(STDOUT, "Admin account created.\nEmail: {$email}\nGenerated password (save it now): {$password}\n");
