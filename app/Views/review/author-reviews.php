<div class="container-fluid my-4">
    <!-- Header & Create Button -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-semibold mb-1"><?= htmlspecialchars($pageTitle ?? 'Your Reviews') ?></h4>
            <p class="text-muted mb-0">Manage the book reviews you have published.</p>
        </div>
        <a href="<?= ROOT_URL ?>review/create" class="btn btn-primary btn-wave">
            <i class="ri-add-line me-1 align-middle"></i> Create Review
        </a>
    </div>

    <!-- Error Alert (if catch block triggers) -->
    <?php if (!empty($message)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Empty State -->
    <?php if (empty($reviews)): ?>
        <div class="card custom-card">
            <div class="card-body text-center py-5">
                <i class="ri-book-open-line fs-1 text-muted d-block mb-3"></i>
                <h5 class="fw-semibold mb-2">You haven't written any reviews yet</h5>
                <p class="text-muted mb-4">Share your thoughts on a book to get started.</p>
                <a href="<?= ROOT_URL ?>review/create" class="btn btn-primary">
                    Write Your First Review
                </a>
            </div>
        </div>
    <?php else: ?>
        <!-- Reviews Grid -->
        <div class="row g-4">
            <?php foreach ($reviews as $review): ?>
                <?php
                    $imagePath = !empty($review['image_name'])
                        ? UPLOAD_URL . rawurlencode($review['image_name'])
                        : PUBLIC_PATH . 'assets/images/media/media-22.jpg';
                ?>
                <div class="col-xl-4 col-lg-6 col-md-6 col-12">
                    <div class="card custom-card h-100 d-flex flex-column">
                        <img src="<?= htmlspecialchars($imagePath) ?>"
                             class="card-img-top"
                             alt="<?= htmlspecialchars($review['title'] ?? 'Book cover') ?>"
                             style="height: 220px; object-fit: cover;">

                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <?php if (!empty($review['category_name'])): ?>
                                    <span class="badge bg-info-transparent">
                                        <?= htmlspecialchars($review['category_name']) ?>
                                    </span>
                                <?php else: ?>
                                    <span></span>
                                <?php endif; ?>

                                <?php if (!empty($review['created_at'])): ?>
                                    <small class="text-muted">
                                        <?= htmlspecialchars(date('M d, Y', strtotime($review['created_at']))) ?>
                                    </small>
                                <?php endif; ?>
                            </div>

                            <h6 class="card-title fw-semibold text-truncate mb-2"
                                title="<?= htmlspecialchars($review['title'] ?? '') ?>">
                                <?= htmlspecialchars($review['title'] ?? 'Untitled Review') ?>
                            </h6>

                            <p class="card-text text-muted flex-grow-1 mb-0"
                               style="display: -webkit-box; line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                <?= htmlspecialchars($review['summary'] ?? '') ?>
                            </p>
                        </div>

                        <div class="card-footer d-flex justify-content-between align-items-center gap-2">
                            <a href="<?= ROOT_URL ?>review/detail/<?= (int)$review['id'] ?>"
                               class="btn btn-sm btn-outline-primary">
                                View
                            </a>

                            <div class="d-flex gap-2">
                                <a href="<?= ROOT_URL ?>review/edit/<?= (int)$review['id'] ?>"
                                   class="btn btn-sm btn-info"
                                   aria-label="Edit review">
                                    Edit
                                </a>

                                <form action="<?= ROOT_URL ?>review/delete/<?= (int)$review['id'] ?>"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this review?');">
                                    <button type="submit"
                                            class="btn btn-sm btn-danger"
                                            aria-label="Delete review">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>