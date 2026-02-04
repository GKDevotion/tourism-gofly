<?php
include_once( 'elements/header.php' );
?>

    <style>
        
        .policy-card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 12px 35px rgba(0,0,0,0.08);
            transition: transform 0.3s ease;
        }
        .policy-card:hover {
            transform: translateY(-5px);
        }
        .icon-box {
            width: 48px;
            height: 48px;
            background: #aa81331f;
            color: #aa8133;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }
        .last-updated {
            background: #f1f3f5;
            border-left: 5px solid #aa8133;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 14px;
        }
    </style>
    
    <!-- Start Breadcrumb section -->
    <div class="breadcrumb-section mt-100" style="background-image:linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)), url(assets/img/innerpages/breadcrumb-bg2.jpg);">   
        <div class="container">
            <div class="banner-content">
                <h1>Cookie Policy</h1>
                <ul class="breadcrumb-list">
                    <li><a href="index.php">Home</a></li>
                    <li>Cookie Policy</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="container my-5">

        <!-- Intro -->
        <div class="card policy-card mb-4">
            <div class="card-body p-4">
                <p class="mb-0">
                    By using our website or by providing your information, you acknowledge that you have read,
                    understood, and agree to be bound by all website terms of use.
                </p>
            </div>
        </div>

        <!-- Section 1 -->
        <div class="card policy-card mb-4">
            <div class="card-body p-4 d-flex gap-3">
                <div class="icon-box">
                    <i class="bi bi-cookie"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-2">1. What are Cookies?</h5>
                    <p class="mb-0">
                        Devotion Travel and Tourism uses industry-standard cookie technology.
                        Cookies are small data files stored on your device when you visit certain parts
                        of our website. They help us understand which sections are popular and how users
                        interact with our content.
                    </p>
                </div>
            </div>
        </div>

        <!-- Section 2 -->
        <div class="card policy-card mb-4">
            <div class="card-body p-4 d-flex gap-3">
                <div class="icon-box">
                    <i class="bi bi-sliders"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-3">2. Cookies Features</h5>
                    <ul class="mb-0">
                        <li>Customization for enhanced browsing experience</li>
                        <li>Analytics to improve website services</li>
                        <li>Third-party technical cookies for better functionality</li>
                        <li>Google Analytics for traffic analysis and reporting</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Section 3 -->
        <div class="card policy-card mb-4">
            <div class="card-body p-4 d-flex gap-3">
                <div class="icon-box">
                    <i class="bi bi-boxes"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-2">3. Third-Party Cookies</h5>
                    <p class="mb-0">
                        We may allow third-party service providers, including Google Analytics,
                        to place cookies on your device. These cookies collect information to analyze
                        website usage and display relevant advertisements.
                    </p>
                </div>
            </div>
        </div>

        <!-- Section 4 -->
        <div class="card policy-card mb-4">
            <div class="card-body p-4 d-flex gap-3">
                <div class="icon-box">
                    <i class="bi bi-share"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-2">4. Social Media & Platform Cookies</h5>
                    <p class="mb-0">
                        Our website may integrate social media features such as Facebook Like buttons,
                        Pinterest widgets, Google+ buttons, and Twitter integrations. These services may
                        collect traffic data even if you do not interact with them.
                    </p>
                </div>
            </div>
        </div>

        <!-- Section 5 -->
        <div class="card policy-card mb-4">
            <div class="card-body p-4 d-flex gap-3">
                <div class="icon-box">
                    <i class="bi bi-shield-check"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-2">5. Cookies Policy</h5>
                    <p class="mb-0">
                        By continuing to use our website, you consent to our use of cookies.
                        If you do not agree, you may disable cookies in your browser settings.
                        Please note that disabling cookies may limit certain website features.
                    </p>
                </div>
            </div>
        </div>

        <!-- Last Updated -->
        <div class="last-updated mt-4">
            <strong>Last updated:</strong> 2026
        </div>

    </div>


<?php
include_once( 'elements/footer.php' );
?>