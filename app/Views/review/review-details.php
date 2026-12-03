<div class="container-lg my-5">
    <div class="row">
        <div class="col-xl-8">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-body">
                            <p class="fs-18 fw-semibold mb-1">
                                <?= htmlspecialchars($review['title'] ?? '') ?>
                            </p>
                            <div class="d-sm-flex align-items-center">
                                <div class="d-flex align-items-center flex-fill">
                                    <div>
                                        <p class="mb-0 fw-semibold">
                                            <?= htmlspecialchars($review['author_name'] ?? 'Unknown') ?> - 
                                            <span class="fs-11 text-muted fw-normal">
                                                <?= date('D, d M Y', strtotime($review['created_at'])) ?>
                                            </span>
                                        </p>
                                    </div>
                                </div>
                                <div class="mt-sm-0 mt-2">
                                    <span class="badge bg-primary me-1">
                                        <?= htmlspecialchars($review['category_name'] ?? 'Book Review') ?>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <?php if (!empty($review['image_name'])): ?>
                            <a href="javascript:void(0);">
                                <img src="<?= UPLOAD_URL . htmlspecialchars($review['image_name']) ?>" 
                                     class="card-img rounded-0 blog-details-img" 
                                     alt="<?= htmlspecialchars($review['title'] ?? '') ?>">
                            </a>
                        <?php endif; ?>

                        <?php if (!empty($_SESSION['user_id']) && $_SESSION['user_id'] == $review['author_id']): ?>
                            <div class="card-body border-bottom border-block-end-dashed">
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <a href="<?= ROOT_URL ?>review/edit/<?= $review['id'] ?>" class="btn btn-sm btn-warning-light">
                                        <i class="ri-edit-line me-1 align-middle d-inline-block"></i>Edit
                                    </a>
                                    <form action="<?= ROOT_URL ?>review/delete/<?= $review['id'] ?>" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this book review?');">
                                        <button type="submit" class="btn btn-sm btn-danger-light">
                                            <i class="ri-delete-bin-line me-1 align-middle d-inline-block"></i>Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="card-body">
                            <?php if (!empty($review['summary'])): ?>
                                <h6 class="fw-semibold mb-3">
                                    <?= htmlspecialchars($review['summary']) ?>
                                </h6>
                            <?php endif; ?>

                            <div class="mb-4 text-muted lh-lg">
                                <?= nl2br(htmlspecialchars($review['content'] ?? '')) ?>
                            </div>

                            <div class="text-center mt-4">
                                <a href="<?= ROOT_URL ?>review/getReviews" class="btn btn-primary">
                                    Back to All Book Reviews
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-body text-center p-4">
                            <p class="mb-1 fs-15 fw-semibold text-dark lh-1">
                                <?= htmlspecialchars($review['author_name'] ?? 'Unknown') ?>
                            </p>
                            <p class="fs-12 text-muted mb-1">
                                <?= htmlspecialchars($review['author_email'] ?? '') ?>
                            </p>
                            <p class="text-muted mb-0 p-3 pb-0">
                                Book reviewer and contributor.
                            </p>
                        </div>
                    </div>
                </div>
                <div id="recent-reviews" class="col-xl-12">
                    <?php include __DIR__ . '/recent-book-reviews.php'; ?>
                </div>
            </div>
        </div>
    </div>
</div>