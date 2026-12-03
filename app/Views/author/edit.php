<div class="container-lg">
    <div class="row justify-content-center h-100">
        <div class="col-md-6 col-sm-12">
            <div class="card custom-card">
                <div class="card-body p-5">
                    <p class="h5 fw-semibold mb-2 text-center">Edit Author</p>
                    <p class="mb-4 text-muted op-7 fw-normal text-center">Update Username</p>

                    <form action="<?= ROOT_URL ?>author/update/<?= $author['id'] ?>" method="POST">
                        <div class="row gy-3">
                            <div class="col-xl-12">
                                <label for="full_name" class="form-label text-default">Full Name</label>
                                <input type="text" value="<?= htmlspecialchars($author['full_name']) ?>" class="form-control form-control-lg" id="full_name" readonly disabled>
                            </div>

                            <div class="col-xl-12">
                                <label for="email" class="form-label text-default">Email</label>
                                <input type="email" value="<?= htmlspecialchars($author['email']) ?>" class="form-control form-control-lg" id="email" readonly disabled>
                            </div>

                            <div class="col-xl-12">
                                <label for="user_name" class="form-label text-default">Username</label>
                                <input type="text" value="<?= htmlspecialchars($author['user_name']) ?>" class="form-control form-control-lg" name="user_name" id="user_name" placeholder="Nhập username mới" required>
                            </div>

                            <div class="col-xl-12 d-grid gap-2 mt-3">
                                <button type="submit" class="btn btn-lg btn-primary">Update</button>
                                <a href="<?= ROOT_URL ?>author/getAll" class="btn btn-lg btn-light">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>