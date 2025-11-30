<?php
// form.php
session_start();

// Ensure uploads dir exists
$uploadDir = __DIR__ . '../uploads';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$errors = [];
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF check
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $errors[] = "Invalid form submission (CSRF token mismatch).";
    }

    // Collect + sanitize
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $message = trim($_POST['message'] ?? '');

    // Validation
    if ($name === '') {
        $errors[] = "Name is required.";
    } elseif (mb_strlen($name) > 100) {
        $errors[] = "Name too long (max 100 chars).";
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "A valid email is required.";
    }

    if ($password === '' || strlen($password) < 6) {
        $errors[] = "Password required (min 6 characters).";
    }

    if (mb_strlen($message) > 1000) {
        $errors[] = "Message too long (max 1000 chars).";
    }

    // File upload (optional)
    $uploadedFilePath = null;
    if (!empty($_FILES['avatar']) && $_FILES['avatar']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['avatar'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = "File upload error (code {$file['error']}).";
        } else {
            // Basic file checks
            $allowedMime = ['image/jpeg', 'image/png', 'image/gif'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            if (!in_array($mime, $allowedMime, true)) {
                $errors[] = "Uploaded file must be an image (jpg/png/gif).";
            } elseif ($file['size'] > 2 * 1024 * 1024) { // 2 MB limit
                $errors[] = "Uploaded file is too large (max 2MB).";
            } else {
                // Safe filename
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $safeName = bin2hex(random_bytes(12)) . '.' . strtolower($ext);
                $dest = $uploadDir . DIRECTORY_SEPARATOR . $safeName;

                if (!move_uploaded_file($file['tmp_name'], $dest)) {
                    $errors[] = "Failed to move uploaded file.";
                } else {
                    $uploadedFilePath = 'uploads/' . $safeName; // relative path for display
                }
            }
        }
    }

    // If no errors, process (e.g., save to DB). We'll just show a success message here.
    if (empty($errors)) {
        // Example: Hash password before storing
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        // TODO: Insert $name, $email, $passwordHash, $message, $uploadedFilePath into DB using prepared statements.
        // Example (commented):
        // $conn = new mysqli($host, $user, $pass, $db);
        // $stmt = $conn->prepare("INSERT INTO contacts (name,email,password,message,avatar) VALUES (?, ?, ?, ?, ?)");
        // $stmt->bind_param('sssss', $name, $email, $passwordHash, $message, $uploadedFilePath);
        // $stmt->execute();

        $success = "Form submitted successfully. Thank you, " . htmlspecialchars($name);
        // Regenerate token to prevent double submit
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Simple PHP Form</title>
  <style>
    body { font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial; padding: 24px; background:#f8fafc; color:#111827; }
    .card { max-width:640px; margin:0 auto; background:white; padding:20px; border-radius:12px; box-shadow:0 6px 18px rgba(0,0,0,.06); }
    .field{margin-bottom:12px}
    label{display:block;font-weight:600;margin-bottom:6px}
    input[type="text"], input[type="email"], input[type="password"], textarea{width:100%; padding:10px;border:1px solid #d1d5db;border-radius:8px}
    .err{background:#fff1f2;border:1px solid #fecaca;color:#b91c1c;padding:10px;border-radius:8px;margin-bottom:12px}
    .ok{background:#ecfdf5;border:1px solid #bbf7d0;color:#065f46;padding:10px;border-radius:8px;margin-bottom:12px}
    button{padding:10px 16px;border-radius:8px;border:0;background:#0ea5a4;color:white;font-weight:700;cursor:pointer}
    small{color:#6b7280}
  </style>
</head>
<body>
  <div class="card">
    <h2>Reach out</h2>
    <p><small>Fill the form below and press submit — the words will travel safely.</small></p>

    <?php if (!empty($errors)): ?>
      <div class="err">
        <strong>There were problems with your submission:</strong>
        <ul>
          <?php foreach ($errors as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div class="ok"><?= htmlspecialchars($success) ?></div>
      <p><strong>Submitted data preview:</strong></p>
      <ul>
        <li><strong>Name:</strong> <?= htmlspecialchars($name) ?></li>
        <li><strong>Email:</strong> <?= htmlspecialchars($email) ?></li>
        <li><strong>Message:</strong> <?= nl2br(htmlspecialchars($message)) ?></li>
        <?php if ($uploadedFilePath): ?>
          <li><strong>Avatar:</strong> <a href="<?= htmlspecialchars($uploadedFilePath) ?>" target="_blank">View uploaded image</a></li>
        <?php else: ?>
          <li><strong>Avatar:</strong> none</li>
        <?php endif; ?>
      </ul>
    <?php endif; ?>

    <form action="form.php" method="post" enctype="multipart/form-data" novalidate>
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

      <div class="field">
        <label for="name">Name</label>
        <input id="name" name="name" type="text" maxlength="100" required value="<?= isset($name) ? htmlspecialchars($name) : '' ?>">
      </div>

      <div class="field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" required value="<?= isset($email) ? htmlspecialchars($email) : '' ?>">
      </div>

      <div class="field">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required>
        <small>Minimum 6 characters</small>
      </div>

      <div class="field">
        <label for="message">Message</label>
        <textarea id="message" name="message" rows="5"><?= isset($message) ? htmlspecialchars($message) : '' ?></textarea>
      </div>

      <div class="field">
        <label for="avatar">Avatar (optional, jpg/png/gif, &lt;=2MB)</label>
        <input id="avatar" name="avatar" type="file" accept="image/*">
      </div>

      <div style="margin-top:14px">
        <button type="submit">Send</button>
      </div>
    </form>
  </div>
</body>
</html>
