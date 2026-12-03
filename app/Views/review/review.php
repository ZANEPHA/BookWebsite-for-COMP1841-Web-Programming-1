<?php
    $reviews = $reviews ?? [];
    $categories = $categories ?? [];
    $carouselReviews = array_slice($reviews, 0, 3);
    $topRightReviews = array_slice($reviews, 0, 2);
    $featuredReviews = array_slice($reviews, 0, 4);
    $topicImages = ['media-73.jpg', 'media-74.jpg', 'media-75.jpg', 'media-76.jpg', 'media-77.jpg', 'media-78.jpg'];
?>

<div class="container-lg my-5">
    <div class="row">

        <div class="col-xxl-6 col-xl-12">
            <div class="card custom-card overflow-hidden">
                <div class="card-body p-0">
                    <div id="carouselExampleSlidesOnly" class="carousel slide carousel-fade" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <?php if (!empty($carouselReviews)): ?>
                                <?php foreach ($carouselReviews as $index => $review): ?>
                                    <?php
                                        $img = !empty($review['image_name'])
                                            ? UPLOAD_URL . htmlspecialchars($review['image_name'])
                                            : PUBLIC_PATH . '/assets/images/media/media-70.jpg';
                                        $detailUrl = ROOT_URL . 'review/detail/' . $review['id'];
                                    ?>
                                    <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>" data-bs-interval="3000">
                                        <a href="<?= $detailUrl ?>">
                                            <img src="<?= $img ?>" class="d-block w-100" alt="<?= htmlspecialchars($review['title'] ?? '') ?>" style="height: 380px; object-fit: cover;">
                                            <div class="carousel-caption blog-caption text-start">
                                                <p class="mb-2"><?= htmlspecialchars($review['summary'] ?? '') ?></p>
                                                <h6 class="fw-semibold mb-2 text-fixed-white"><?= htmlspecialchars($review['title'] ?? '') ?></h6>
                                                <div class="fw-semibold">
                                                    <?= htmlspecialchars($review['author_name'] ?? 'Unknown') ?> - 
                                                    <span class="fs-11 op-7 fw-normal"><?= date('d, M Y', strtotime($review['created_at'])) ?></span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="p-5 text-center text-muted">No featured book reviews yet.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xxl-6 col-xl-12">
            <div class="row">
                <?php foreach ($topRightReviews as $review): ?>
                    <?php
                        $img = !empty($review['image_name'])
                            ? UPLOAD_URL . htmlspecialchars($review['image_name'])
                            : PUBLIC_PATH . '/assets/images/media/media-36.jpg';
                        $detailUrl = ROOT_URL . 'review/detail/' . $review['id'];
                    ?>
                    <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6 col-sm-6">
                        <div class="card custom-card">
                            <a href="<?= $detailUrl ?>">
                                <img src="<?= $img ?>" class="card-img-top" alt="<?= htmlspecialchars($review['title'] ?? '') ?>" style="height: 180px; object-fit: cover;">
                            </a>
                            <div class="card-body">
                                <a href="<?= $detailUrl ?>" class="fw-semibold fs-14 text-dark mb-1 d-block text-truncate">
                                    <?= htmlspecialchars($review['title'] ?? '') ?>
                                </a>
                                <p class="card-text text-muted mb-3 text-truncate">
                                    <?= htmlspecialchars($review['summary'] ?? '') ?>
                                </p>
                                <a href="<?= $detailUrl ?>" class="btn btn-primary-light">Read More</a>
                            </div>
                            <div class="card-footer">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <p class="mb-0 fw-semibold"><?= htmlspecialchars($review['author_name'] ?? 'Unknown') ?></p>
                                        <p class="text-muted fs-10 mb-0"><?= date('d, M Y', strtotime($review['created_at'])) ?></p>
                                    </div>
                                    <?php if (!empty($_SESSION['user_id']) && $_SESSION['user_id'] == $review['author_id']): ?>
                                        <div class="btn-list">
                                            <a href="<?= ROOT_URL ?>review/edit/<?= $review['id'] ?>" aria-label="Edit" class="btn btn-icon btn-warning-light btn-sm">
                                                <i class="ri-edit-line"></i>
                                            </a>
                                            <form action="<?= ROOT_URL ?>review/delete/<?= $review['id'] ?>" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this book review?');">
                                                <button aria-label="Delete" type="submit" class="btn btn-icon btn-danger-light btn-sm">
                                                    <i class="ri-delete-bin-line"></i>
                                                </button>
                                            </form>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if (!empty($categories)): ?>
            <div class="col-xl-12">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0 fw-semibold">Popular Topics</h5>
                    <p class="mb-0 fw-semibold">
                        <a href="<?= ROOT_URL ?>category" class="text-primary"><u>View All</u></a>
                    </p>
                </div>
                <div class="row">
                    <?php foreach (array_slice($categories, 0, 6) as $i => $cat): ?>
                        <div class="col-xxl-2 col-xl-2 col-md-4 col-sm-4 col-6">
                            <a href="javascript:void(0);">
                                <div class="card custom-card bg-dark overlay-card text-fixed-white">
                                    <img src="<?= PUBLIC_PATH ?>/assets/images/media/<?= $topicImages[$i % count($topicImages)] ?>" class="card-img" alt="<?= htmlspecialchars($cat['name']) ?>">
                                    <div class="card-img-overlay d-flex flex-column p-0 over-content-bottom">
                                        <div class="card-footer border-top-0">
                                            <h6 class="fw-semibold mb-0 text-fixed-white"><?= htmlspecialchars($cat['name']) ?></h6>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="col-xl-12">
            <div class="row">
                <div class="col-xl-8 col-xxl-8 col-lg-12 col-md-12">
                    <div class="row">
                        <?php if (!empty($reviews)): ?>
                            <?php foreach ($reviews as $review): ?>
                                <?php
                                    $img = !empty($review['image_name'])
                                        ? UPLOAD_URL . htmlspecialchars($review['image_name'])
                                        : PUBLIC_PATH . '/assets/images/media/media-26.jpg';
                                    $detailUrl = ROOT_URL . 'review/detail/' . $review['id'];
                                ?>
                                <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6">
                                    <div class="card custom-card">
                                        <a href="<?= $detailUrl ?>">
                                            <img src="<?= $img ?>" class="card-img-top" alt="<?= htmlspecialchars($review['title'] ?? '') ?>" style="height: 200px; object-fit: cover;">
                                        </a>
                                        <div class="card-body">
                                            <a href="<?= $detailUrl ?>" class="fw-semibold fs-14 text-dark mb-1 d-block text-truncate">
                                                <?= htmlspecialchars($review['title'] ?? '') ?>
                                            </a>
                                            <p class="card-text text-muted mb-3 text-truncate">
                                                <?= htmlspecialchars($review['summary'] ?? '') ?>
                                            </p>
                                            <a href="<?= $detailUrl ?>" class="btn btn-primary-light">Read More</a>
                                        </div>
                                        <div class="card-footer">
                                            <div class="d-flex flex-wrap align-items-center justify-content-between">
                                                <div>
                                                    <p class="mb-0 fw-semibold"><?= htmlspecialchars($review['author_name'] ?? 'Unknown') ?></p>
                                                    <p class="text-muted fs-10 mb-0"><?= date('d, M Y', strtotime($review['created_at'])) ?></p>
                                                </div>
                                                <?php if (!empty($_SESSION['user_id']) && $_SESSION['user_id'] == $review['author_id']): ?>
                                                    <div class="btn-list">
                                                        <a href="<?= ROOT_URL ?>review/edit/<?= $review['id'] ?>" aria-label="Edit" class="btn btn-icon btn-warning-light btn-sm m-1">
                                                            <i class="ri-edit-line"></i>
                                                        </a>
                                                        <form action="<?= ROOT_URL ?>review/delete/<?= $review['id'] ?>" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this book review?');">
                                                            <button aria-label="Delete" type="submit" class="btn btn-icon btn-danger-light btn-sm m-1">
                                                                <i class="ri-delete-bin-line"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="col-12">
                                <div class="card custom-card">
                                    <div class="card-body text-center text-muted py-5">
                                        No book reviews found.
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-xl-4 col-xxl-4 col-lg-12 col-md-12">
                    <div class="card custom-card">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <div class="card-title">
                                Recent Reviews
                            </div>
                            <div>
                                <span class="badge bg-primary-transparent"><?= count($reviews) ?> Reviews</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <ul class="list-group">
                                <?php if (!empty($featuredReviews)): ?>
                                    <?php foreach ($featuredReviews as $review): ?>
                                        <?php
                                            $thumb = !empty($review['image_name'])
                                                ? UPLOAD_URL . htmlspecialchars($review['image_name'])
                                                : PUBLIC_PATH . '/assets/images/media/media-39.jpg';
                                            $detailUrl = ROOT_URL . 'review/detail/' . $review['id'];
                                        ?>
                                        <li class="list-group-item">
                                            <div class="d-flex gap-2 align-items-center">
                                                <span class="avatar avatar-xl me-2 flex-shrink-0">
                                                    <img src="<?= $thumb ?>" class="img-fluid" alt="<?= htmlspecialchars($review['title'] ?? '') ?>">
                                                </span>
                                                <div class="flex-fill overflow-hidden">
                                                    <a href="<?= $detailUrl ?>" class="fs-14 fw-semibold mb-0 d-block text-truncate">
                                                        <?= htmlspecialchars($review['title'] ?? '') ?>
                                                    </a>
                                                    <p class="mb-1 popular-blog-content text-truncate">
                                                        <?= htmlspecialchars($review['summary'] ?? '') ?>
                                                    </p>
                                                    <span class="text-muted fs-11">
                                                        <?= date('d, M Y', strtotime($review['created_at'])) ?>
                                                    </span>
                                                </div>
                                                <div class="flex-shrink-0">
                                                    <a href="<?= $detailUrl ?>" class="btn btn-icon btn-light btn-sm rtl-rotate">
                                                        <i class="ri-arrow-right-s-line"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </li>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <li class="list-group-item text-center text-muted">No reviews yet.</li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>