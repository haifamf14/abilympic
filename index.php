# Kraf Tangan Kita — Complete Website Files

Below are the full source files for the 5-page competition site. Copy each file into your project folder (preserve folders: `css/`, `js/`, `assets/`).

---

## File: `index.html`

```html
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Kraf Tangan Kita — Home</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header class="site-header">
    <div class="container header-inner">
      <img src="assets/logo.png" alt="Kraf Tangan Kita" class="logo">
      <nav class="main-nav" id="mainNav">
        <ul>
          <li><a href="index.html">Home</a></li>
          <li><a href="about.html">About Us</a></li>
          <li class="has-sub">
            <a href="products.html">Our Products ▾</a>
            <ul class="sub">
              <li><a href="products.html#batik">Batik</a></li>
              <li><a href="products.html#wood">Wood Carvings</a></li>
              <li><a href="products.html#pottery">Pottery</a></li>
            </ul>
          </li>
          <li><a href="contact.php">Contact Us</a></li>
        </ul>
      </nav>
      <button id="hamburger" class="hamburger" aria-label="Menu">☰</button>
    </div>
  </header>

  <main>
    <!-- Carousel -->
    <section class="hero">
      <div id="slider" class="swipe">
        <div class="swipe-wrap">
          <div class="slide">
            <img src="assets/slide1.jpg" alt="Artisan at work">
            <div class="slide-caption">
              <h2>Handmade Batik — Modern Touch</h2>
              <a class="btn" href="products.html">Explore Collection</a>
            </div>
          </div>
          <div class="slide">
            <img src="assets/slide2.jpg" alt="Wood carving">
            <div class="slide-caption">
              <h2>Master Wood Carvers</h2>
              <a class="btn" href="products.html">Explore Collection</a>
            </div>
          </div>
          <div class="slide">
            <img src="assets/slide3.jpg" alt="Pottery">
            <div class="slide-caption">
              <h2>Timeless Pottery Pieces</h2>
              <a class="btn" href="products.html">Explore Collection</a>
            </div>
          </div>
          <div class="slide">
            <img src="assets/slide4.jpg" alt="Workshop">
            <div class="slide-caption">
              <h2>Stories of Our Artisans</h2>
              <a class="btn" href="about.html">Meet Them</a>
            </div>
          </div>
        </div>
      </div>
      <div class="carousel-controls">
        <button id="prev">◀</button>
        <button id="next">▶</button>
      </div>
    </section>

    <!-- Artisan of the Month -->
    <section class="artisan container">
      <h3>Artisan of the Month</h3>
      <div class="artisan-card">
        <img src="assets/artisan1.jpg" alt="Artisan Aminah">
        <div>
          <h4>Aminah Binti Rahman</h4>
          <blockquote>"I learned batik from my grandmother — every motif tells a story."</blockquote>
        </div>
      </div>
    </section>

  </main>

  <footer class="site-footer">
    <div class="container footer-grid">
      <div>
        <h4>Navigation</h4>
        <ul>
          <li><a href="index.html">Home</a></li>
          <li><a href="about.html">About</a></li>
          <li><a href="products.html">Our Products</a></li>
          <li><a href="contact.php">Contact</a></li>
        </ul>
      </div>
      <div>
        <h4>Privacy & Policy</h4>
        <a href="policy.html">View Privacy Policy</a>
      </div>
      <div>
        <h4>Follow</h4>
        <a href="#">Facebook</a> · <a href="#">Instagram</a>
      </div>
    </div>
    <p class="copyright">&copy; 2025 Kraf Tangan Kita</p>
  </footer>

  <script src="js/jquery-3.7.1.js"></script>
  <script src="js/swipe.js"></script>
  <script src="js/script.js"></script>
</body>
</html>
```

---

## File: `about.html`

```html
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>About Us — Kraf Tangan Kita</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <!-- header same as index (for brevity keep same markup) -->
  <header class="site-header">
    <div class="container header-inner">
      <img src="assets/logo.png" alt="Kraf Tangan Kita" class="logo">
      <nav class="main-nav" id="mainNav">
        <ul>
          <li><a href="index.html">Home</a></li>
          <li><a href="about.html" class="active">About Us</a></li>
          <li class="has-sub"><a href="products.html">Our Products ▾</a>
            <ul class="sub">
              <li><a href="products.html#batik">Batik</a></li>
              <li><a href="products.html#wood">Wood Carvings</a></li>
              <li><a href="products.html#pottery">Pottery</a></li>
            </ul>
          </li>
          <li><a href="contact.php">Contact Us</a></li>
        </ul>
      </nav>
      <button id="hamburger2" class="hamburger" aria-label="Menu">☰</button>
    </div>
  </header>

  <main>
    <section class="page-banner" style="background-image:url('assets/about-banner.jpg')">
      <div class="container"><h1>About Us</h1></div>
    </section>

    <section class="container content">
      <h2>Our Story</h2>
      <p>Kraf Tangan Kita is a social enterprise... (replace with final text)</p>

      <h3>Meet Our Artisans</h3>
      <div class="grid artisans">
        <article class="artisan-profile">
          <img src="assets/artisan1.jpg" alt="Artisan 1">
          <h4>Aminah Rahman</h4>
          <p>Master of batik — 25 years experience.</p>
        </article>
        <article class="artisan-profile">
          <img src="assets/artisan2.jpg" alt="Artisan 2">
          <h4>Hassan Ali</h4>
          <p>Wood carving specialist.</p>
        </article>
        <article class="artisan-profile">
          <img src="assets/artisan3.jpg" alt="Artisan 3">
          <h4>Siti Nur</h4>
          <p>Pottery and glazing expert.</p>
        </article>
      </div>
    </section>
  </main>

  <footer class="site-footer"> <!-- same footer markup as index -->
    <div class="container footer-grid">
      <div>
        <h4>Navigation</h4>
        <ul>
          <li><a href="index.html">Home</a></li>
          <li><a href="about.html">About</a></li>
          <li><a href="products.html">Our Products</a></li>
          <li><a href="contact.php">Contact</a></li>
        </ul>
      </div>
      <div>
        <h4>Privacy & Policy</h4>
        <a href="policy.html">View Privacy Policy</a>
      </div>
      <div>
        <h4>Follow</h4>
        <a href="#">Facebook</a> · <a href="#">Instagram</a>
      </div>
    </div>
    <p class="copyright">&copy; 2025 Kraf Tangan Kita</p>
  </footer>

  <script src="js/jquery-3.7.1.js"></script>
  <script src="js/script.js"></script>
</body>
</html>
```

---

## File: `products.html`

```html
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Our Products — Kraf Tangan Kita</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <!-- header -->
  <header class="site-header">
    <div class="container header-inner">
      <img src="assets/logo.png" alt="Kraf Tangan Kita" class="logo">
      <nav class="main-nav" id="mainNav2">...</nav>
      <button id="hamburger3" class="hamburger" aria-label="Menu">☰</button>
    </div>
  </header>

  <main>
    <section class="page-banner" style="background-image:url('assets/products-banner.jpg')">
      <div class="container"><h1>Our Products</h1></div>
    </section>

    <section class="container products-grid" id="catalog">
      <!-- Sample product cards -->
      <article class="product-card" data-id="p1">
        <img src="assets/product-batik1.jpg" alt="Batik Scarf">
        <h4>Batik Scarf</h4>
        <p class="price">RM 120</p>
        <button class="view-details" data-product='{"id":"p1","title":"Batik Scarf","price":"RM 120","images":["assets/product-batik1.jpg","assets/product-batik1-2.jpg","assets/product-batik1-3.jpg"],"desc":"Hand-dyed batik scarf."}'>View Details</button>
      </article>

      <article class="product-card" data-id="p2">
        <img src="assets/product-wood1.jpg" alt="Wooden Bowl">
        <h4>Wooden Bowl</h4>
        <p class="price">RM 85</p>
        <button class="view-details" data-product='{"id":"p2","title":"Wooden Bowl","price":"RM 85","images":["assets/product-wood1.jpg","assets/product-wood1-2.jpg"],"desc":"Hand carved wooden bowl."}'>View Details</button>
      </article>

      <!-- add more cards as needed -->
    </section>

    <!-- Modal -->
    <div id="productModal" class="modal" aria-hidden="true">
      <div class="modal-content">
        <button class="modal-close" aria-label="Close">✖</button>
        <div class="modal-gallery" id="modalGallery"></div>
        <h3 id="modalTitle"></h3>
        <p id="modalDesc"></p>
        <p class="price" id="modalPrice"></p>
        <button id="addToCart" class="btn">Add to Cart</button>
      </div>
    </div>

  </main>

  <footer class="site-footer">...</footer>

  <script src="js/jquery-3.7.1.js"></script>
  <script src="js/script.js"></script>
</body>
</html>
```

---

## File: `contact.php`

```php
<?php
// Simple server-side handling for the contact form.
$errors = [];
$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['fullname'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $subject = trim($_POST['subject'] ?? '');
  $message = trim($_POST['message'] ?? '');

  if ($name === '') $errors[] = 'Full Name is required.';
  if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
  if ($message === '') $errors[] = 'Message is required.';

  if (!$errors) {
    // For the competition, we simulate sending. In a real site you'd mail or store the message.
    $success = true;
  }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Contact Us — Kraf Tangan Kita</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header class="site-header">...</header>
  <main>
    <section class="page-banner" style="background-image:url('assets/contact-banner.jpg')">
      <div class="container"><h1>Contact Us</h1></div>
    </section>

    <section class="container contact-form">
      <?php if ($errors): ?>
        <div class="form-errors">
          <ul>
            <?php foreach ($errors as $e) echo "<li>".htmlspecialchars($e)."</li>"; ?>
          </ul>
        </div>
      <?php endif; ?>

      <?php if ($success): ?>
        <div class="form-success">Thank you — your message has been received.</div>
      <?php else: ?>
      <form id="contactForm" method="post" action="contact.php" novalidate>
        <label>Full Name*<input type="text" name="fullname" value="<?= htmlspecialchars($name ?? '') ?>" required></label>
        <label>Email*<input type="email" name="email" value="<?= htmlspecialchars($email ?? '') ?>" required></label>
        <label>Subject<input type="text" name="subject" value="<?= htmlspecialchars($subject ?? '') ?>"></label>
        <label>Message*<textarea name="message" required><?= htmlspecialchars($message ?? '') ?></textarea></label>
        <button type="submit" class="btn">Send Message</button>
      </form>
      <?php endif; ?>

      <div class="map-placeholder">
        <img src="assets/map.png" alt="Workshop location map">
      </div>
    </section>
  </main>
  <footer class="site-footer">...</footer>
  <
```
