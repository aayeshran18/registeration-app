<?php
// submit.php - Save form data to CSV and display success message
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  header("Location: index.html");
  exit;
}

// Helper function: safely get POST values
function post($key) {
  return isset($_POST[$key]) ? trim($_POST[$key]) : '';
}

$fullname = post('fullname');
$email = post('email');
$phone = post('phone');
$gender = post('gender');
$course = post('course');
$address = post('address');

$filePath = __DIR__ . "/data.csv";

// Ensure file exists or create it
if (!file_exists($filePath)) {
  file_put_contents($filePath, "");
}

$ok = false;
$fp = fopen($filePath, "a");

if ($fp !== false) {
  // If file is empty, add header row
  if (filesize($filePath) === 0) {
    fputcsv($fp, ["Full Name", "Email", "Phone", "Gender", "Course", "Address"]);
  }

  // Save the submitted data
  fputcsv($fp, [$fullname, $email, $phone, $gender, $course, $address]);
  fclose($fp);
  $ok = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Registration Result</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <main class="container">
    <div class="card">
      <?php if ($ok): ?>
        <h1>Registration Successful ✅</h1>
        <div class="output">
          <p><strong>Full Name:</strong> <?= htmlspecialchars($fullname) ?></p>
          <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
          <p><strong>Phone:</strong> <?= htmlspecialchars($phone) ?></p>
          <p><strong>Gender:</strong> <?= htmlspecialchars($gender) ?></p>
          <p><strong>Course:</strong> <?= htmlspecialchars($course) ?></p>
          <p><strong>Address:</strong><br><?= nl2br(htmlspecialchars($address)) ?></p>
        </div>
      <?php else: ?>
        <h1>⚠️ Error</h1>
        <p>Unable to save your registration. Please check file permissions on <code>data.csv</code>.</p>
      <?php endif; ?>
      <a href="index.html"><button>Back to Form</button></a>
    </div>

    <footer>
      <p>Created by <strong>Rana Musthafa</strong> (USN: 4JK23CS081)</p>
      <p>AJ Institute of Engineering and Technology — Computer Science Department</p>
    </footer>
  </main>
</body>
</html>
