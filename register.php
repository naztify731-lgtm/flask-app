<?php

$pdo = include __DIR__ . '/config.php';
$error = '';
$success = '';

// Check if this is an AJAX request (from login.html form submission)
$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $user_type = $_POST['user_type'] ?? 'user';
    $disability = trim($_POST['disability'] ?? '');

    // Validation
    if (empty($name) || empty($email) || empty($password)) {
        $error = 'Name, email, and password are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format.';
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Ensure uploads directory exists
        $uploadDir = __DIR__ . '/uploads';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Helper to process uploaded file and return saved filename or null
        $processFile = function($field, $allowedMime = [], $maxSize = 10 * 1024 * 1024) use ($uploadDir) {
            if (!isset($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) return null;
            $file = $_FILES[$field];
            if ($file['size'] > $maxSize) return null;
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);
            if (!empty($allowedMime) && !in_array($mime, $allowedMime)) return null;
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $safeName = bin2hex(random_bytes(8)) . '_' . time() . '.' . $ext;
            $target = $uploadDir . '/' . $safeName;
            if (move_uploaded_file($file['tmp_name'], $target)) {
                return 'uploads/' . $safeName;
            }
            return null;
        };

        // Process possible files
        $profile_photo = null;
        $resume = null;
        $logo = null;
        $ssm_certificate = null;
        $id_proof = null;

        // Jobseeker files
        if (isset($_FILES['profile'])) {
            $profile_photo = $processFile('profile', ['image/jpeg','image/png','image/jpg'], 5 * 1024 * 1024);
        }
        if (isset($_FILES['resume'])) {
            $resume = $processFile('resume', ['application/pdf','application/msword','application/vnd.openxmlformats-officedocument.wordprocessingml.document'], 10 * 1024 * 1024);
        }

        // Employer files
        if (isset($_FILES['logo'])) {
            $logo = $processFile('logo', ['image/jpeg','image/png','image/jpg'], 5 * 1024 * 1024);
        }
        if (isset($_FILES['ssm'])) {
            $ssm_certificate = $processFile('ssm', ['application/pdf','image/jpeg','image/png'], 10 * 1024 * 1024);
        }

        // Admin files
        if (isset($_FILES['id_proof'])) {
            $id_proof = $processFile('id_proof', ['application/pdf','image/jpeg','image/png'], 10 * 1024 * 1024);
        }

        $sql = 'INSERT INTO users (name, email, password, user_type, disability, profile_photo, resume, logo, ssm_certificate, id_proof) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
        $stmt = $pdo->prepare($sql);

        try {
            $stmt->execute([$name, $email, $hashed_password, $user_type, $disability, $profile_photo, $resume, $logo, $ssm_certificate, $id_proof]);
            $success = 'Registration successful! You can now login.';
            // If AJAX request, return plain text response
            if ($isAjax) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['success' => true, 'message' => 'Registration successful! You can now login.', 'user_type' => $user_type]);
                exit;
            }
            // Clear form data
            $name = $email = $password = $disability = '';
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'UNIQUE constraint failed') !== false || strpos($e->getMessage(), 'Duplicate entry') !== false) {
                $error = 'Email already registered.';
            } else {
                $error = 'Registration failed. Please try again.';
                error_log($e->getMessage());
            }
            // If AJAX request, return plain text error
            if ($isAjax) {
                header('Content-Type: application/json; charset=utf-8');
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => $error]);
                exit;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .error { color: red; }
        .success { color: green; }
        input, select { display: block; margin: 10px 0; padding: 5px; width: 300px; }
        button { padding: 8px 20px; }
    </style>
</head>
<body>
    <h2>Register</h2>
    
    <?php if ($error): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <p class="success"><?php echo htmlspecialchars($success); ?></p>
    <?php endif; ?>
    
    <form action="register.php" method="post">
        Name: <input type="text" name="name" required value="<?php echo htmlspecialchars($name ?? ''); ?>"><br>
        Email: <input type="email" name="email" required value="<?php echo htmlspecialchars($email ?? ''); ?>"><br>
        Password: <input type="password" name="password" required><br>
        User Type: <select name="user_type">
            <option value="user" <?php if(($user_type ?? '') === 'user') echo 'selected'; ?>>User</option>
            <option value="employee" <?php if(($user_type ?? '') === 'employee') echo 'selected'; ?>>Employee</option>
            <option value="admin" <?php if(($user_type ?? '') === 'admin') echo 'selected'; ?>>Admin</option>
        </select><br>
        Disability: <input type="text" name="disability" value="<?php echo htmlspecialchars($disability ?? ''); ?>"><br>
        <button type="submit">Register</button>
    </form>
</body>
</html>