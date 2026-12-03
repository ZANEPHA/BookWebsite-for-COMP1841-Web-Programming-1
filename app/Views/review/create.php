<div class="container-lg">
    <div class="row h-100">
        <div class="col-md-6 col-sm-12">
            <div class="card custom-card">
                <div class="card-body p-5 center">
                    <p class="h5 fw-semibold mb-2 text-center">Your Review</p>
                    <p class="mb-4 text-muted op-7 fw-normal text-center">Tạo bài viết</p>

                    <form action="<?= ROOT_URL ?>review/store" method="POST" enctype="multipart/form-data">
                        <div class="row gy-3">
                            <div class="col-xl-12">
                                <label for="title" class="form-label text-default">Title</label>
                                <input type="text" class="form-control form-control-lg" name="title" id="title" placeholder="Tiêu đề bài viết">
                            </div>
                            <div class="col-xl-12">
                                <label for="summary" class="form-label text-default">Summary</label>
                                <textarea rows="4" class="form-control form-control-lg" name="summary" id="summary" placeholder="Mô tả danh mục"></textarea>
                            </div>
                            <div class="col-xl-12">
                                <label for="content" class="form-label text-default">Content</label>
                                <textarea rows="10" class="form-control form-control-lg" name="content" id="content" placeholder="Mô tả danh mục"></textarea>
                            </div>
                            <div class="col-xl-12">
                                <label for="category_id" class="form-label text-default">Category</label>
                                <select name="category_id" id="category_id" class="form-select" required>
                                <option value="" disabled selected>-- Select Category --</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= htmlspecialchars($category['id']) ?>">
                                        <?= htmlspecialchars($category['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            </div>

                            <div class="col-xl-12">
                                <label for="image_name" class="form-label text-default">Image</label>
                                <input type="file" accept="image/*" class="form-control form-control-lg" name="image_name" id="image_name" placeholder="Tiêu đề bài viết" />
                            </div>

                            <div class="col-xl-12 d-grid mt-2">
                                <button type="submit" class="btn btn-lg btn-primary">Create</button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
        
        <div id="your-reviews" class="col-md-6 col-sm-12">
            <div class="card custom-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="card-title mb-0">Your Reviews</div>
                    <span class="badge bg-info-transparent">
                        Showing <?= count($yourReviews ?? []) ?> of <?= (int)($totalYourReviews ?? count($yourReviews ?? [])) ?>
                    </span>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table text-nowrap align-middle mb-0">
                            <thead class="table-info">
                                <tr>
                                    <th scope="col">No.</th>
                                    <th scope="col">Title</th>
                                    <th scope="col">Date</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($yourReviews)): ?>
                                    <?php foreach (array_slice($yourReviews, 0, 5) as $index => $review): ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td style="max-width: 180px;" class="text-truncate" title="<?= htmlspecialchars($review['title'] ?? '') ?>">
                                                <?= htmlspecialchars($review['title'] ?? 'Untitled') ?>
                                            </td>
                                            <td>
                                                <?= !empty($review['created_at']) ? htmlspecialchars(date('M d, Y', strtotime($review['created_at']))) : '-' ?>
                                            </td>
                                            <td class="text-nowrap">
                                                <a href="<?= ROOT_URL ?>review/detail/<?= (int)$review['id'] ?>" class="btn btn-primary btn-sm">View</a>
                                                <a href="<?= ROOT_URL ?>review/edit/<?= (int)$review['id'] ?>" class="btn btn-info btn-sm">Edit</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">You haven't written any reviews yet.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <?php if (!empty($yourReviews)): ?>
                    <div class="card-footer text-center">
                        <a href="<?= ROOT_URL ?>review/getYourReviews" class="btn btn-outline-primary btn-sm">
                            Show More
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
</div>