<link rel="stylesheet" href="css/style.css">
<?php include 'includes/db.php'; ?>

<h2>Login</h2>

<form method="POST">
    Email: <input type="email" name="email"><br><br>
    Password: <input type="password" name="password"><br><br>
    <button type="submit" name="login">Login</button>
</form>

<?php
// The password column can hold a bcrypt hash only if it is at least 60 characters wide.
function password_column_fits_hash($conn) {
    $col = $conn->query("SHOW COLUMNS FROM users LIKE 'password'");
    if (!$col || !($row = $col->fetch_assoc())) return false;
    if (preg_match('/^varchar\((\d+)\)/i', $row['Type'], $m)) return (int)$m[1] >= 60;
    return (bool)preg_match('/text/i', $row['Type']);
}

if (isset($_POST['login'])) {
    $email = (string)($_POST['email'] ?? '');
    $password = (string)($_POST['password'] ?? '');

    // Prepared statement: the email is sent as data, never as part of the SQL.
    $stmt = $conn->prepare("SELECT id, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    $ok = false;
    if ($user) {
        $stored = (string)$user['password'];
        if (!empty(password_get_info($stored)['algo'])) {
            $ok = password_verify($password, $stored);
        } else {
            // Old account with a plain-text password: compare in constant time,
            // then replace it with a hash if the column is wide enough.
            $ok = hash_equals($stored, $password);
            if ($ok && password_column_fits_hash($conn)) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $up = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                $up->bind_param("si", $hash, $user['id']);
                $up->execute();
            }
        }
    }

    if ($ok) {
        $_SESSION['user_id'] = (int)$user['id'];
        header("Location: games.php");
        exit();
    } else {
        echo "Wrong email or password";
    }
}
?>
