<?php
// Default title and flags
$title = isset($title) ? $title : 'User Panel';
$showFooter = isset($showFooter) ? $showFooter : true;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($title) ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <link rel="icon" href="<?= BASE_URL ?>/images/ucc_fav.ico" type="image/x-icon">
  
  <!-- ✅ Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- ✅ Swiper CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- ✅ Custom CSS -->
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/landing_page.css">
  
  <!-- ✅ Dynamic Theme CSS -->
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/theme.php">
  
  <!-- ✅ Enhanced Guest UI -->
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/guest_enhanced.css">
</head>

<body class="bg-light d-flex flex-column min-vh-100">

  <!-- ✅ Navbar -->
  <div class="orange-strip"></div>
  <div class="navbar-wrapper">
    <?php include __DIR__ . '/guest_navbar.php'; ?>
  </div>

  <!-- ✅ Main content -->
  <main id="main-content" class="flex-grow-1 p-0">
    <?php 
      if (isset($content) && file_exists($content)) {
          include $content;
      } else {
          echo "<div class='text-center text-muted py-5'>⚠ No content found.</div>";
      }
    ?>
  </main>

  <!-- ✅ Footer -->
  <?php if ($showFooter): ?>
    <?php include __DIR__ . '/guest_footer.php'; ?>
  <?php endif; ?>

  <!-- ✅ Scroll to Top Button -->
  <div class="scroll-to-top" id="scrollToTop">
    <i class="fas fa-arrow-up"></i>
  </div>

  <!-- ✅ JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="<?= BASE_URL ?>/js/script.js"></script>
  <script src="<?= BASE_URL ?>/js/digitalid.js"></script>

  <!-- ✅ Flash Messages -->
  <?php if (!empty($_SESSION['flash'])): ?>
    <script>
      Swal.fire({
        icon: 'success',
        title: 'Success',
        text: <?= json_encode($_SESSION['flash']) ?>,
        timer: 2500,
        showConfirmButton: false
      });
    </script>
    <?php unset($_SESSION['flash']); ?>
  <?php endif; ?>

  <!-- ✅ Alerts Component -->
  <?php include __DIR__ . '/../components/alerts.php'; ?>

  <!-- ✅ Enhanced UI Scripts -->
  <script>
    // Scroll to Top Button
    const scrollToTopBtn = document.getElementById('scrollToTop');
    
    window.addEventListener('scroll', () => {
      if (window.pageYOffset > 300) {
        scrollToTopBtn.classList.add('show');
      } else {
        scrollToTopBtn.classList.remove('show');
      }
    });
    
    scrollToTopBtn.addEventListener('click', () => {
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    });

    // Navbar Scroll Effect
    const navbar = document.querySelector('.navbar-wrapper');
    window.addEventListener('scroll', () => {
      if (window.pageYOffset > 50) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });

    // Smooth Scroll for Anchor Links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        if (href !== '#' && document.querySelector(href)) {
          e.preventDefault();
          document.querySelector(href).scrollIntoView({
            behavior: 'smooth'
          });
        }
      });
    });

    // Add animation on scroll
    const observerOptions = {
      threshold: 0.1,
      rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.style.opacity = '1';
          entry.target.style.transform = 'translateY(0)';
        }
      });
    }, observerOptions);

    // Observe cards and sections
    document.querySelectorAll('.card, .section').forEach(el => {
      el.style.opacity = '0';
      el.style.transform = 'translateY(20px)';
      el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
      observer.observe(el);
    });
  </script>

</body>
</html>