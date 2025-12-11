<style>
/* ===== Landing Section ===== */
#landing {
  position: relative;
  width: 100%;
  height: 100vh;
  overflow: hidden;
  font-family: Arial, sans-serif;
}

/* Background image */
#landing .landing-bg img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}

/* Gradient overlay */
#landing::after {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: linear-gradient(
    to right,
    rgba(255, 255, 255, 0.863) 15%,
    rgba(34, 139, 34, 0.9) 40%
  );
  opacity: 0.5;
  z-index: 1;
}

/* Overlay content (logo + text) */
#landing .overlay-content {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  display: flex;
  align-items: center;
  gap: 30px;
  z-index: 2;
  color: white;
  max-width: 85%;
}

/* Logo */
#landing .overlay-content img {
  width: 220px;
  height: auto;
}

/* Text wrapper */
#landing .overlay-text {
  color: white;
}

#landing .overlay-text h2 {
  font-size: 48px;
  font-weight: bold;
  margin-bottom: 20px;
}

#landing .overlay-text p {
  text-align: justify;
  font-size: 18px;
  line-height: 1.8;
  font-weight: bold;
  color: #ffffff;
}

/* ===== Responsive ===== */
@media (max-width: 768px) {
  #landing .overlay-content {
    flex-direction: column;
    text-align: center;
    gap: 20px;
  }

  #landing .overlay-content img {
    width: 140px;
  }

  #landing .overlay-text h2 {
    font-size: 28px;
  }

  #landing .overlay-text p {
    font-size: 16px;
  }
}
</style>

<!-- ===== Landing Section ===== -->
<section id="landing">
  <div class="landing-bg">
    <img src="assets/b&wucc.jpg" alt="UCC Campus">
  </div>

  <div class="overlay-content">
    <img src="assets/logo.png" alt="UCC Logo">
    <div class="overlay-text">
      <h2>About The University of Caloocan City</h2>
      <p>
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
</section>
