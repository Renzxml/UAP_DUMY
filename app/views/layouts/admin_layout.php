<?php
// ✅ Default title and flags
$title = isset($title) ? $title : 'Admin';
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

  <!-- ✅ Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

  <!-- ✅ Custom CSS -->
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/admin.css">
  
  <!-- ✅ Dynamic Theme CSS -->
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/theme.php">

  <!-- ✅ SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- ✅ Tailwind (optional, if used) -->
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-light d-flex flex-column min-vh-100">

  <!-- ✅ Layout: Sidebar + Main content -->
  <div class="d-flex" style="min-height: 100vh;">
    
    <!-- Sidebar -->
    <aside class="admin-sidebar fixed-sidebar">
      <?php include __DIR__ . '/admin_sidebar.php'; ?>
    </aside>

    <!-- Main content -->
    <main class="flex-grow-1 p-4">
      <?php 
        if (isset($content) && file_exists($content)) {
            include $content;
        } else {
            echo "<div class='text-center text-muted'>⚠ No content found.</div>";
        }
      ?>
    </main>
  </div>

  <!-- ✅ JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="<?= BASE_URL ?>/js/script.js"></script>
  <script src="<?= BASE_URL ?>/js/digitalid.js"></script>

  <!-- ✅ Flash Message -->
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