<?php include("includes/header.php"); ?>

<!-- Page Content -->
<section class="vh-100 bg-light">
  <div class="container py-5 h-100">
    <div class="row justify-content-center align-items-center h-100">
      <div class="col-md-8 col-lg-6 col-xl-5">
        <div class="card shadow-sm rounded-4">
          <div class="card-body p-4 p-md-5">

            <h3 class="mb-4 text-center fw-bold text-primary">📝 Create Account</h3>

            <form action="actions/register_action.php" method="post">

              <div class="form-outline mb-4">
                <label class="form-label" for="username">Username</label>
                <input type="text" id="username" name="username" class="form-control form-control-lg" required />
              </div>

              <div class="form-outline mb-4">
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control form-control-lg" required />
              </div>

              <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-lg">Register</button>
              </div>

              <p class="text-center mt-3 mb-0 small">
                Already have an account?
                <a href="login.php" class="text-decoration-none text-danger fw-bold">Login here</a>
              </p>
            </form>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<?php include("includes/footer.php"); ?>
