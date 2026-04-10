<?php include('includes/gov-ui-components.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Official Birth & Death Certificate Portal - Government of India</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="gov-styles.css" rel="stylesheet">
</head>
<body>
    <?php renderTricolorStripe(); ?>
    <?php renderAccessibilityToolbar('js/accessibility.js'); ?>
    <!-- Header -->
    <header class="gov-header">
        <div class="container">
            <div class="header-top">
                <div class="gov-logo">
                    <img src="img/gov_emblem.png" alt="Government Emblem" class="emblem">
                    <div class="logo-text">
                        <h1>Government of India</h1>
                        <p>Ministry of Home Affairs</p>
                        <span style="font-size: 11px; font-style: italic; color: var(--accent-gold);">Satyameva Jayate</span>
                    </div>
                </div>
                <div class="header-actions">
                    <div class="language-selector">
                        <select id="language">
                            <option value="en">English</option>
                            <option value="hi">हिंदी</option>
                        </select>
                    </div>
                    <a href="user/track-application.php" class="btn btn-outline">Track Application</a>
                    <a href="user/login.php" class="btn btn-primary">Citizen Login</a>
                    <a href="admin/login.php" class="btn btn-secondary">Admin Login</a>
                </div>
            </div>
            <nav class="main-nav">
                <ul>
                    <li><a href="#main-content" class="active">Home</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#how-to-apply">How to Apply</a></li>
                    <li><a href="#documents">Documents</a></li>
                    <li><a href="#help">Help</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero-section" id="main-content">
        <div class="container">
            <div class="hero-content">
                <h1>Official Birth & Death Certificate Portal</h1>
                <p>Secure, accessible, and official platform for issuing birth and death certificates online. Eliminating the need for in-person visits to government offices.</p>
                <div class="hero-actions">
                    <a href="user/register.php" class="btn btn-primary btn-large">Apply for Certificate</a>
                    <a href="#how-to-apply" class="btn btn-outline btn-large">Learn How</a>
                </div>
            </div>
            <div class="hero-stats">
                <div class="stat-item">
                    <h3>50,000+</h3>
                    <p>Certificates Issued</p>
                </div>
                <div class="stat-item">
                    <h3>24/7</h3>
                    <p>Online Service</p>
                </div>
                <div class="stat-item">
                    <h3>99.9%</h3>
                    <p>Uptime</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services-section" id="services">
        <div class="container">
            <h2 class="bilingual-heading">Our Services <span class="hindi">hamari sevayein</span></h2>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-baby"></i>
                    </div>
                    <h3>Birth Certificate</h3>
                    <p>Register birth and obtain official birth certificate with digital verification</p>
                    <a href="user/login.php" class="btn btn-secondary">Apply Now</a>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-cross"></i>
                    </div>
                    <h3>Death Certificate</h3>
                    <p>Register death and obtain official death certificate with medical verification</p>
                    <a href="user/login.php" class="btn btn-secondary">Apply Now</a>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3>Verify Certificate</h3>
                    <p>Verify authenticity of issued certificates using QR code or certificate number</p>
                    <a href="verify-certificate.php" class="btn btn-secondary">Verify Now</a>
                </div>
            </div>
        </div>
    </section>

    <!-- How to Apply Section -->
    <section class="how-to-apply" id="how-to-apply">
        <div class="container">
            <h2 class="bilingual-heading">How to Apply <span class="hindi">aavedan kaise karein</span></h2>
            <div class="steps-container">
                <div class="step">
                    <div class="step-number">1</div>
                    <h3>Register Account</h3>
                    <p>Create account with mobile number and email verification</p>
                </div>
                <div class="step">
                    <div class="step-number">2</div>
                    <h3>Fill Application</h3>
                    <p>Complete the birth/death registration form with required details</p>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <h3>Upload Documents</h3>
                    <p>Upload required supporting documents (ID proof, medical records)</p>
                </div>
                <div class="step">
                    <div class="step-number">4</div>
                    <h3>Verification</h3>
                    <p>Government officials verify submitted information and documents</p>
                </div>
                <div class="step">
                    <div class="step-number">5</div>
                    <h3>Download Certificate</h3>
                    <p>Receive notification and download official certificate with QR verification</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Documents Section -->
    <section class="documents-section" id="documents">
        <div class="container">
            <h2 class="bilingual-heading">Required Documents <span class="hindi">aavashyak dastaavez</span></h2>
            <div class="documents-grid">
                <div class="document-category">
                    <h3>Birth Certificate</h3>
                    <ul>
                        <li>Hospital Birth Record / Birth Notification</li>
                        <li>Parent(s) Identity Proof (Aadhaar, Passport, Voter ID)</li>
                        <li>Proof of Address</li>
                        <li>Marriage Certificate of Parents (if applicable)</li>
                        <li>Late Registration Affidavit (for late registrations)</li>
                    </ul>
                </div>
                <div class="document-category">
                    <h3>Death Certificate</h3>
                    <ul>
                        <li>Medical Certificate of Cause of Death (MCCD)</li>
                        <li>Post-mortem Report (if performed)</li>
                        <li>ID Proof of Deceased</li>
                        <li>Declarant ID Proof</li>
                        <li>FIR (if medico-legal case)</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <?php renderGovFooter(); ?>

    <script>
        // Set last updated date
        document.getElementById('lastUpdated').textContent = new Date().toLocaleDateString();
        
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>