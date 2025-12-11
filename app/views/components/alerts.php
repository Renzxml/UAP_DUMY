<?php if (!empty($_SESSION['success'])): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Success',
    text: "<?= htmlspecialchars($_SESSION['success']) ?>",
    showConfirmButton: false,
    timer: 2000
});
</script>
<?php unset($_SESSION['success']); ?>
<?php endif; ?>


<?php if (!empty($_SESSION['error'])): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Error',
    text: "<?= htmlspecialchars($_SESSION['error']) ?>",
    showConfirmButton: true
});
</script>
<?php unset($_SESSION['error']); ?>
<?php endif; ?>


<?php if (!empty($errors) && is_array($errors)): ?>
<script>
Swal.fire({
    icon: 'warning',
    title: 'Validation Error',
    html: `<?= implode('<br>', array_map('htmlspecialchars', $errors)) ?>`
});
</script>
<?php endif; ?>
