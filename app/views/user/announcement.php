<div class="container py-5">
    <div class="row">
        <!-- Left side: Announcements -->
        <div class="col-lg-8">
       <h2 class="fw-bold mb-4" style="font-size: 30px;" >Announcements</h2>


            <?php if (!empty($announcements)): ?>
                <?php foreach ($announcements as $a): ?>
                    <div class="card mb-4 shadow-sm" role="button" data-bs-toggle="modal" data-bs-target="#announcement<?= $a['id'] ?>">
                        <div class="card-body">
                            <h5 class="fw-bold text-success mb-1"><?= htmlspecialchars($a['title']) ?></h5>
                            <small class="text-muted d-block mb-2"><?= date('M d, Y', strtotime($a['created_at'])) ?></small>
                            <p class="mb-3">
                                <?= nl2br(htmlspecialchars(substr($a['content'], 0, 120))) ?>...
                            </p>

                            <?php 
                            $imagePath = !empty($a['image'])
                                ? BASE_URL . htmlspecialchars($a['image'])
                                : BASE_URL . "/images/b&wucc.jpg";
                            ?>
                            <img src="<?= $imagePath ?>" alt="<?= htmlspecialchars($a['title']) ?>" class="img-fluid rounded">
                        </div>
                    </div>

                    <!-- Modal for this announcement -->
                    <div class="modal fade" id="announcement<?= $a['id'] ?>" tabindex="-1" aria-labelledby="announcementLabel<?= $a['id'] ?>" aria-hidden="true" data-bs-backdrop="false">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold" id="announcementLabel<?= $a['id'] ?>">
                                        <?= htmlspecialchars($a['title']) ?>
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <img src="<?= $imagePath ?>" class="img-fluid rounded mb-3" alt="<?= htmlspecialchars($a['title']) ?>">
                                    <small class="text-muted d-block mb-2"><?= date('M d, Y', strtotime($a['created_at'])) ?></small>
                                    <p><?= nl2br(htmlspecialchars($a['content'])) ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

                <!-- ✅ Pagination -->
                <?php if (!empty($totalPages) && $totalPages > 1): ?>
                    <nav aria-label="Announcements pagination">
                        <ul class="pagination justify-content-center mt-4">
                            <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                                <a class="page-link" href="<?= BASE_URL ?>/?url=user/announcement&p=<?= $page - 1 ?>">&laquo;</a>
                            </li>

                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                                    <a class="page-link" href="<?= BASE_URL ?>/?url=user/announcement&p=<?= $i ?>"> <?= $i ?> </a>
                                </li>
                            <?php endfor; ?>

                            <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                                <a class="page-link" href="<?= BASE_URL ?>/?url=user/announcement&p=<?= $page + 1 ?>">&raquo;</a>
                            </li>
                        </ul>
                    </nav>
                <?php endif; ?>

            <?php else: ?>
                <p class="text-muted">No announcements available.</p>
            <?php endif; ?>
        </div>

        <!-- Right side: Latest Posts -->
        <div class="col-lg-4">
            <h4 class="fw-bold mb-3">Latest Posts</h4>
            <div class="list-group">
                <?php if (!empty($latestPosts)): ?>
                    <?php foreach ($latestPosts as $i => $post): ?>
                        <a href="#" class="list-group-item list-group-item-action d-flex align-items-start" data-bs-toggle="modal" data-bs-target="#announcement<?= $post['id'] ?>">
                            <span class="fw-bold text-success me-2"><?= $i + 1 ?></span>
                            <div>
                                <p class="mb-0 fw-semibold"><?= htmlspecialchars($post['title']) ?></p>
                                <small class="text-muted"><?= date('M d, Y', strtotime($post['created_at'])) ?></small>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted">No latest posts.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php if (isset($_GET['id']) && is_numeric($_GET['id'])): ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const modalId = "announcement<?= intval($_GET['id']) ?>";
    const targetModal = document.getElementById(modalId);
    if (targetModal) {
        const modal = new bootstrap.Modal(targetModal);
        modal.show();
        // Optional: scroll to modal area
        targetModal.scrollIntoView({ behavior: "smooth", block: "center" });
    }
});
</script>
<?php endif; ?>