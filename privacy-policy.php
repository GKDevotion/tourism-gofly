<?php
include_once('elements/header.php');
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
                <h1>Privacy Policy</h1>
                <ul class="breadcrumb-list">
                    <li><a href="index.php">Home</a></li>
                    <li>Privacy Policy</li>
                </ul>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb section -->

    <div class="container my-5">

        <!-- Intro -->
        <div class="card policy-card mb-4">
            <div class="card-body p-4">
                <p class="mb-0">
                    At <strong>Devotion Travel and Tourism</strong>, we respect our valued customers’ privacy
                    and ensure that we collect only the information necessary to process bookings and
                    provide our services. This policy explains how we collect, use, and protect your
                    personal information.
                </p>
            </div>
        </div>

        <!-- Collection -->
        <div class="card policy-card mb-4">
            <div class="card-body p-4 d-flex gap-3">
                <div class="icon-box"><i class="bi bi-person-plus"></i></div>
                <div>
                    <h5 class="fw-bold mb-2">1. Collection of Personal Information</h5>
                    <p class="mb-0">
                        We collect personal information when you contact us or make a booking. This may
                        include your name, contact details, email address, physical address, payment
                        details, travel requirements, and referral source.
                    </p>
                </div>
            </div>
        </div>

        <!-- Use -->
        <div class="card policy-card mb-4">
            <div class="card-body p-4 d-flex gap-3">
                <div class="icon-box"><i class="bi bi-gear"></i></div>
                <div>
                    <h5 class="fw-bold mb-2">2. Use of Information</h5>
                    <p class="mb-0">
                        Information collected is used to process bookings, verify payments, provide travel
                        services, conduct audits, research, and improve website performance.
                    </p>
                </div>
            </div>
        </div>

        <!-- Privacy -->
        <div class="card policy-card mb-4">
            <div class="card-body p-4 d-flex gap-3">
                <div class="icon-box"><i class="bi bi-lock"></i></div>
                <div>
                    <h5 class="fw-bold mb-2">3. Privacy of Your Information</h5>
                    <p class="mb-0">
                        All personal information is kept confidential. We do not sell or disclose your
                        data to third parties except when required to complete your booking.
                    </p>
                </div>
            </div>
        </div>

        <!-- Legal -->
        <div class="card policy-card mb-4">
            <div class="card-body p-4 d-flex gap-3">
                <div class="icon-box"><i class="bi bi-shield-exclamation"></i></div>
                <div>
                    <h5 class="fw-bold mb-2">4. Legal Disclosure of Information</h5>
                    <p class="mb-0">
                        Personal information may be disclosed to comply with legal obligations, court
                        orders, or to protect the rights and safety of our company and customers.
                    </p>
                </div>
            </div>
        </div>

        <!-- Non Personal -->
        <div class="card policy-card mb-4">
            <div class="card-body p-4 d-flex gap-3">
                <div class="icon-box"><i class="bi bi-bar-chart"></i></div>
                <div>
                    <h5 class="fw-bold mb-2">5. Non-Personal Information</h5>
                    <p class="mb-0">
                        We may collect non-personal information such as website usage data through logs
                        and analytics tools to improve content and performance.
                    </p>
                </div>
            </div>
        </div>

        <!-- Opt Out -->
        <div class="card policy-card mb-4">
            <div class="card-body p-4 d-flex gap-3">
                <div class="icon-box"><i class="bi bi-envelope-slash"></i></div>
                <div>
                    <h5 class="fw-bold mb-2">6. Opt-Out Policy</h5>
                    <p class="mb-0">
                        You may opt out of marketing communications such as newsletters or promotional
                        emails at any time by contacting us.
                    </p>
                </div>
            </div>
        </div>

        <!-- Contests -->
        <div class="card policy-card mb-4">
            <div class="card-body p-4 d-flex gap-3">
                <div class="icon-box"><i class="bi bi-trophy"></i></div>
                <div>
                    <h5 class="fw-bold mb-2">7. Contests and Surveys</h5>
                    <p class="mb-0">
                        Participation in contests or surveys is voluntary. You will be informed about how
                        your data will be used before participating.
                    </p>
                </div>
            </div>
        </div>

        <!-- Security -->
        <div class="card policy-card mb-4">
            <div class="card-body p-4 d-flex gap-3">
                <div class="icon-box"><i class="bi bi-shield-lock"></i></div>
                <div>
                    <h5 class="fw-bold mb-2">8. Secured Transactions</h5>
                    <p class="mb-0">
                        We use secure servers, SSL encryption, and firewalls to protect your personal and
                        payment information.
                    </p>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="last-updated mt-4">
            If you have any questions about this Privacy Policy, please contact
            <strong>Devotion Travel and Tourism</strong> directly.
        </div>

    </div>

<?php
include_once('elements/footer.php');
?>