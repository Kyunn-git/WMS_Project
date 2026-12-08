<?php
    session_start();
    include 'database/connect_db.php';
$errors = [];
$old = ['name' => '', 'email' => '', 'phone' => '', 'reference' => '', 'subject' => '', 'message' => ''];
$allowedSubjects = ['Booking problem', 'Refund or cancellation', 'Payment issue', 'Feedback or suggestion', 'Other'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $key => $unused) {
        $old[$key] = trim($_POST[$key] ?? '');
    }

    if ($old['name'] === '' || mb_strlen($old['name']) > 100) {
        $errors['name'] = 'Please enter your name.';
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($old['email']) > 150) {
        $errors['email'] = 'Please enter a valid email.';
    }
    if ($old['phone'] !== '' && !preg_match('/^[0-9+\-\s]{9,15}$/', $old['phone'])) {
        $errors['phone'] = 'Please enter a valid phone number.';
    }
    if (mb_strlen($old['reference']) > 20) {
        $errors['reference'] = 'Booking reference is too long.';
    }
    if (!in_array($old['subject'], $allowedSubjects, true)) {
        $errors['subject'] = 'Please choose a subject.';
    }
    if ($old['message'] === '' || mb_strlen($old['message']) > 500) {
        $errors['message'] = 'Please enter a message (max 500 characters).';
    }

    if (empty($errors)) {
        $phone = $old['phone'] === '' ? null : $old['phone'];
        $ref   = $old['reference'] === '' ? null : $old['reference'];

        $stmt = $conn->prepare(
            'INSERT INTO contact_queries (name, email, phone, booking_reference, subject, message)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->bind_param('ssssss', $old['name'], $old['email'], $phone, $ref, $old['subject'], $old['message']);

        if ($stmt->execute()) {
            $stmt->close();
            $_SESSION['contact_sent_name'] = $old['name'];
            header('Location: contact.php?sent=1');
            exit;
        }
        $stmt->close();
        $errors['form'] = 'Something went wrong saving your message. Please try again.';
    }
}

$sent = isset($_GET['sent']) && isset($_SESSION['contact_sent_name']);
$sentName = '';
if ($sent) {
    $sentName = $_SESSION['contact_sent_name'];
    unset($_SESSION['contact_sent_name']); 
}

function e($v) { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>☕︎ Contact Us</title>
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/contact.css">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Limelight&family=PT+Serif:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
</head>
</head>
<body>
  <div id="navbar" style="z-index: 2;">
        <h1><a href="index.php">Coffee Roll</a></h1>
        <div class="navbuttons">
            <a href="Movies.php">Book</a>
            <a href="menu.php">Menu</a>
            <a href="contact.php">Contact Us</a>
            <a href="profile.php">Profile</a>

    </div>
    </div>
    <div id="navVertical" style="z-index: 2;">
        <span id="pullNav" onclick="toggleSidebar()">></span>
        <h1><a href="index.php">Coffee Roll</a></h1>
        <div class="navbuttonsV">
            <a href="Movies.php">Book</a>
            <a href="menu.php">Menu</a>
            <a href="contact.php">Contact Us</a>
            <a href="profile.php">Profile</a>

        </div>
    </div>
        <script src="navbar.js"></script>
  <main>
    <div class="page-head">
      <h1>Contact us</h1>
      <p>Problem with a booking, a refund request or feedback? Send us a message and we'll reply within 2 working days.</p>
    </div>

    <div class="contact-grid">
      <ul class="info-list">
        <li><h2>Visit us</h2><p>Watch Party Cafe</p></li>
        <li><h2>Call us</h2><p>+60 3-1234 5678<br>Daily, 10 AM to 10 PM</p></li>
        <li><h2>Email us</h2><p>support@watchpartycafe.example</p></li>
      </ul>

      <section class="form-card" aria-labelledby="formTitle">
        <h2 id="formTitle">Send a message</h2>

        <form id="contactForm" novalidate>
          <div class="field-row">
            <div class="field">
              <label for="name">Full name</label>
              <input type="text" id="name" name="name" autocomplete="name" placeholder="Enter your name" required>
              <span class="error-msg" id="nameError"></span>
            </div>
            <div class="field">
              <label for="email">Email</label>
              <input type="email" id="email" name="email" autocomplete="email" placeholder="you@example.com" required>
              <span class="error-msg" id="emailError"></span>
            </div>
          </div>

          <div class="field-row">
            <div class="field">
              <label for="phone">Phone <span class="opt">(optional)</span></label>
              <input type="tel" id="phone" name="phone" autocomplete="tel" placeholder="012-345 6789">
              <span class="error-msg" id="phoneError"></span>
            </div>
            <div class="field">
              <label for="reference">Booking reference <span class="opt">(optional)</span></label>
              <input type="text" id="reference" name="reference" placeholder="SHW-XXXXXXXX">
              <span class="error-msg" id="referenceError"></span>
            </div>
          </div>

          <div class="field">
            <label for="subject">Subject</label>
            <select id="subject" name="subject" required>
              <option value="">Choose a subject</option>
              <option>Booking problem</option>
              <option>Refund or cancellation</option>
              <option>Payment issue</option>
              <option>Feedback or suggestion</option>
              <option>Other</option>
            </select>
            <span class="error-msg" id="subjectError"></span>
          </div>

          <div class="field">
            <label for="message">Message</label>
            <textarea id="message" name="message" maxlength="500" placeholder="Tell us what happened" required></textarea>
            <div class="counter" id="counter">0 / 500</div>
            <span class="error-msg" id="messageError"></span>
          </div>

          <button class="btn" type="submit">Send message</button>
        </form>

      </section>
    </div>

    <script>
    const form = document.getElementById('contactForm');
    const formSuccess = document.getElementById('formSuccess');
    const successText = document.getElementById('successText');
    const newMessageBtn = document.getElementById('newMessageBtn');
    const popup = document.getElementById('popup');
    const popupText = document.getElementById('popupText');
    const popupClose = document.getElementById('popupClose');
    const messageBox = document.getElementById('message');
    const counter = document.getElementById('counter');

    messageBox.addEventListener('input', function () {
      counter.textContent = messageBox.value.length + ' / 500';
    });

    function setError(id, text) {
      document.getElementById(id).textContent = text;
    }

    function validate() {
      let ok = true;
      const name = document.getElementById('name').value.trim();
      const email = document.getElementById('email').value.trim();
      const phone = document.getElementById('phone').value.trim();
      const subject = document.getElementById('subject').value;
      const message = messageBox.value.trim();

      ['nameError', 'emailError', 'phoneError', 'referenceError', 'subjectError', 'messageError']
        .forEach(function (id) { setError(id, ''); });

      if (name === '') { setError('nameError', 'Please enter your name.'); ok = false; }
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        setError('emailError', 'Please enter a valid email.'); ok = false;
      }
      if (phone !== '' && !/^[0-9+\-\s]{9,15}$/.test(phone)) {
        setError('phoneError', 'Please enter a valid phone number.'); ok = false;
      }
      if (subject === '') { setError('subjectError', 'Please choose a subject.'); ok = false; }
      if (message === '') { setError('messageError', 'Please enter a message.'); ok = false; }

      return ok;
    }

    function openPopup(text) {
      popupText.textContent = text;
      popup.hidden = false;
      popupClose.focus();
    }

    function closePopup() {
      popup.hidden = true;
    }

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!validate()) return;

      const name = document.getElementById('name').value.trim();
      const text = 'Thank you, ' + name + '. We will reply within 2 working days.';

      successText.textContent = text;
      openPopup(text);

      form.hidden = true;
      formSuccess.hidden = false;
      form.reset();
      counter.textContent = '0 / 500';
    });

    newMessageBtn.addEventListener('click', function () {
      formSuccess.hidden = true;
      form.hidden = false;
    });

    popupClose.addEventListener('click', closePopup);
    popup.addEventListener('click', function (e) {
      if (e.target === popup) closePopup();
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && !popup.hidden) closePopup();
    });
  </script>

  </main>
</body>
</html>
