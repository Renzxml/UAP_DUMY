<section class="my-5">
  <div class="container-fluid custom-container">
             <h2 class="fw-bold mb-4" style="font-size: 30px;" >Events</h2>
    <div class="row">
      <!-- Main Event Cards -->
      <div class="col-lg-9">
        <div class="row g-4">
          <?php if (!empty($events)) : ?>
            <?php foreach ($events as $event): ?>
              <?php 
                $imagePath = !empty($event['image']) 
                  ? htmlspecialchars($event['image']) 
                  : '../images/b&wucc.jpg';
              ?>
              <div class="col-md-4">
                <button class="card h-100 shadow-sm text-start w-100"
                  data-bs-toggle="modal"
                  data-bs-target="#eventModal"
                  data-id="<?= $event['id'] ?>"
                  data-title="<?= htmlspecialchars($event['title']) ?>"
                  data-type="<?= htmlspecialchars($event['type']) ?>"
                  data-image="<?= $imagePath ?>"
                  data-content="<?= htmlspecialchars($event['content']) ?>"
                  style="background:transparent; cursor:pointer;">
                  <div class="card-body">
                    <small class="text-muted text-success"><?= htmlspecialchars($event['type']) ?></small>
                    <h5 class="card-title mt-2 text-success"><?= htmlspecialchars($event['title']) ?></h5>

                    <div class="ratio ratio-16x9 mb-3 bg-light d-flex align-items-center justify-content-center">
                      <img src="<?= $imagePath ?>" alt="Event Image" class="img-fluid rounded">
                    </div>

                    <p class="card-text text-truncate"><?= htmlspecialchars($event['content']) ?></p>
                    <small class="text-muted d-block">Posted: <?= date("M d, Y", strtotime($event['created_at'])) ?></small>
                  </div>

                  <div class="card-footer d-flex justify-content-between">
                    <div>
                      <i class="bi bi-plus me-2"></i>
                      <i class="bi bi-share me-2"></i>
                      <i class="bi bi-pin"></i>
                    </div>
                    <i class="bi bi-three-dots"></i>
                  </div>
                </button>
              </div>
            <?php endforeach; ?>

            <!-- ✅ Pagination -->
            <?php if (!empty($totalPages) && $totalPages > 1): ?>
              <div class="col-12">
                <nav aria-label="Events pagination">
                  <ul class="pagination justify-content-center mt-4">
                    <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                      <a class="page-link" href="<?= BASE_URL ?>/?url=user/events&p=<?= $page - 1 ?>">&laquo;</a>
                    </li>

                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                      <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                        <a class="page-link" href="<?= BASE_URL ?>/?url=user/events&p=<?= $i ?>"> <?= $i ?> </a>
                      </li>
                    <?php endfor; ?>

                    <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                      <a class="page-link" href="<?= BASE_URL ?>/?url=user/events&p=<?= $page + 1 ?>">&raquo;</a>
                    </li>
                  </ul>
                </nav>
              </div>
            <?php endif; ?>

          <?php else : ?>
            <p class="text-muted">No events found.</p>
          <?php endif; ?>
        </div>
      </div>

      <!-- Sidebar (Recent Posts) -->
  </div>
</section>

<!-- Event Modal -->
<div class="modal fade" id="eventModal" tabindex="-1" aria-labelledby="eventModalLabel" aria-hidden="true" data-bs-backdrop="false">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title text-success" id="eventModalLabel">Event Title</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <small class="text-muted d-block mb-2" id="eventType"></small>
        <div class="mb-3 text-center">
          <img src="" alt="Event Image" id="eventImage" class="img-fluid rounded">
        </div>
        <p id="eventContent"></p>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const eventModal = document.getElementById('eventModal');
  const defaultImage = "../images/b&wucc.jpg";

  // Function to open modal with specific data
  function openEventModal(button) {
    const title = button.getAttribute('data-title');
    const type = button.getAttribute('data-type');
    const image = button.getAttribute('data-image');
    const content = button.getAttribute('data-content');

    document.getElementById('eventModalLabel').textContent = title;
    document.getElementById('eventType').textContent = type;
    document.getElementById('eventContent').textContent = content;

    const eventImage = document.getElementById('eventImage');
    eventImage.src = (image && image.trim() !== "") ? image : defaultImage;

    const modal = new bootstrap.Modal(eventModal);
    modal.show();
  }

  // Normal click trigger for buttons
  eventModal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    if (button) openEventModal(button);
  });

  // Auto-open logic if redirected with ?id=
  const params = new URLSearchParams(window.location.search);
  const eventId = params.get('id');

  if (eventId) {
    const targetButton = document.querySelector(`[data-id="${eventId}"]`);
    if (targetButton) {
      // Wait a bit to ensure DOM fully renders before opening
      setTimeout(() => openEventModal(targetButton), 500);
    }
  }
});
</script>