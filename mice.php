<?php
include_once('elements/header.php');
?>

<style>
    .mice-card {
        border-radius: 1.25rem;
        overflow: hidden;
        transition: all .4s ease;
    }

    .mice-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 1.5rem 3rem rgba(0, 0, 0, .15);
    }

    .mice-img {
        position: relative;
    }

    .mice-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .mice-label {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(0, 0, 0, .7), transparent);
        display: flex;
        align-items: end;
        padding: 1.5rem;
        font-size: 1.5rem;
        font-weight: 700;
        color: #fff;
    }
</style>

<!-- Start Breadcrumb section -->
    <div class="breadcrumb-section mt-100" style="background-image:linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)), url(assets/img/innerpages/breadcrumb-bg1.jpg);">  
        <div class="container">
            <div class="banner-content">
                <h1>M.I.C.E.</h1>
                <ul class="breadcrumb-list">
                    <li><a href="index.php">Home</a></li>
                    <li>M.I.C.E.</li>
                </ul>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb section -->

<section class="py-5 bg-light">
    <div class="container">

        <!-- INTRO -->
        <div class="text-center mb-5">
            <h2 class="fw-bold">What is <span class="text-theme">M.I.C.E.</span> Tourism?</h2>
            <p class="text-muted col-lg-8 mx-auto">
                MICE stands for Meetings, Incentives, Conferences & Events. It focuses on corporate travel, professional gatherings and experience-driven business tourism.
            </p>
        </div>

        <!-- MEETINGS -->
        <div class="row align-items-center g-4 mb-5">
            <div class="col-lg-6">
                <div class="mice-card">
                    <div class="mice-img">
                        <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87" class="img-fluid" alt="">
                        <div class="mice-label">MEETINGS</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <h4 class="fw-bold">Corporate Meetings</h4>
                <p class="text-muted">
                    Meetings is formal gathering of people who are employees and professionals to conduct a business activity or for formal discussions sometimes combined with informal activities.
                </p>
                <p class="text-muted">
                    Some forms of meetings are board Meetings, annual general meetings or AGM’s, Management Meetings, training or on boarding meetings, meetings with   associates, partners, suppliers, dealers, etc. planning meets.
                </p>
                <p class="text-muted">
                    It can also include product launches and team building meetings.
                </p>
            </div>
        </div>

        <!-- INCENTIVES -->
        <div class="row align-items-center g-4 mb-5 flex-lg-row-reverse">
            <div class="col-lg-6">
                <div class="mice-card">
                    <div class="mice-img">
                        <img src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d" class="img-fluid" alt="">
                        <div class="mice-label">INCENTIVES</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <h4 class="fw-bold">Incentive Travel</h4>
                <p class="text-muted">
                    Incentives is totally different segment of M.I.C.E. and type of meeting where the purpose as not business leisure.
                </p>
                <p class="text-muted">
                    Incentive events are fun and leisure tours and trips planned for employees, staff or for associates and even sometimes for customers as a reward or recognition for their contribution or support.
                </p>
                <p class="text-muted">
                    Incentive usually include a group travel with hotel stay, local travel, dinners, fun & recreational activities, and more.
                </p>
            </div>
        </div>

        <!-- CONFERENCES -->
        <div class="row align-items-center g-4 mb-5">
            <div class="col-lg-6">
                <div class="mice-card">
                    <div class="mice-img">
                        <img src="https://images.unsplash.com/photo-1505373877841-8d25f7d46678" class="img-fluid" alt="">
                        <div class="mice-label">CONFERENCES</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <h4 class="fw-bold">Professional Conferences</h4>
                <p class="text-muted">
                    Conferences or often called as conventions are also a form of meetings but with wider and higher number of participation. This participation is usually not limited to one company or organisation.
                </p>

                <p class="text-muted">
                    Also this type of meetings can last for few days and are often organised by professional or industry bodies and associations.
                </p>
                
                <p class="text-muted">
                    These often may include small exhibitions.
                </p>
            </div>
        </div>

        <!-- EVENTS -->
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <h4 class="fw-bold">Corporate Events</h4>
                <p class="text-muted">
                    Corporate events are an effective way for companies to engage with employees or customers.
                </p>
                <p class="text-muted">
                    They can have various purposes, from announcing important changes to creating networking opportunities.
                </p>
            </div>
            <div class="col-lg-6">
                <div class="mice-card">
                    <div class="mice-img">
                        <img src="https://images.unsplash.com/photo-1519677100203-a0e668c92439" class="img-fluid" alt="">
                        <div class="mice-label">EVENTS</div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<?php
include_once('elements/footer.php');
?>