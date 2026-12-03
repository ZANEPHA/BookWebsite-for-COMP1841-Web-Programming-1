        <div>
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">
                        Recent Reviews
                    </div>
                </div>
                <div class="card-body">
                    <ul class="list-group">
                        <?php if (!empty($recentReviews)): ?>
                            <?php foreach ($recentReviews as $review): ?>
                                <?php
                                    $imageSrc = !empty($review['image_name'])
                                        ? UPLOAD_URL . htmlspecialchars($review['image_name'])
                                        : ROOT_URL . 'assets/images/media/media-39.jpg'; // Fallback image
                                    $detailUrl = ROOT_URL . 'review/detail/' . $review['id'];
                                ?>
                                <li class="list-group-item">
                                    <div class="d-flex gap-2 flex-wrap align-items-center">
                                        <span class="avatar avatar-xl me-1">
                                            <img src="<?= $imageSrc ?>" class="img-fluid" alt="<?= htmlspecialchars($review['title']) ?>">
                                        </span>
                                        <div class="flex-fill">
                                            <a href="<?= $detailUrl ?>" class="fs-14 fw-semibold mb-0">
                                                <?= htmlspecialchars($review['title']) ?>
                                            </a>
                                            <p class="mb-1 popular-blog-content text-truncate">
                                                <?= htmlspecialchars($review['summary']) ?>
                                            </p>
                                            <span class="text-muted fs-11">
                                                <?= date('d, M Y', strtotime($review['created_at'])) ?>
                                            </span>
                                        </div>
                                        <div>
                                            <a href="<?= $detailUrl ?>" aria-label="View review" class="btn btn-icon btn-light btn-sm rtl-rotate">
                                                <i class="ri-arrow-right-s-line"></i>
                                            </a>
                                        </div>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li class="list-group-item text-center text-muted">
                                No recent Reviews found.
                            </li>
                        <?php endif; ?>

                        <li class="list-group-item text-center">
                            <a href="<?= ROOT_URL ?>review/getReviews" class="btn btn-primary-light">Load more</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>