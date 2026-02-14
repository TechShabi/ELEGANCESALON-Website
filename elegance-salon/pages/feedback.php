<?php include('../includes/header-public.php'); ?>

<!-- ===================== FEEDBACK SECTION START ===================== -->
<section class="py-5">
    <div class="container">

        <div class="row justify-content-center">
            <div class="col-md-7">

                <div class="card p-4">
                    <h3 class="fw-bold mb-3">Give Your Feedback</h3>
                    <p class="text-muted small mb-4">We value your opinion. Share your feedback with us.</p>

                    <!-- Backend: Form action will be added -->
                    <form method="post" action="<?= BASE_URL ?>messages/save.php">

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Subject</label>
                            <input type="text" name="subject" class="form-control" placeholder="Subject here" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Feedback</label>
                            <textarea class="form-control" name="message" rows="5" placeholder="Type your feedback..." required></textarea>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="feedback-save" class="btn btn-gold-outline">
                                <i class="bi bi-chat-dots me-1"></i>Submit Feedback</button>
                        </div>

                        <!-- Backend: Success / Error message here -->

                    </form>
                </div>

            </div>
        </div>

        <!-- ===================== OPTIONAL: Recent Feedback ===================== -->
        <div class="row mt-5 g-4">
            <div class="col-md-4">
                <div class="card p-3">
                    <p class="small">“Excellent service, very professional staff!”</p>
                    <p class="text-muted small mb-0"><strong>- Ayesha</strong></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3">
                    <p class="small">“Loved the hair styling, will visit again.”</p>
                    <p class="text-muted small mb-0"><strong>- Ali</strong></p>
                </div>
            </div>
        </div>

    </div>
</section>
<!-- ===================== FEEDBACK SECTION END ===================== -->

<?php include('../includes/footer-public.php'); ?>
