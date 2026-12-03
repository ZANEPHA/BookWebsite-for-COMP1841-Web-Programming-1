<div class="row mt-4">
    <div class="col-md-4"></div>
    <div class="col-md-4">
        <div class="card custom-card">
            <div class="card-body p-5">
                <p class="h5 fw-semibold mb-2 text-center">Sign In</p>
                <p class="mb-4 text-muted op-7 fw-normal text-center">Please enter your email and password to sign in</p>

                <form action="<?= ROOT_URL ?>author/handleLogin" method="post">
                    <div class="row gy-3">
                        <div class="col-xl-12">
                            <label for="email" class="form-label text-default">Email</label>
                            <input type="email" name="email" id="email" class="form-control form-control-lg" placeholder="Enter your email">
                        </div>
                        <div class="col-xl-12 mb-2">
                            <label for="password" class="form-label text-default d-block">Password</label>
                            <div class="input-group">
                                <input type="password" name="password" id="password" class="form-control form-control-lg" />
                            </div>
                        </div>
                        <div class="col-xl-12 d-grid mt-2">
                            <button type="submit" class="btn btn-lg btn-primary">Sign In</button>
                        </div>
                    </div>
                </form>

                <div class="text-center">
                    <p class="fs-12 text-muted mt-3">Dont have an account? <a href="<?= ROOT_URL ?>author/create" class="text-primary">Sign Up</a></p>
                </div>
            </div>
        </div>
    </div>
</div>