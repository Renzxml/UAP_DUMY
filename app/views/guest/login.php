<style>
    @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap");


#login-background {
  position: relative; /* Needed for the ::after overlay */
  background-image: url('../images/b&wucc.jpg');
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  height: 100vh;
}

/* Gradient overlay */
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
    rgba(34, 139, 34, 0.9) 40%
  );
  opacity: 0.5; /* Adjust intensity */
  z-index: 0;
  pointer-events: none; /* Prevent blocking clicks */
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
  width: 850px;
  height: 640px;
  background: #fff;
  border-radius: 15px; /* Slightly less rounded to match modern design */
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); /* Softer shadow */
  overflow: hidden;
  border: 1px solid #e0e0e0;
}
/* .login-wrapper {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
  background: #f8f9fa;
} */

.error-text {
  display: block;
  color: #dc3545;
  font-size: 14px;
  margin-top: 5px;
  margin-bottom: 10px;
  font-weight: 500;
}

.form-box {
  position: absolute;
  right: 0;
  width: 50%;
  height: 100%;
  background: #fff;
  display: flex;
  align-items: center;
  color: #333;
  text-align: center;
  padding: 40px;
  z-index: 1;
  transition: 0.4s ease-in-out 1s, visibility 0s 1s;
}

.login-container.active .form-box {
  right: 50%;
}

.form-box.register {
  visibility: hidden;
}

.login-container.active .form-box.register {
  visibility: visible;
}

form {
  width: 100%;
}

.form-box.login h1{
  font-size: 32px;
  margin-bottom: 10px;
  position: relative;
  color: #064420; /* Dark green from navbar */
  font-weight: 700;
}

.form-box.register h1 {
  position: relative;
  font-size: 25px;
  margin-bottom: -20px;
  color: #064420; /* Dark green from navbar */
  font-weight: 700;
}

.form-box.login p {
  position: relative;
  font-size: 14px;
  top: -25px;
  color: #666666;
  margin-bottom: 10px;
}

.form-box.register p {
  position: relative;
  font-size: 12x;
  margin-bottom: 30px;
  top: 5px;
  color: #666666;
}

.input-box-login,
.input-box-register {
  position: relative;
  margin: 12px 0;
}

.input-box-login input{
  width: 100%;
  padding: 14px 20px;
  background: #f8f9fa;
  border-radius: 8px;
  border: 2px solid #e0e0e0;
  font-size: 12px;
  color: #333;
  font-weight: 500;
  transition: all 0.3s ease;
}

.input-box-login input:focus {
  border-color: #f58220; /* Orange focus */
  background: #fff;
  box-shadow: 0 0 0 3px rgba(245, 130, 32, 0.1);
}

.input-box-register input {
  width: 100%;
  padding: 10px 15px;
  background: #f8f9fa;
  border-radius: 8px;
  border: 2px solid #e0e0e0;
  font-size: 12px;
  color: #333;
  font-weight: 500;
  margin-bottom: -12px;
  transition: all 0.3s ease;
}

.input-box-register input:focus {
  border-color: #f58220; /* Orange focus */
  background: #fff;
  box-shadow: 0 0 0 3px rgba(245, 130, 32, 0.1);
}

/* Updated Label Styles */
.input-box-login label,
.input-box-register label {
  position: absolute;
  left: 20px;
  top: 50%;
  transform: translateY(-50%);
  color: #757575;
  transition: all 0.3s ease;
  pointer-events: none;
  background: #f8f9fa;
  padding: 0 5px;
}

.input-box-login input:focus ~ label,
.input-box-login input:not(:placeholder-shown) ~ label,
.input-box-register input:focus ~ label,
.input-box-register input:not(:placeholder-shown) ~ label {
  top: 0;
  font-size: 12px;
  color: #f58220; /* Orange color */
  background: #fff;
  font-weight: 600;
}

.input-box-login input::placeholder,
.input-box-register input::placeholder {
  color: transparent;
}

.input-box-login i{
  position: absolute;
  right: 15px;
  top: 50%;
  transform: translateY(-50%);
  font-size: 18px;
  color: #757575;
  cursor: pointer;
  transition: color 0.3s ease;
}

.input-box-register i {
  position: absolute;
  right: 15px;
  top: 50%;
  transform: translateY(-50%);
  font-size: 18px;
  color: #757575;
  cursor: pointer;
  transition: color 0.3s ease;
}

.input-box-login i:hover,
.input-box-register i:hover {
  color: #f58220; /* Orange hover */
}

.forgot-link {
  margin: 15px 0 25px;
}

.forgot-link a {
  font-size: 14px;
  color: #064420; /* Dark green */
  text-decoration: none;
  font-weight: 500;
  transition: color 0.3s ease;
}

.forgot-link a:hover {
  color: #f58220; /* Orange hover */
  text-decoration: underline;
}

.btn {
  width: 100%;
  height: 48px;
  background: #064420; /* Dark green from navbar */
  border-radius: 8px;
  border: none;
  cursor: pointer;
  font-size: 16px;
  color: #fff;
  font-weight: 600;
  margin-top: 15px;
  transition: all 0.3s ease;
  box-shadow: 0 4px 15px rgba(6, 68, 32, 0.3);
}

.btn:hover {
  background: #f58220; /* Orange on hover */
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(245, 130, 32, 0.4);
}

.btn:active {
  transform: translateY(0);
}

.container p {
  font-size: 14.5px;
  margin: 15px 0;
}

.toggle-box {
  position: absolute;
  width: 100%;
  height: 100%;
}

.toggle-box::before {
  content: "";
  position: absolute;
  left: -250%;
  width: 300%;
  height: 100%;
  background: linear-gradient(135deg, #064420 0%, #f58220 100%); /* Green to orange gradient */
  background-size: cover;
  background-position: center;
  border-radius: 0;
  z-index: 2;
  transition: 1s ease-in-out;
}

.login-container.active .toggle-box::before {
  left: 50%;
}

.toggle-panel {
  position: absolute;
  width: 50%;
  height: 100%;
  color: #fff;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  z-index: 3;
  transition: 0.4s ease-in-out;
  text-align: center;
  padding: 40px;
}

.toggle-panel.toggle-left {
  left: 0;
  transition-delay: 1s;
}

.login-container.active .toggle-panel.toggle-left {
  left: -50%;
  transition-delay: 0.4s;
}

.toggle-panel.toggle-right {
  right: -50%;
  transition-delay: 0.4s;
}

.login-container.active .toggle-panel.toggle-right {
  right: 0;
  transition-delay: 1s;
}

.toggle-panel h1 {
  font-size: 32px;
  margin-bottom: 15px;
  font-weight: 700;
  text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

.toggle-panel p {
  margin-bottom: 20px;
  color: rgba(255, 255, 255, 0.9);
  font-size: 15px;
  line-height: 1.5;
  text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
}

.toggle-panel .btn {
  width: 180px;
  height: 46px;
  background: transparent;
  border: 2px solid #fff;
  box-shadow: none;
  font-weight: 600;
  margin-top: 10px;
  transition: all 0.3s ease;
}

.toggle-panel .btn:hover {
  background: #fff;
  color: #064420; /* Dark green */
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(255, 255, 255, 0.3);
}

/* Media Queries for Responsiveness */
@media screen and (max-width: 650px) {
  .container {
    height: calc(100vh - 40px);
    width: 95%;
    border-radius: 10px;
  }

  .form-box {
    bottom: 0;
    width: 100%;
    height: 70%;
    padding: 30px;
  }

  .login-container.active .form-box {
    right: 0;
    bottom: 30%;
  }

  .toggle-box::before {
    left: 0;
    top: -270%;
    width: 100%;
    height: 300%;
    border-radius: 0;
  }

  .login-container.active .toggle-box::before {
    left: 0;
    top: 70%;
  }

  .toggle-panel {
    width: 100%;
    height: 30%;
    padding: 20px;
  }

  .toggle-panel h1 {
    font-size: 24px;
  }

  .toggle-panel p {
    font-size: 14px;
  }

  .toggle-panel.toggle-left {
    top: 0;
  }

  .login-container.active .toggle-panel.toggle-left {
    left: 0;
    top: -30%;
  }

  .toggle-panel.toggle-right {
    right: 0;
    bottom: -30%;
  }

  .login-container.active .toggle-panel.toggle-right {
    bottom: 0;
  }
}

@media screen and (max-width: 400px) {
  .form-box {
    padding: 20px;
  }

  .toggle-panel h1 {
    font-size: 22px;
  }

  .form-box h1 {
    font-size: 26px;
  }

  .input-box-login input,
  .input-box-register input {
    padding: 12px 15px;
    font-size: 14px;
  }

  .btn {
    font-size: 14px;
    height: 44px;
  }
}

/* Additional styling for better visual hierarchy */
.toggle-panel .btn {
  backdrop-filter: blur(10px);
  background: rgba(255, 255, 255, 0.1);
}

.toggle-panel .btn:hover {
  backdrop-filter: none;
}

/* Loading animation for better UX */
.btn:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}

.btn:disabled:hover {
  transform: none;
  background: #064420;
}

/* Success state colors */
.alert-success {
  background-color: #d4edda;
  border-color: #c3e6cb;
  color: #155724;
}

.alert-warning {
  background-color: #fff3cd;
  border-color: #ffeaa7;
  color: #856404;
}

.alert-danger {
  background-color: #f8d7da;
  border-color: #f5c6cb;
  color: #721c24;
}

.toggle-panel .logo {
  width: 80px;
  height: 80px;
  margin-bottom: 20px;
  background: url("../public/images/logo.png") center/contain no-repeat;
  padding: 10px;
  backdrop-filter: blur(10px);
}


.toggle-panel .logo img {
  width: 100%;
  height: 100%;
  object-fit: contain;
  filter: none; /* remove invert so original colors show */
}

.toggle-panel .brand-name {
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 10px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

.toggle-panel .brand-subtitle {
    font-size: 14px;
    opacity: 0.9;
    margin-bottom: 25px;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
}

/* Mobile responsive adjustments */
@media screen and (max-width: 650px) {
    .toggle-panel .logo {
        width: 60px;
        height: 60px;
        margin-bottom: 15px;
    }
    
    .toggle-panel .brand-name {
        font-size: 20px;
    }
    
    .toggle-panel .brand-subtitle {
        font-size: 12px;
        margin-bottom: 20px;
    }
}

</style>
<section id='login-background'>
  <div class="login-wrapper">
    <div class="login-container<?= !empty($showRegister) ? ' active' : '' ?>">

      <!-- ================== LOGIN FORM ================== -->
      <div class="form-box login">
        <form id="loginForm" method="post" autocomplete="off">        <?php if (!empty($loginError)): ?>
            <div class="error-text" style="display:block;"><?= htmlspecialchars($loginError) ?></div>
          <?php else: ?>
            <div class="error-text" id="login-error-text" style="display:none;">Error</div>
          <?php endif; ?>

          <h1 id="loginTitle">Login</h1>
          <p id="loginSubtitle">Admin, SuperAdmin & Alumni Access</p>

          <div class="input-box-login">
            <input type="email" id="loginEmail" name="email" placeholder="Email" required>
            <label class="email-label" for="loginEmail">Email</label>
          </div>

          <div class="input-box-login">
            <input type="password" id="loginPassword" name="password" placeholder="Password" required>
            <span class="toggle-password" onclick="togglePasswordVisibility('loginPassword')">
              <i class="fas fa-eye-slash"></i>
            </span>
            <label class="password-label" for="loginPassword">Password</label>
          </div>

          <button type="submit" class="btn">Login</button>

          <div class="forgot-link">
            <a href="/forgot-password">Forgot Password?</a>
          </div>
          
          <div style="text-align: center; margin-top: 20px; padding-top: 20px; border-top: 1px solid #e0e0e0;">
            <p style="font-size: 13px; color: #666; margin-bottom: 8px;">Looking to post jobs?</p>
            <a href="<?= BASE_URL ?>/?url=guest/partnerLogin" style="color: #FF7F00; font-weight: 600; text-decoration: none;">
              🏢 Partner Login
            </a>
          </div>
        </form>
      </div>

      <!-- ================== REGISTER FORM ================== -->
      <div class="form-box register">
        <form id="signupForm" method="post" enctype="multipart/form-data" autocomplete="off">        <?php if (!empty($registerMessage)): ?>
            <div class="error-text" style="display:block;"><?= htmlspecialchars($registerMessage) ?></div>
          <?php else: ?>
            <div class="error-text" id="signup-error-text" style="display:none;">Error</div>
          <?php endif; ?>


          <h1>Avail</h1></br>
          <p>Please fill out the form below</p>

          <!-- First Name -->
          <div class="input-box-register">
            <input type="text" placeholder="First Name" name="first_name" id="firstName" required>
            <i class='bx bxs-user'></i>
            <label for="firstName">First Name</label>
          </div>

          <!-- Middle Name -->
          <div class="input-box-register">
            <input type="text" placeholder="Middle Name" name="middle_name" id="middleName">
            <i class='bx bxs-user'></i>
            <label for="middleName">Middle Name</label>
          </div>

          <!-- Last Name -->
          <div class="input-box-register">
            <input type="text" placeholder="Last Name" name="last_name" id="lastName" required>
            <i class='bx bxs-user'></i>
            <label for="lastName">Last Name</label>
          </div>

          <!-- Student Number -->
          <div class="input-box-register">
            <input type="text" placeholder="Student Number" name="student_no" id="studentNumber" required pattern="\d+"
              oninvalid="this.setCustomValidity('Enter a valid student number')"
              oninput="this.setCustomValidity('')">
            <i class='bx bxs-id-card'></i>
            <label for="studentNumber">Student Number</label>
          </div>

          <!-- Email Address -->
          <div class="input-box-register">
            <input type="email" placeholder="Email Address" name="email" id="signupEmail" required
              oninvalid="this.setCustomValidity('Enter a valid email address')"
              oninput="this.setCustomValidity('')">
            <i class='bx bxs-envelope'></i>
            <label for="signupEmail">Email Address</label>
          </div>

          <!-- Phone Number -->
          <div class="input-box-register">
            <input type="text" placeholder="Phone Number" name="contact_number" id="phone" required pattern="\d{11}" maxlength="11"
              oninvalid="this.setCustomValidity('Enter a valid phone number (11 digits)')"
              oninput="this.setCustomValidity('')">
            <i class='bx bxs-phone'></i>
            <label for="phone">Contact #</label>
          </div>

          <!-- Course / Program -->
          <div class="input-box-register">
            <input type="text" placeholder="Course / Program" name="course" id="course" required>
            <i class='bx bxs-book'></i>
            <label for="course">Course / Program</label>
          </div>

          <!-- Year Graduated -->
          <div class="input-box-register">
            <input type="number" placeholder="Year Graduated" name="year_graduated" id="yearGraduated"
              min="1950" max="2099" step="1" required>
            <i class='bx bxs-calendar'></i>
            <label for="yearGraduated">Year Graduated</label>
          </div>

          <!-- Upload Proof -->
          <div class="input-box-register">
            <input type="file" name="proof" id="proof" accept=".jpg,.jpeg,.png,.pdf" required>
            <i class='bx bxs-file'></i>
            <label for="proof">Upload Proof (School ID, Diploma, TOR, etc.)</label>
          </div>

          <!-- Privacy Notice & Consent -->
          <div class="form-check mt-3">
            <input class="form-check-input" type="checkbox" id="privacyConsent" name="privacy_consent" required>
            <label class="form-check-label" for="privacyConsent">
              I agree to the 
              <a href="#" data-bs-toggle="modal" data-bs-target="#privacyModal" class="text-primary text-decoration-underline">
                Privacy Notice & Consent
              </a>
            </label>
          </div>

          <button type="submit" class="btn">Avail</button>
          <div id="statusMessage" class="message"></div>
        </form>
      </div>

      <!-- ================== TOGGLE SECTION ================== -->
      <div class="toggle-box">
        <div class="toggle-panel toggle-left">
          <div class="logo"></div>
          <div class="brand-name">UCC Alumni Portal</div>
          <div class="brand-subtitle">Welcome Back!</div>
          <p>Don't have an account?</p>
          <button class="btn register-btn">Register</button>
        </div>

        <div class="toggle-panel toggle-right">
          <div class="logo"></div>
          <div class="brand-name">Join Our Community</div>
          <div class="brand-subtitle">Create your account to access Alumni Benefits</div>
          <p>Already have an account?</p>
          <button class="btn login-btn">Login</button>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Bootstrap Modal -->
<div class="modal fade" id="privacyModal" tabindex="-1" aria-labelledby="privacyModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content rounded-4 shadow-lg">
      <div class="modal-header border-0">
        <h5 class="modal-title fw-bold text-warning" id="privacyModalLabel">Privacy Notice & Consent</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>
          By filling out this form, you agree to the collection, processing, and storage of your personal
          information by University of Caloocan City in accordance with the Data Privacy Act of 2012 (RA 10173).
        </p>
        <p>
          Your data will be used solely for alumni tracking, communication, event invitations, and related purposes.
          We will keep your information secure and confidential, and it will not be shared with third parties without
          your consent, unless required by law.
        </p>
        <p>
          by checking the box you agree to our Privacy Consent.
          for any concerns, please reach out to us through our <strong>chat support</strong>.
        </p>
      </div>

    </div>
  </div>
</div>

  <script>
  function redirectToDashboard() {
    window.location.href = 'index.php';
  }

  const container = document.querySelector('.login-container');
  const registerBtn = document.querySelector('.register-btn');
  const loginBtn = document.querySelector('.login-btn');
  const loginForm = document.getElementById("loginForm");
  const loginErrorText = document.getElementById("login-error-text");
  const signupForm = document.getElementById("signupForm");
  

  // Toggle container class
  if (registerBtn) {
      registerBtn.addEventListener('click', function(e) {
          e.preventDefault();
          container.classList.add('active');
          document.querySelector('.form-box.login').style.visibility = 'hidden';
          document.querySelector('.form-box.register').style.visibility = 'visible';
      });
  }

  if (loginBtn) {
      loginBtn.addEventListener('click', function(e) {
          e.preventDefault();
          container.classList.remove('active');
          document.querySelector('.form-box.login').style.visibility = 'visible';
          document.querySelector('.form-box.register').style.visibility = 'hidden';
      });
  }

  // ✅ Define validatePassword globally so input="validatePassword()" works
  function validatePassword() {
    const signupPassword = document.getElementById("password");
    const confirmPassword = document.getElementById("confirmPass");
    if (signupPassword && confirmPassword) {
      if (confirmPassword.value !== signupPassword.value) {
        confirmPassword.setCustomValidity("Passwords do not match");
      } else {
        confirmPassword.setCustomValidity("");
      }
    }
  }

  //Signup error text
  const signupErrorText = document.getElementById("signup-error-text");
// ===== LOGIN FORM =====
if (loginForm) {
  loginForm.addEventListener("submit", function (e) {
    e.preventDefault();
    if (!loginForm.checkValidity()) {
      loginErrorText.style.display = "block";
      loginErrorText.textContent = "Please fix the errors in the form.";
      return;
    }
    loginErrorText.style.display = "none";

    const formData = new FormData(loginForm);

    fetch("?url=guest/login_ajax", { // your GuestController login method
      method: "POST",
      body: formData
    })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          Swal.fire({
            icon: "success",
            title: "Login Successful!",
            text: data.message || "Redirecting...",
            confirmButtonText: "OK"
          }).then(() => {
            window.location.href = data.redirect || "/"; // optional redirect
          });
        } else {
          Swal.fire({
            icon: "error",
            title: "Login Failed",
            text: data.message || "Invalid credentials."
          });
        }
      })
      .catch(err => {
        console.error(err);
        Swal.fire({
          icon: "error",
          title: "Server Error",
          text: "Could not connect to server or invalid JSON."
        });
      });
  });
}

// ===== SIGNUP FORM =====
if (signupForm) {
  signupForm.addEventListener("submit", function (e) {
    e.preventDefault();
    if (!signupForm.checkValidity()) {
      signupErrorText.style.display = "block";
      signupErrorText.textContent = "Please fix the errors in the form.";
      return;
    }
    signupErrorText.style.display = "none";

    const formData = new FormData(signupForm);

    Swal.fire({
      title: "Confirm Registration?",
      text: "Do you want to submit your registration?",
      icon: "question",
      showCancelButton: true,
      confirmButtonColor: "#28a745",
      cancelButtonColor: "#6c757d",
      confirmButtonText: "Yes, register!",
      cancelButtonText: "Cancel"
    }).then(result => {
      if (result.isConfirmed) {
        fetch("?url=guest/register_ajax", { // your GuestController register method
          method: "POST",
          body: formData
        })
          .then(res => res.json())
          .then(data => {
            if (data.success) {
              Swal.fire({
                icon: "success",
                title: "Registration Successful!",
                text: data.message || "Please verify your email",
                confirmButtonText: "OK"
              }).then(() => {
                signupForm.reset();
                container.classList.remove("active"); // close registration panel if any
              });
            } else {
              Swal.fire({
                icon: "error",
                title: "Registration Failed",
                text: data.message || "Something went wrong."
              });
            }
          })
          .catch(err => {
            console.error(err);
            Swal.fire({
              icon: "error",
              title: "Server Error",
              text: "Could not connect to server or invalid JSON."
            });
          });
      }
    });
  });
}



// ✅ Toggle password visibility
function togglePasswordVisibility(inputId) {
    const input = document.getElementById(inputId);
    const toggleIcon = input.nextElementSibling.querySelector('i');
    if (input.type === "password") {
      input.type = "text";
      toggleIcon.classList.replace('fa-eye-slash', 'fa-eye');
    } else {
      input.type = "password";
      toggleIcon.classList.replace('fa-eye', 'fa-eye-slash');
    }
  }
</script>

<script>
  // Modal functionality
  const openModalBtn = document.getElementById('openPrivacyModal');
  const modal = document.getElementById('privacyModal');
  const closeModal = document.getElementById('closePrivacyModal');
  const closeBtn = document.getElementById('closePrivacyModalBtn');

  openModalBtn.addEventListener('click', function(e) {
    e.preventDefault();
    modal.style.display = 'block';
  });

  closeModal.addEventListener('click', function() {
    modal.style.display = 'none';
  });

  closeBtn.addEventListener('click', function() {
    modal.style.display = 'none';
  });

  window.addEventListener('click', function(e) {
    if (e.target === modal) {
      modal.style.display = 'none';
    }
  });
</script>