<div class="container-lg mt-4">
    <div class="row justify-content-center">
        <div class="col-xl-7 col-lg-8 col-md-10">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">Contact System Administrator</div>
                </div>
                <div class="card-body p-4">
                    <p class="text-muted mb-4">
                        Need help with your account, book reviews, or technical issues? Send a message directly to the system administrator.
                    </p>

                    <?php if (!empty($success)): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= htmlspecialchars($success) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= htmlspecialchars($error) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form action="<?= ROOT_URL ?>author/sendSupport" method="POST">
                        <div class="row gy-3">
                            <div class="col-md-6">
                                <label for="student_name" class="form-label text-default">Your Name</label>
                                <input type="text"
                                       class="form-control form-control-lg"
                                       id="student_name"
                                       name="student_name"
                                       value="<?= htmlspecialchars($_SESSION['username'] ?? '') ?>"
                                       placeholder="Enter your name"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label for="student_email" class="form-label text-default">Your Email</label>
                                <input type="email"
                                       class="form-control form-control-lg"
                                       id="student_email"
                                       name="student_email"
                                       value="<?= htmlspecialchars($_SESSION['email'] ?? '') ?>"
                                       placeholder="Enter your email"
                                       required>
                            </div>

                            <div class="col-12">
                                <label for="subject" class="form-label text-default">Subject</label>
                                <select class="form-control form-control-lg" id="subject" name="subject" required>
                                    <option value="" disabled selected>Select a support topic</option>
                                    <option value="Account & Login Issue">Account &amp; Login Issue</option>
                                    <option value="Book Review Submission">Book Review Submission</option>
                                    <option value="Category Request">Category Request</option>
                                    <option value="Bug Report">Bug Report</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label for="message" class="form-label text-default">Message</label>
                                <textarea class="form-control form-control-lg"
                                          id="message"
                                          name="message"
                                          rows="6"
                                          placeholder="Describe your issue or question in detail..."
                                          required></textarea>
                            </div>

                            <div class="col-12 d-flex justify-content-between align-items-center mt-3">
                                <a href="<?= ROOT_URL ?>review/getReviews" class="btn btn-light">Back to Reviews</a>
                                <button type="submit" class="btn btn-lg btn-primary">
                                    <i class="ri-send-plane-line me-1"></i> Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>