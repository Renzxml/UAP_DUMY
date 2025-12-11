<?php require_once __DIR__ . '/../../config/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>UCC Alumni Info Board</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
  html, body {
    margin: 0;
    padding: 0;
    height: 100%;
    overflow: hidden;
    font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    background: #000;
  }

  .slideshow {
    position: fixed;
    top: 0; 
    left: 0;
    width: 100%;
    height: 100%;
  }

  .slide {
    position: absolute;
    top: 0; 
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    transition: opacity 0.8s ease-in-out;
  }

  .slide.active {
    opacity: 1;
    z-index: 1;
  }

  /* Minimal Navigation */
  .nav {
    position: absolute;
    bottom: 30px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 12px;
    z-index: 999;
    background: rgba(0,0,0,0.7);
    padding: 12px 20px;
    border-radius: 25px;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.1);
  }

  .nav button {
    background: rgba(255,255,255,0.9);
    border: none;
    padding: 10px 20px;
    border-radius: 20px;
    cursor: pointer;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
    color: #333;
  }

  .nav button:hover {
    background: white;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
  }

  /* Minimal Floating Icons */
  .floating-icons {
    position: fixed;
    top: 50%;
    right: 20px;
    transform: translateY(-50%);
    display: flex;
    flex-direction: column;
    gap: 12px;
    z-index: 999;
  }

  .floating-icons button {
    background: rgba(255,255,255,0.9);
    border: none;
    padding: 14px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 1.2em;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.2);
    color: #333;
  }

  .floating-icons button:hover {
    background: white;
    transform: scale(1.1);
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
  }

  /* Progress Indicator */
  .progress-indicator {
    position: absolute;
    top: 30px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 8px;
    z-index: 999;
  }

  .progress-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: rgba(255,255,255,0.3);
    transition: all 0.3s ease;
  }

  .progress-dot.active {
    background: white;
    transform: scale(1.2);
  }

  /* Minimal Info Modal */
  .info-modal {
    position: fixed;
    top: 0; 
    left: 0;
    width: 100%; 
    height: 100%;
    background: rgba(0,0,0,0.8);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 1000;
    backdrop-filter: blur(5px);
  }

  .info-modal.active {
    display: flex;
  }

  .info-content {
    background: white;
    padding: 40px;
    border-radius: 20px;
    max-width: 400px;
    text-align: center;
    box-shadow: 0 20px 40px rgba(0,0,0,0.3);
  }

  .info-content h2 {
    margin: 0 0 20px 0;
    color: #333;
    font-weight: 700;
  }

  .info-content p {
    color: #666;
    line-height: 1.6;
    margin-bottom: 25px;
  }

  .close-info {
    background: #333;
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 25px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.3s ease;
  }

  .close-info:hover {
    background: #555;
    transform: translateY(-1px);
  }

  /* Slide counter */
  .slide-counter {
    position: absolute;
    top: 30px;
    right: 30px;
    color: white;
    font-size: 14px;
    font-weight: 600;
    z-index: 999;
    background: rgba(0,0,0,0.5);
    padding: 8px 16px;
    border-radius: 20px;
    backdrop-filter: blur(10px);
  }
</style>
</head>
<body>

<div class="slideshow">
  <div class="slide active" id="slide0">
    <?php include 'homepage.php'; ?>
  </div>
  <div class="slide" id="slide1">
    <?php include 'announcement.php'; ?>
  </div>
  <div class="slide" id="slide2">
    <?php include 'events.php'; ?>
  </div>
</div>

<!-- Progress Indicator -->
<div class="progress-indicator">
  <div class="progress-dot active" data-slide="0"></div>
  <div class="progress-dot" data-slide="1"></div>
  <div class="progress-dot" data-slide="2"></div>
</div>

<!-- Slide Counter -->
<div class="slide-counter">
  <span id="currentSlide">1</span> / <span id="totalSlides">3</span>
</div>

<!-- Navigation buttons -->
<div class="nav">
  <button id="prev">‹ Prev</button>
  <button id="pause">⏸ Pause</button>
  <button id="next">Next ›</button>
</div>

<!-- Floating right-side icons -->
<?php include 'floating-icons.php'; ?>

<script>
  const slides = document.querySelectorAll('.slide');
  const progressDots = document.querySelectorAll('.progress-dot');
  const currentSlideEl = document.getElementById('currentSlide');
  const totalSlidesEl = document.getElementById('totalSlides');
  
  let current = 0;
  let interval = null;
  let paused = false;
  let unpauseTimeout = null;

  // Set total slides
  totalSlidesEl.textContent = slides.length;

  function showSlide(index) {
    // Hide current slide
    slides[current].classList.remove('active');
    progressDots[current].classList.remove('active');
    
    // Show new slide
    current = (index + slides.length) % slides.length;
    slides[current].classList.add('active');
    progressDots[current].classList.add('active');
    
    // Update counter
    currentSlideEl.textContent = current + 1;
  }

  function startSlideshow() {
    clearInterval(interval);
    interval = setInterval(() => showSlide(current + 1), 8000);
  }

  function stopSlideshow() {
    clearInterval(interval);
    interval = null;
  }

  // Navigation event listeners
  document.getElementById('next').onclick = () => showSlide(current + 1);
  document.getElementById('prev').onclick = () => showSlide(current - 1);

  // Progress dots navigation
  progressDots.forEach((dot, index) => {
    dot.addEventListener('click', () => showSlide(index));
  });

  const pauseBtn = document.getElementById('pause');
  pauseBtn.onclick = () => {
    if (!paused) {
      paused = true;
      pauseBtn.textContent = "▶ Play";
      stopSlideshow();

      // Auto resume after 5 minutes
      clearTimeout(unpauseTimeout);
      unpauseTimeout = setTimeout(() => {
        paused = false;
        pauseBtn.textContent = "⏸ Pause";
        startSlideshow();
      }, 5 * 60 * 1000);
    } else {
      paused = false;
      pauseBtn.textContent = "⏸ Pause";
      startSlideshow();
      clearTimeout(unpauseTimeout);
    }
  };

  // Keyboard navigation
  document.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowRight') showSlide(current + 1);
    if (e.key === 'ArrowLeft') showSlide(current - 1);
    if (e.key === ' ') {
      e.preventDefault();
      pauseBtn.click();
    }
  });

  // Start auto-slide on load
  startSlideshow();
</script>

</body>
</html>