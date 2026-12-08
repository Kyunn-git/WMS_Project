<?php
session_start();
include 'database/connect_db.php';

$message="";
  if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $bookingref = $_POST['reference'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    $query = "INSERT INTO contact_queries(id,name,email,phone,booking_reference,subject,message,status,created_at)
    VALUES('','$name','$email','$phone','$bookingref','$subject','$message','new','')";

    if(mysqli_query($conn, $query)){
      $message = "Feedback recorded, thank you!";
    }
    else{
      $message ="error connecting to database! feedback not recorded!";
    }
  }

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

      <section class="form-card" aria-labelledby="formTitle" method="POST"> 
        <h2 id="formTitle">Send a message</h2>

        <form id="contactForm" method="post" action="contact.php" novalidate>   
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
              <input type="text" id="reference" name="reference" placeholder="BKN-1">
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

          <button class="btn" type="submit" name="submit">Send message</button>
          <?php echo($message);?>
        </form>

      </section>
    </div>

    <script>
    const form = document.getElementById('contactForm');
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

      const text = 'Thank you, ' + name + '. We will reply within 2 working days.';

      successText.textContent = text;
      openPopup(text);

      form.hidden = true;
      formSuccess.hidden = false;
      form.reset();
      counter.textContent = '0 / 500';

   form.addEventListener('submit', function (e) {
  if (!validate()) e.preventDefault();
});
  </script>

  </main>
</body>
</html>
