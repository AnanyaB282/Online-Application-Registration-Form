<?php
$submitted = false;
$errors = [];
$data = ['name'=>'','email'=>'','phone'=>'','gender'=>'','dob'=>'','course'=>'','address'=>''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $key => $value) {
        $data[$key] = trim($_POST[$key] ?? '');
    }
    if ($data['name'] === '') $errors[] = 'Name is required.';
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if (!preg_match('/^[0-9]{10}$/', $data['phone'])) $errors[] = 'Phone number must contain exactly 10 digits.';
    if ($data['gender'] === '') $errors[] = 'Please select your gender.';
    if ($data['course'] === '') $errors[] = 'Please select a course.';
    if ($data['address'] === '') $errors[] = 'Address is required.';
    $submitted = empty($errors);
}
function h($value) { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Registration</title><link rel="stylesheet" href="style.css">
</head>
<body>
<header class="top"><div class="wrap"><div class="logo">Campus<span>Connect</span></div><p>Online Student Application Portal</p></div></header>
<main class="wrap main">
<?php if ($submitted): ?>
  <section class="success-card">
    <div class="success-icon">✓</div><p class="tag">APPLICATION RECEIVED</p>
    <h1>Registration Successful!</h1>
    <p class="sub">Thank you, <?= h($data['name']) ?>. Your submitted information is displayed below.</p>
    <div class="details">
      <?php foreach (['name'=>'Full Name','email'=>'Email Address','phone'=>'Phone Number','gender'=>'Gender','dob'=>'Date of Birth','course'=>'Course','address'=>'Address'] as $key=>$label): ?>
        <div><span><?= h($label) ?></span><strong><?= h($data[$key] ?: 'Not provided') ?></strong></div>
      <?php endforeach; ?>
    </div>
    <button class="button" onclick="window.print()">Print application</button>
    <a class="text-link" href="index.php">Submit another response</a>
  </section>
<?php else: ?>
  <section class="form-card">
    <div class="heading"><p class="tag">STUDENT ENROLLMENT</p><h1>Application Form</h1><p class="sub">Please fill in the details carefully and submit the form.</p></div>
    <?php if ($errors): ?><div class="errors"><strong>Please correct the following:</strong><ul><?php foreach ($errors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form id="registrationForm" method="post" action="index.php" novalidate>
      <div class="grid">
        <label>Full Name <input type="text" name="name" placeholder="Enter your full name" value="<?= h($data['name']) ?>" required></label>
        <label>Email Address <input type="email" name="email" placeholder="name@example.com" value="<?= h($data['email']) ?>" required></label>
        <label>Phone Number <input type="tel" name="phone" maxlength="10" placeholder="10-digit mobile number" value="<?= h($data['phone']) ?>" required></label>
        <label>Date of Birth <input type="date" name="dob" value="<?= h($data['dob']) ?>"></label>
        <label>Gender <select name="gender" required><option value="">Select gender</option><?php foreach (['Female','Male','Other','Prefer not to say'] as $g): ?><option <?= $data['gender']===$g?'selected':'' ?>><?= h($g) ?></option><?php endforeach; ?></select></label>
        <label>Course Applied For <select name="course" required><option value="">Select course</option><?php foreach (['Computer Science','Information Science','Electronics and Communication','Mechanical Engineering','Civil Engineering','Other'] as $c): ?><option <?= $data['course']===$c?'selected':'' ?>><?= h($c) ?></option><?php endforeach; ?></select></label>
        <label class="full">Address <textarea name="address" rows="3" placeholder="Enter your address" required><?= h($data['address']) ?></textarea></label>
      </div>
      <label class="agree"><input type="checkbox" id="agree" required> I confirm that the information provided is correct.</label>
      <button class="button" type="submit">Submit Application <span>→</span></button>
      <p class="privacy">Demo application form for academic use. Information is processed for this page only and is not stored in a database.</p>
    </form>
  </section>
<?php endif; ?>
</main>
<footer><div class="wrap">© <span id="year"></span> CampusConnect · Student Registration Demo</div></footer>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script><script src="script.js"></script>
</body></html>
