<div class="container-lg">
    <div class="row justify-content-center align-items-center authentication authentication-basic h-100">
        <div class="col-xxl-4 col-xl-5 col-lg-5 col-md-6 col-sm-8 col-12">
            <div class="mt-4 d-flex justify-content-center">
            </div>
            <div class="card custom-card">
                <div class="card-body p-5">
                    <p class="h5 fw-semibold mb-2 text-center">Author Sign Up</p>
                    <p class="mb-4 text-muted op-7 fw-normal text-center">Welcome & Join us to start reviewing Books!</p>
                    
                    <form action="<?= ROOT_URL ?>author/store" method="POST">
                        <div class="row gy-3">
                            <div class="col-xl-12">
                                <label for="full_name" class="form-label text-default">Full Name</label>
                                <input type="text" class="form-control form-control-lg" name="full_name" id="full_name" placeholder="Enter your full name">
                            </div>
                            <div class="col-xl-12">
                                <label for="email" class="form-label text-default">Email</label>
                                <input type="text" class="form-control form-control-lg" name="email" id="email" placeholder="Enter your email">
                            </div>
                            <div class="col-xl-12">
                                <label for="user_name" class="form-label text-default">Username</label>
                                <input type="text" class="form-control form-control-lg" name="user_name" id="user_name" placeholder="Enter your username">
                            </div>
                            <div class="col-xl-12">
                                <label for="password" class="form-label text-default">Password</label>
                                <div class="input-group">
                                    <input type="password" class="form-control form-control-lg" name="password" id="password" placeholder="Enter your password">
                                    <button class="btn btn-light" onclick="createpassword('password',this)" type="button" id="button-addon2"><i class="ri-eye-off-line align-middle"></i></button>
                                </div>
                            </div>
                            <div class="col-xl-12 mb-2">
                                <label for="confirm_password" class="form-label text-default">Confirm Password</label>
                                <div class="input-group">
                                    <input type="password" class="form-control form-control-lg" name="confirm_password" id="confirm_password" placeholder="Confirm your password">
                                    <button class="btn btn-light" onclick="createpassword('confirm_password',this)" type="button" id="button-addon21"><i class="ri-eye-off-line align-middle"></i></button>
                                </div>
                            </div>
                            <div class="col-xl-12 d-grid mt-2">
                                <button type="submit" class="btn btn-lg btn-primary">Create Account</button>
                            </div>
                        </div>
                        <div class="text-center">
                            <p class="fs-12 text-muted mt-3">Already have an account? <a href="<?= ROOT_URL ?>author/login" class="text-primary">Sign In</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>