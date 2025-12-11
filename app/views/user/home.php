<section id="landing">
    <div class="ratio ratio-21x9">
    <img src="<?= BASE_URL ?>/images/b&wucc.jpg" 
                 class="w-100 h-100 object-fit-cover" 
                 alt="UCC Campus">

        <!-- Overlay content -->
        <div class="overlay-content">
            <img src="<?= BASE_URL ?>/images/logo.png" alt="UCC Logo">
            <div class="d-flex flex-column justify-content-center">
                <h2 class="fw-bold display-5">The University of Caloocan City</h2>
                <p class="fs-5">
                    The University of Caloocan City (abbreviated as UCC) is a public-type local 
                    university established in 1971 and formerly called Caloocan City Community 
                    College and Caloocan City Polytechnic College. Its south campus is located 
                    at Biglang Awa St., Grace Park East, 12th Avenue, Caloocan, Metro Manila, 
                    Philippines (also known as EDSA/Biglang Awa Campus) and the north campuses 
                    are Camarin Business Campus, Congressional Campus, and Engineering Campus 
                    (Barangay 176, Bagong Silang).
                </p>
            </div>
        </div>
    </div>
</section>




<!-- Announcements Section -->
<section id="announcements" class="py-5 text-center" style="background-color: #D4EDDA">
    <div class="container">

        <!-- Section Title -->
        <h2 class="fw-bold text-success" style="font-size: 3rem;">Announcements</h2>
        <p class="text-muted mb-5">
            Stay informed with the latest updates! Keep up with everything that’s happening—
            explore our news and announcements now.
        </p>

        <!-- Announcement Cards -->
        <div class="row g-4">
            <?php if (!empty($announcements)): ?>
                <?php foreach ($announcements as $a): ?>
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm">

                            <!-- Announcement Image (with fallback to ../public/images/b&wucc.jpg) -->
                            <?php 
                                $imagePath = !empty($a['image']) 
                                    ? BASE_URL . htmlspecialchars($a['image']) 
                                    : '../images/b&wucc.jpg'; 
                            ?>
                            <img src="<?= $imagePath ?>"
                                 alt="Announcement Image"
                                 class="card-img-top rounded mb-3"
                                 style="height: 250px; object-fit: cover;">

                            <!-- Announcement Body -->
                            <div class="card-body text-start">
                                <h5 class="fw-bold text-success">
                                    <?= htmlspecialchars($a['title']) ?>
                                </h5>
                                <p class="text-muted mb-1">
                                    <?= date('M d, Y', strtotime($a['created_at'])) ?>
                                </p>
                                <p class="card-text">
                                    <?= htmlspecialchars(substr($a['content'], 0, 100)) ?>...
                                </p>
                                  <a href="<?= BASE_URL ?>/?url=user/announcement&id=<?= $a['id'] ?>"
                                    class="btn btn-success rounded-pill px-4 fw-bold">
                                      Continue Reading
                                  </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-muted">No announcements available at the moment.</p>
            <?php endif; ?>
        </div>

        <!-- View All Button -->
        <div class="mt-5">
            <a href="<?= BASE_URL ?>/?url=user/announcement"
               class="btn btn-success rounded-pill px-4 fw-bold">
                View all Announcements
            </a>
        </div>

    </div>
</section>



<section id="events" class="py-5 bg-light">
  <div class="container-fluid">
<h2 class="fw-bold text-success text-center mb-5" style="font-size: 3rem;">Events</h2>

    <div class="swiper mySwiper">
      <div class="swiper-wrapper">
        <?php if (!empty($events)): ?>
          <?php
            // ✅ If fewer than 3 events, duplicate until there are at least 3 slides
            while (count($events) < 4) {
              $events = array_merge($events, $events);
            }
          ?>

          <?php foreach ($events as $event): ?>
            <div class="swiper-slide">
              <div class="card shadow-sm border-0 text-center">
                <img
                  src="<?= !empty($event['image']) ? htmlspecialchars($event['image']) : '/images/b&wucc.jpg' ?>"
                  class="card-img-top"
                  alt="<?= htmlspecialchars($event['title']) ?>"
                >
                <div class="card-body">
                  <h5 class="fw-bold text-success"><?= htmlspecialchars($event['title']) ?></h5>
                  <small class="text-muted d-block">
                    <?= date('M d, Y', strtotime($event['created_at'])) ?>
                  </small>
                  <p class="small">
                    <?= htmlspecialchars(substr($event['content'], 0, 100)) ?>...
                  </p>
                  <a href="<?= BASE_URL ?>/?url=user/events&id=<?= $event['id'] ?>"
                    class="btn btn-success px-4 rounded-pill fw-bold">
                    Continue Reading
                  </a>

                </div>
              </div>
            </div>
          <?php endforeach; ?>

        <?php else: ?>
          <div class="swiper-slide text-center text-muted py-5">
            <p>No events available at the moment.</p>
          </div>
        <?php endif; ?>
      </div>

      <!-- Swiper Arrows -->
      <div class="swiper-button-prev"></div>
      <div class="swiper-button-next"></div>
    </div>
        <!-- View All Button -->
    <div class="mt-5 text-center">
      <a href="<?= BASE_URL ?>/?url=guest/events"
         class="btn btn-success rounded-pill px-4 fw-bold">
          View all Events
      </a>
    </div>
  </div>
</section>


<section id="hardware" class="py-6" style="background-color: #F8F9FA;">
          <div class="container-fluid px-5">
            <div class="row align-items-center">
              
              <!-- Left: 3D Model -->
        <div class="col-lg-7 text-center mb-5 mb-lg-0">
          <div class="ratio ratio-16x9 shadow rounded-4 overflow-hidden" style="min-height: 500px;">
            <img 
              src="images/prototype.png" 
              alt="Hardware Prototype" 
              class="w-100 h-100 object-fit-cover">
          </div>
        </div>


      <!-- Right: Description -->
      <div class="col-lg-5 ps-lg-5">
        <h2 class="fw-bold text-success display-4 mb-4">Our Hardware</h2>
        <p class="fs-4 text-muted">
          The hardware is the bridge between your <strong>Digital ID</strong> 
          and the school’s access system. Built for security, reliability, 
          and ease of use, it ensures that Alumni's can enter 
          seamlessly even without their physical ID and also provides step by step procedure
          on Documents Requests.
        </p>
        <p class="fs-5 text-muted">
          Simply present your Digital ID QR code to the camera, and your 
          entry will be <strong>instantly scanned and logged</strong>.
        </p>
      </div>

    </div>
  </div>
</section>



<section id="digitalid" class="py-5" style="background-color: #D4EDDA">
  <div class="container">
    <div class="row align-items-center">
      
      <!-- Left: Title + Description -->
      <div class="col-md-6 text-center text-md-start mb-4 mb-md-0">
        <h2 class="fw-bold text-success display-5">Digital ID</h2>
        <p class="fs-4 text-muted">
          The purpose of this Digital ID is to provide access when you forget or leave your physical ID at home. You can use this web application to access your ID and enter the school using the QR code displayed on the Digital ID. Simply present it to the hardware camera, and it will scan and log your entry.
        </p>
      </div>

      <!-- Right: Flip Card + Buttons -->
      <div class="col-md-6 text-center" style="margin-top: 100px;">
        <div class="d-flex flex-column align-items-center">
          <!-- Flip Card -->
          <div class="flip-card mb-3" id="digitalIdCard">
            <div class="flip-card-inner">
              <!-- Front -->
              <div class="flip-card-front">
                <img src="images/newfrontid.png" alt="Digital ID Front">
              </div>
              <!-- Back -->
              <div class="flip-card-back">
                <img src="images/newbackid.png" alt="Digital ID Back">
              </div>
            </div>
          </div>

          <!-- Buttons -->
          <div style="margin-top: 70px;">
            <button id="btnFront" class="btn btn-success btn-lg rounded-pill px-5 fw-bold me-3" onclick="showFront()">Front</button>
            <button id="btnBack" class="btn btn-outline-success btn-lg rounded-pill px-5 fw-bold" onclick="showBack()">Back</button>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>



<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.bundle.min.js"></script>