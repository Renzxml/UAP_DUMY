<style>
    @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap");

#login-background {
  position: relative;
  background-image: url('../images/b&wucc.jpg');
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  height: 100vh;
}

#login-background::after {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: linear-gradient(
    to right,
    rgba(255, 255, 255, 0.85) 15%, 
    rgba(255, 127, 0, 0.9) 40%
  );
  opacity: 0.5;
  z-index: 0;
  pointer-events: none;
}

.login-wrapper {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
  background: transparent; 
}

.login-container {
  position: relative;
  width: 500px;
  background: #fff;
  border-radius: 15px;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
  overflow: hidden;
  border: 1px solid #e0e0e0;
  padding: 40px;
  z-index: 1;
}

.error-text {
  display: block;
  color: #dc3545;
  font-size: 14px;
  margin-top: 5px;
  margin-bottom: 10px;
  font-weight: 500;
}

.login-header {
  text-align: center;
  margin-bottom: 30px;
}

.login-header h2 {
  color: #FF7F00;
  font-weight: 700;
  margin-bottom: 10px;
}

.login-header p {
  color: #666;
  font-size: 14px;
}

.input-box {
  position: relative;
  margin-bottom: 20px;
}

.input-box input {
  width: 100%;
  padding: 12px 15px 12px 45px;
  border: 2px solid #e0e0e0;
  border-radius: 8px;
  font-size: 14px;
  transition: all 0.3s;
}

.input-box input:focus {
  outline: none;
  border-color: #FF7F00;
}

.input-box i {
  position: absolute;
  left: 15px;
  top: 50%;
  transform: translateY(-50%);
  color: #666;
  font-size: 18px;
}

.btn-login {
  width: 100%;
  padding: 12px;
  background: linear-gradient(135deg, #FF7F00 0%, #FF9F40 100%);
  color: white;
  border: none;
  border-radius: 8px;
  font-weight: 600;
  font-size: 16px;
  cursor: pointer;
  transition: all 0.3s;
}

.btn-login:hover {
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(255, 127, 0, 0.3);
}

.login-footer {
  text-align: center;
  margin-top: 20px;
  padding-top: 20px;
  border-top: 1px solid #e0e0e0;
}

.login-footer a {
  color: #FF7F00;
  text-decoration: none;
  font-weight: 500;
}

.login-footer a:hover {
  text-decoration: underline;
}

.back-link {
  display: inline-block;
  margin-bottom: 20px;
  color: #666;
  text-decoration: none;
  font-size: 14px;
}

.back-link:hover {
  color: #FF7F00;
}

.partner-badge {
  display: inline-block;
  background: linear-gradient(135deg, #FF7F00 0%, #FF9F40 100%);
  color: white;
  padding: 5px 15px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
  margin-bottom: 10px;
}
</style>

<div id="login-background">
  <div class="login-wrapper">
    <div class="login-container">
      <a href="<?= BASE_URL ?>/?url=guest/careers" class="back-link">
        <i class="bx bx-arrow-back"></i> Back to Careers
      </a>

      <div class="login-header">
        <span class="partner-badge">🤝 PARTNER PORTAL</span>
        <h2>Partner Login</h2>
        <p>Access your partner dashboard to manage job postings</p>
      </div>

      <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger" role="alert">
          <?= htmlspecialchars($_SESSION['error']) ?>
          <?php unset($_SESSION['error']); ?>
        </div>
      <?php endif; ?>

      <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success" role="alert">
          <?= htmlspecialchars($_SESSION['success']) ?>
          <?php unset($_SESSION['success']); ?>
        </div>
      <?php endif; ?>

      <form action="<?= BASE_URL ?>/?url=guest/partnerLoginSubmit" method="POST" id="partnerLoginForm">
        <div class="input-box">
          <i class='bx bx-envelope'></i>
          <input type="email" name="email" placeholder="Partner Email" required>
        </div>

        <div class="input-box">
          <i class='bx bx-lock-alt'></i>
          <input type="password" name="password" placeholder="Password" required>
        </div>

        <button type="submit" class="btn-login">
          <i class='bx bx-log-in'></i> Login to Partner Portal
        </button>
      </form>

      <div class="login-footer">
        <p class="mb-2">Not a partner yet?</p>
        <a href="<?= BASE_URL ?>/?url=guest/applyPartner">
          <i class='bx bx-user-plus'></i> Apply for Partnership
        </a>
        <hr class="my-3">
        <p class="mb-0 text-muted small">
          For alumni/admin login, <a href="<?= BASE_URL ?>/?url=guest/login">click here</a>
        </p>
      </div>
    </div>
  </div>
</div>

<script>
  document.getElementById('partnerLoginForm').addEventListener('submit', function(e) {
    const email = this.email.value.trim();
    const password = this.password.value;

    if (!email || !password) {
      e.preventDefault();
      alert('Please fill in all fields');
      return false;
    }

    // Email validation
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
      e.preventDefault();
      alert('Please enter a valid email address');
      return false;
    }
  });
</script>
