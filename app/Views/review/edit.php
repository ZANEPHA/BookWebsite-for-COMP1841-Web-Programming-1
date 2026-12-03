<div class="container-lg mt-4">
    <div class="row">
        <div class="col-lg-8 col-md-12">
            <div class="card custom-card">
                <div class="card-body p-5">
                    <p class="h5 fw-semibold mb-2 text-center">Edit Your Review</p>
                    <p class="mb-4 text-muted op-7 fw-normal text-center">Chỉnh sửa bài viết</p>

                    <form action="<?= ROOT_URL ?>review/update/<?= $review['id'] ?>" method="POST" enctype="multipart/form-data">
                        <div class="row gy-3">
                            <div class="col-xl-12">
                                <label for="title" class="form-label text-default">Title</label>
                                <input type="text"
                                       class="form-control form-control-lg"
                                       name="title"
                                       id="title"
                                       value="<?= htmlspecialchars($review['title'] ?? '') ?>"
                                       placeholder="Tiêu đề bài viết"
                                       required>
                            </div>

                            <div class="col-xl-12">
                                <label for="summary" class="form-label text-default">Summary</label>
                                <textarea rows="4"
                                          class="form-control form-control-lg"
                                          name="summary"
                                          id="summary"
                                          placeholder="Tóm tắt bài viết"><?= htmlspecialchars($review['summary'] ?? '') ?></textarea>
                            </div>

                            <div class="col-xl-12">
                                <label for="content" class="form-label text-default">Content</label>
                                <textarea rows="10"
                                          class="form-control form-control-lg"
                                          name="content"
                                          id="content"
                                          placeholder="Nội dung bài viết"><?= htmlspecialchars($review['content'] ?? '') ?></textarea>
                            </div>

                            <div class="col-xl-12">
                                <label for="category_id" class="form-label text-default">Category</label>
                                <select name="category_id" id="category_id" class="form-control form-control-lg" required>
                                    <option value="" disabled>===Chọn Category===</option>
                                    <?php if (!empty($categories)): ?>
                                        <?php foreach ($categories as $category): ?>
                                            <option value="<?= $category['id'] ?>" <?= ($category['id'] == $review['category_id']) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($category['name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <div class="col-xl-12">
                                <label for="image_name" class="form-label text-default">Image</label>
                                <?php if (!empty($review['image_name'])): ?>
                                    <div class="mb-2">
                                        <img src="<?= UPLOAD_URL . htmlspecialchars($review['image_name']) ?>"
                                             alt="<?= htmlspecialchars($review['title'] ?? '') ?>"
                                             class="rounded border d-block"
                                             style="max-height: 180px; object-fit: cover;">
                                        <small class="text-muted">Current cover image (leave empty to keep)</small>
                                    </div>
                                <?php endif; ?>
                                <input type="file" accept="image/*" class="form-control form-control-lg" name="image_name" id="image_name" />
                            </div>

                            <div class="col-xl-12 d-flex gap-2 mt-3">
                                <a href="<?= ROOT_URL ?>review/detail/<?= $review['id'] ?>" class="btn btn-lg btn-light w-50">Cancel</a>
                                <button type="submit" class="btn btn-lg btn-primary w-50">Update</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div id="recent-reviews" class="col-lg-4 col-md-12">
            <?php include __DIR__ . '/recent-book-reviews.php'; ?>
        </div>
    </div>
</div>