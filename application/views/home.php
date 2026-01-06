<!-- HERO SECTION -->
<div class="bg-primary text-white p-5 rounded">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="display-5 fw-bold">Top Leaders Coaching</h1>
            <p class="lead mt-3">
                India’s trusted coaching for Academic & Competitive Exams.
                Learn from experienced faculty and achieve success.
            </p>

   <?php if(!$this->session->userdata('user_id')): ?>

    <a href="<?= site_url('signup') ?>" class="btn btn-light btn-lg me-2">
        Join Now
    </a>

    <a href="<?= site_url('login') ?>" class="btn btn-outline-light btn-lg">
        Login
    </a>

<?php else: ?>

    <a href="<?= site_url('dashboard') ?>" class="btn btn-light btn-lg">
        Go to Dashboard
    </a>

<?php endif; ?>

        </div>

        <div class="col-md-6 text-center">
            <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png"
                 class="img-fluid" style="max-height:280px">
        </div>
    </div>
</div>

<!-- FEATURES -->
<section class="mt-5">
    <div class="row text-center">
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h4>Expert Faculty</h4>
                    <p>Highly experienced teachers with proven results.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h4>Structured Courses</h4>
                    <p>Well-planned syllabus for school & entrance exams.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h4>Regular Tests</h4>
                    <p>Weekly tests & performance analysis for students.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- COURSES -->
<section class="mt-5">
    <h2 class="text-center mb-4">Our Courses</h2>

    <div class="row">
        <div class="col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5>Class 6 – 8</h5>
                    <p>Foundation building for young learners</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5>Class 9 – 10</h5>
                    <p>Board focused learning with concept clarity</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5>Class 11 – 12</h5>
                    <p>Strong base for competitive exams</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5>NEET / JEE</h5>
                    <p>Result-oriented entrance preparation</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FACULTY -->
<section class="mt-5">
    <h2 class="text-center mb-4">Our Faculty</h2>

    <div class="row text-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <img src="https://cdn-icons-png.flaticon.com/512/1995/1995574.png"
                         class="rounded-circle mb-3" width="100">
                    <h5>Shujaat Sir</h5>
                    <p class="text-muted">Founder & Top Leader</p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <img src="https://cdn-icons-png.flaticon.com/512/1995/1995574.png"
                         class="rounded-circle mb-3" width="100">
                    <h5>Nazim Sir</h5>
                    <p class="text-muted">Senior Faculty Member</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CALL TO ACTION -->
<section class="mt-5 bg-light p-5 rounded text-center">
    <h2>Start Your Success Journey Today</h2>
    <p class="lead">Join Top Leaders Coaching and achieve your dreams.</p>

    <?php if(!$this->session->userdata('user_id')): ?>
        <a href="<?= base_url('signup') ?>" class="btn btn-primary btn-lg">Enroll Now</a>
    <?php endif; ?>
</section>
