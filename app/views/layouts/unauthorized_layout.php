<?php
// Default title
$title = isset($title) ? $title : 'Unauthorized Access';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($title) ?> - UCC Alumni Portal</title>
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
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/unauthorized.css">

</head>

<body>
  <!-- ✅ Fullscreen content - No card container -->
  <div class="unauthorized-content">
    <?php 
      if (isset($content) && file_exists($content)) {
          include $content;
      } else {
          echo '<div class="text-center text-muted py-5">⚠ No content found.</div>';
      }
    ?>
  </div>

  <!-- ✅ JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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

</body>
</html>