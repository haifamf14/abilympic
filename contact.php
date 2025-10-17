<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us | Kraf Tangan Kita</title>
  <link rel="stylesheet" href="style.css">
  <script src="js/jquery-3.7.1.js"></script>
  <script src="js/javascript.js"></script>
</head>
<body>
<header>
  <div class="logo">Kraf Tangan Kita</div>
  <nav class="main-nav">
    <ul>
      <li><a href="index.html">Home</a></li>
      <li><a href="about.html">About Us</a></li>
      <li><a href="products.html">Our Products</a></li>
      <li><a href="contact.php" class="active">Contact Us</a></li>
    </ul>
  </nav>
  <div id="hamburger">☰</div>
</header>

<main>
  <section class="banner">
    <img src="images/contact-banner.jpg" alt="Contact Banner">
    <h1>Contact Us</h1>
  </section>

  <section class="contact-section">
    <form id="contactForm" method="post" action="">
      <label>Full Name* <input type="text" name="fullname" required></label>
      <label>Email* <input type="email" name="email" required></label>
      <label>Subject <input type="text" name="subject"></label>
      <label>Message* <textarea name="message" required></textarea></label>
      <button type="submit" name="submit">Send Message</button>
    </form>

    <?php
      if(isset($_POST['submit'])){
        $name = trim($_POST['fullname']);
        $email = trim($_POST['email']);
        $message = trim($_POST['message']);
        if($name && filter_var($email,FILTER_VALIDATE_EMAIL) && $message){
          echo "<p class='success'>Thank you $name! Your message has been received.</p>";
        } else {
          echo "<p class='error'>Please fill all required fields correctly.</p>";
        }
      }
    ?>

    <div class="map">
      <img src="images/map.jpg" alt="Workshop Location Map">
    </div>
  </section>
</main>

<footer>
  <div class="footer-links">
    <a href="index.html">Home</a> |
    <a href="about.html">About</a> |
    <a href="policy.html">Privacy Policy</a>
  </div>
  <p>© 2025 Kraf Tangan Kita</p>
</footer>
</body>
</html>
