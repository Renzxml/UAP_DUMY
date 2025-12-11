<style>
        .partner-application {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .application-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .application-header h1 {
            color: #667eea;
            font-size: 32px;
            margin-bottom: 10px;
        }

        .application-header p {
            color: #666;
            font-size: 16px;
            line-height: 1.6;
        }

        .benefits-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 40px;
        }

        .benefits-section h2 {
            margin-top: 0;
            font-size: 24px;
        }

        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .benefit-item {
            display: flex;
            align-items: start;
            gap: 10px;
        }

        .benefit-item .icon {
            font-size: 24px;
            flex-shrink: 0;
        }

        .benefit-item .text {
            font-size: 14px;
        }

        .application-form {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .form-section {
            margin-bottom: 30px;
        }

        .form-section h3 {
            color: #667eea;
            font-size: 20px;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }

        .form-group label .required {
            color: #e74c3c;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-group small {
            display: block;
            margin-top: 5px;
            color: #666;
            font-size: 13px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .error-message {
            background-color: #fee;
            color: #c33;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #c33;
        }

        .success-message {
            background-color: #efe;
            color: #3c3;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #3c3;
        }

        .submit-section {
            margin-top: 30px;
            text-align: center;
        }

        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 50px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
        }

        .btn-submit:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .terms-section {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .terms-section label {
            display: flex;
            align-items: start;
            gap: 10px;
            cursor: pointer;
        }

        .terms-section input[type="checkbox"] {
            margin-top: 4px;
            width: auto;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }

            .application-form {
                padding: 20px;
            }

            .benefits-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

<div class="partner-application">
        <div class="application-header">
            <h1>🤝 Become a Partner</h1>
            <p>Join our network and connect with talented alumni from our university. Post job opportunities and grow your team with qualified candidates.</p>
        </div>

        <div class="benefits-section">
            <h2>Partner Benefits</h2>
            <div class="benefits-grid">
                <div class="benefit-item">
                    <div class="icon">📝</div>
                    <div class="text">
                        <strong>3 Job Postings/Month</strong><br>
                        Post up to 3 opportunities monthly
                    </div>
                </div>
                <div class="benefit-item">
                    <div class="icon">👥</div>
                    <div class="text">
                        <strong>Alumni Network Access</strong><br>
                        Reach qualified graduates
                    </div>
                </div>
                <div class="benefit-item">
                    <div class="icon">📊</div>
                    <div class="text">
                        <strong>Analytics Dashboard</strong><br>
                        Track views and engagement
                    </div>
                </div>
                <div class="benefit-item">
                    <div class="icon">⚡</div>
                    <div class="text">
                        <strong>Easy Management</strong><br>
                        Intuitive partner portal
                    </div>
                </div>
            </div>
        </div>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="error-message">
                <?php 
                    echo htmlspecialchars($_SESSION['error']); 
                    unset($_SESSION['error']);
                ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="success-message">
                <?php 
                    echo htmlspecialchars($_SESSION['success']); 
                    unset($_SESSION['success']);
                ?>
            </div>
        <?php endif; ?>

        <form class="application-form" method="POST" action="<?php echo BASE_URL; ?>/?url=guest/submitPartnerApplication" id="partnerApplicationForm">
            <div class="form-section">
                <h3>Company Information</h3>
                
                <div class="form-group">
                    <label for="company_name">Company Name <span class="required">*</span></label>
                    <input type="text" id="company_name" name="company_name" required 
                           value="<?php echo isset($_POST['company_name']) ? htmlspecialchars($_POST['company_name']) : ''; ?>">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="company_type">Company Type <span class="required">*</span></label>
                        <select id="company_type" name="company_type" required>
                            <option value="">Select Type</option>
                            <option value="Startup">Startup</option>
                            <option value="SME">Small/Medium Enterprise</option>
                            <option value="Corporation">Corporation</option>
                            <option value="Non-Profit">Non-Profit</option>
                            <option value="Government">Government</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="industry">Industry <span class="required">*</span></label>
                        <select id="industry" name="industry" required>
                            <option value="">Select Industry</option>
                            <option value="Technology">Technology</option>
                            <option value="Finance">Finance</option>
                            <option value="Healthcare">Healthcare</option>
                            <option value="Education">Education</option>
                            <option value="Manufacturing">Manufacturing</option>
                            <option value="Retail">Retail</option>
                            <option value="Consulting">Consulting</option>
                            <option value="Media">Media & Entertainment</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="website">Company Website</label>
                    <input type="url" id="website" name="website" placeholder="https://example.com"
                           value="<?php echo isset($_POST['website']) ? htmlspecialchars($_POST['website']) : ''; ?>">
                    <small>Optional - Your company website URL</small>
                </div>

                <div class="form-group">
                    <label for="company_description">Company Description</label>
                    <textarea id="company_description" name="company_description" 
                              placeholder="Tell us about your company..."><?php echo isset($_POST['company_description']) ? htmlspecialchars($_POST['company_description']) : ''; ?></textarea>
                    <small>Optional - Brief description of your company and what you do</small>
                </div>
            </div>

            <div class="form-section">
                <h3>Contact Information</h3>
                
                <div class="form-group">
                    <label for="contact_person">Contact Person <span class="required">*</span></label>
                    <input type="text" id="contact_person" name="contact_person" required
                           value="<?php echo isset($_POST['contact_person']) ? htmlspecialchars($_POST['contact_person']) : ''; ?>">
                    <small>Full name of the primary contact person</small>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email">Email Address <span class="required">*</span></label>
                        <input type="email" id="email" name="email" required
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        <small>This will be your login email</small>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number <span class="required">*</span></label>
                        <input type="tel" id="phone" name="phone" required
                               value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="address">Company Address</label>
                    <textarea id="address" name="address" rows="3"><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
                    <small>Optional - Your company's physical address</small>
                </div>
            </div>

            <div class="form-section">
                <h3>Additional Information</h3>
                
                <div class="form-group">
                    <label for="message">Why do you want to partner with us?</label>
                    <textarea id="message" name="message" rows="4" 
                              placeholder="Tell us about your interest in partnering with our alumni network..."><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                    <small>Optional - Help us understand your goals and expectations</small>
                </div>
            </div>

            <div class="terms-section">
                <label>
                    <input type="checkbox" name="terms" id="terms" required>
                    <span>I agree to the terms and conditions and confirm that the information provided is accurate. I understand that my application will be reviewed and I will be notified of the decision via email. <span class="required">*</span></span>
                </label>
            </div>

            <div class="submit-section">
                <button type="submit" class="btn-submit" id="submitBtn">Submit Application</button>
                <p style="margin-top: 15px; color: #666; font-size: 14px;">
                    Already a partner? <a href="/guest/login" style="color: #667eea;">Login here</a>
                </p>
            </div>
        </form>
    </div>

    <script>
        // Form validation
        document.getElementById('partnerApplicationForm').addEventListener('submit', function(e) {
            const email = document.getElementById('email').value;
            const phone = document.getElementById('phone').value;
            const terms = document.getElementById('terms').checked;

            // Email validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                e.preventDefault();
                alert('Please enter a valid email address');
                return false;
            }

            // Phone validation (basic)
            const phoneRegex = /^[\d\s\-\+\(\)]+$/;
            if (!phoneRegex.test(phone)) {
                e.preventDefault();
                alert('Please enter a valid phone number');
                return false;
            }

            // Terms validation
            if (!terms) {
                e.preventDefault();
                alert('Please agree to the terms and conditions');
                return false;
            }

            // Disable submit button to prevent double submission
            document.getElementById('submitBtn').disabled = true;
            document.getElementById('submitBtn').textContent = 'Submitting...';
        });

        // Restore form values if validation failed
        <?php if (isset($_POST['company_type'])): ?>
            document.getElementById('company_type').value = '<?php echo htmlspecialchars($_POST['company_type']); ?>';
        <?php endif; ?>

        <?php if (isset($_POST['industry'])): ?>
            document.getElementById('industry').value = '<?php echo htmlspecialchars($_POST['industry']); ?>';
        <?php endif; ?>
    </script>
</div>
