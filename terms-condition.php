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
                <h1>Terms & Condition</h1>
                <ul class="breadcrumb-list">
                    <li><a href="index.php">Home</a></li>
                    <li>Terms & Condition</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="container my-5">

        <!-- Intro -->
        <div class="card policy-card mb-4">
            <div class="card-body p-4">
                <p class="mb-0">
                    Thank you for choosing our travel package(s). By booking a trip through our website,
                    you are deemed to have agreed to these terms of use. All the below-mentioned terms
                    and conditions are applicable for bookings made through our website
                    <strong>Devotion Travel and Tourism</strong>.
                </p>
            </div>
        </div>

        <!-- Pricing -->
        <div class="card policy-card mb-4">
            <div class="card-body p-4 d-flex gap-3">
                <div class="icon-box"><i class="bi bi-currency-dollar"></i></div>
                <div>
                    <h5 class="fw-bold mb-2">Pricing</h5>
                    <p class="mb-0">
                        Our policy assures economic pricing with the convenience of online reservations.
                        Prices are quoted per person unless otherwise mentioned and do not include tips,
                        visa/passport fees, travel insurance, meals, accommodation services, or laundry.
                        Rates may change without prior notice due to unforeseen circumstances.
                    </p>
                </div>
            </div>
        </div>

        <!-- Payment -->
        <div class="card policy-card mb-4">
            <div class="card-body p-4 d-flex gap-3">
                <div class="icon-box"><i class="bi bi-credit-card"></i></div>
                <div>
                    <h5 class="fw-bold mb-2">Methods of Payment</h5>
                    <p class="mb-0">
                        We accept major credit cards including Visa, MasterCard, American Express,
                        Discover, and Diners. Full payment must be completed via credit card to confirm
                        the booking.
                    </p>
                </div>
            </div>
        </div>

        <!-- Confirmation -->
        <div class="card policy-card mb-4">
            <div class="card-body p-4 d-flex gap-3">
                <div class="icon-box"><i class="bi bi-envelope-check"></i></div>
                <div>
                    <h5 class="fw-bold mb-2">Confirmation of Payment</h5>
                    <p class="mb-0">
                        Upon successful payment, a confirmation slip will be emailed to you.
                        This may be presented as proof of payment to redeem your tour package.
                    </p>
                </div>
            </div>
        </div>

        <!-- Cancellation -->
        <div class="card policy-card mb-4">
            <div class="card-body p-4 d-flex gap-3">
                <div class="icon-box"><i class="bi bi-x-circle"></i></div>
                <div>
                    <h5 class="fw-bold mb-2">Cancellation & No Show Policy</h5>
                    <p>
                        Each tour or hotel has its own cancellation policy. Combo tours may be cancelled,
                        but partial cancellation voids the combo offer. Tourist visa fees are non-refundable.
                    </p>
                    <p class="mb-0">
                        No refunds will be issued for no-shows, unused services, or missed tours.
                    </p>
                </div>
            </div>
        </div>

        <!-- Itinerary -->
        <div class="card policy-card mb-4">
            <div class="card-body p-4 d-flex gap-3">
                <div class="icon-box"><i class="bi bi-map"></i></div>
                <div>
                    <h5 class="fw-bold mb-2">Itinerary Amendments</h5>
                    <p class="mb-0">
                        Itineraries are subject to change due to weather, local conditions, or airline
                        schedules. Minor changes may be made to ensure smooth operations.
                    </p>
                </div>
            </div>
        </div>

        <!-- Insurance -->
        <div class="card policy-card mb-4">
            <div class="card-body p-4 d-flex gap-3">
                <div class="icon-box"><i class="bi bi-shield-plus"></i></div>
                <div>
                    <h5 class="fw-bold mb-2">Travel Insurance</h5>
                    <p class="mb-0">
                        Travel insurance is strongly recommended. Devotion Travel and Tourism does not
                        provide insurance and will not be responsible for related costs.
                    </p>
                </div>
            </div>
        </div>

        <!-- Passport -->
        <div class="card policy-card mb-4">
            <div class="card-body p-4 d-flex gap-3">
                <div class="icon-box"><i class="bi bi-passport"></i></div>
                <div>
                    <h5 class="fw-bold mb-2">Passports & Visas</h5>
                    <p class="mb-0">
                        Guests are responsible for valid passports, visas, and required travel permits.
                    </p>
                </div>
            </div>
        </div>

        <!-- Liability -->
        <div class="card policy-card mb-4">
            <div class="card-body p-4 d-flex gap-3">
                <div class="icon-box"><i class="bi bi-exclamation-triangle"></i></div>
                <div>
                    <h5 class="fw-bold mb-2">Liability</h5>
                    <p class="mb-0">
                        Devotion Travel and Tourism acts as an agent only and is not liable for losses,
                        injuries, delays, or events beyond our control.
                    </p>
                </div>
            </div>
        </div>

        <!-- Disputes -->
        <div class="card policy-card mb-4">
            <div class="card-body p-4 d-flex gap-3">
                <div class="icon-box"><i class="bi bi-gavel"></i></div>
                <div>
                    <h5 class="fw-bold mb-2">Disputes</h5>
                    <p class="mb-0">
                        Any disputes shall be governed by the laws of the country where the tour takes place.
                    </p>
                </div>
            </div>
        </div>

        <!-- Misc -->
        <div class="card policy-card mb-4">
            <div class="card-body p-4 d-flex gap-3">
                <div class="icon-box"><i class="bi bi-info-circle"></i></div>
                <div>
                    <h5 class="fw-bold mb-2">Miscellaneous</h5>
                    <p class="mb-0">
                        Devotion Travel and Tourism reserves the right to amend these terms at any time.
                    </p>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="last-updated mt-4">
            By booking with Devotion Travel and Tourism, you acknowledge that you have read,
            understood, and agreed to these terms and conditions.
        </div>

    </div>

<?php
include_once( 'elements/footer.php' );
?>