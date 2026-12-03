<div class="row">
    <div class="col-md-4"></div>
    <div class="col-md-4">
        <div class="card custom-card">
            <div class="card-body p-5">
                <p class="h5 fw-semibold mb-2 text-center">Sign In</p>
                <p class="mb-4 text-muted op-7 fw-normal text-center">Vui lòng nhập Email và Password để đăng nhập</p>

                <form action="<?= ROOT_URL ?>user/handleLogin" method="post">
                    <div class="row gy-3">
                        <div class="col-xl-12">
                            <label for="email" class="form-label text-default">User Name</label>
                            <input type="text" name="email" id="email" class="form-control form-control-lg" placeholder="user name">
                        </div>
                        <div class="col-xl-12 mb-2">
                            <label for="password" class="form-label text-default d-block">Password<a href="reset-password-basic.html" class="float-end text-danger">Forget password ?</a></label>
                            <div class="input-group">
                                <input type="password" name="password" id="password" class="form-control form-control-lg" />
                                <button class="btn btn-light" type="button" onclick="createpassword('signin-password',this)" id="button-addon2"><i class="ri-eye-off-line align-middle"></i></button>
                            </div>
                            <div class="mt-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="" id="defaultCheck1">
                                    <label class="form-check-label text-muted fw-normal" for="defaultCheck1">
                                        Remember password ?
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-12 d-grid mt-2">
                            <button type="submit" class="btn btn-lg btn-primary">Sign In</button>
                        </div>
                    </div>
                </form>

                <div class="text-center">
                    <p class="fs-12 text-muted mt-3">Dont have an account? <a href="sign-up-basic.html" class="text-primary">Sign Up</a></p>
                </div>
                <div class="text-center my-3 authentication-barrier">
                    <span>OR</span>
                </div>
                <div class="btn-list text-center">
                    <button class="btn btn-icon btn-light">
                        <i class="ri-facebook-line fw-bold text-dark op-7"></i>
                    </button>
                    <button class="btn btn-icon btn-light">
                        <i class="ri-google-line fw-bold text-dark op-7"></i>
                    </button>
                    <button class="btn btn-icon btn-light">
                        <i class="ri-twitter-x-line fw-bold text-dark op-7"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4"></div>
</div>