</div>
</div>
<!-- End::app-content -->

<div class="modal fade" id="divReviewModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="modalTitle">Modal title</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="modalBody">
        ...
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!--Search Modal Popup-->
<div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="searchModal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-body">
        <div class="input-group">
          <a href="javascript:void(0);" class="input-group-text" id="Search-Grid"><i class="fe fe-search header-link-icon fs-18"></i></a>
          <input type="search" class="form-control border-0 px-2" placeholder="Search" aria-label="Username">
          <a href="javascript:void(0);" class="input-group-text" id="voice-search"><i class="fe fe-mic header-link-icon"></i></a>
          <a href="javascript:void(0);" class="btn btn-light btn-icon" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fe fe-more-vertical"></i>
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="javascript:void(0);">Action</a></li>
            <li><a class="dropdown-item" href="javascript:void(0);">Another action</a></li>
            <li><a class="dropdown-item" href="javascript:void(0);">Something else here</a></li>
            <li>
              <hr class="dropdown-divider">
            </li>
            <li><a class="dropdown-item" href="javascript:void(0);">Separated link</a></li>
          </ul>
        </div>
        <div class="mt-4">
          <p class="font-weight-semibold text-muted mb-2">Are You Looking For...</p>
          <span class="search-tags alert"><i class="fe fe-user me-2"></i>People<a href="javascript:void(0)" class="tag-addon" data-bs-dismiss="alert"><i class="fe fe-x"></i></a></span>
          <span class="search-tags alert"><i class="fe fe-file-text me-2"></i>Pages<a href="javascript:void(0)" class="tag-addon" data-bs-dismiss="alert"><i class="fe fe-x"></i></a></span>
          <span class="search-tags alert"><i class="fe fe-align-left me-2"></i>Articles<a href="javascript:void(0)" class="tag-addon" data-bs-dismiss="alert"><i class="fe fe-x"></i></a></span>
          <span class="search-tags alert"><i class="fe fe-server me-2"></i>Tags<a href="javascript:void(0)" class="tag-addon" data-bs-dismiss="alert"><i class="fe fe-x"></i></a></span>
        </div>
        <div class="my-4">
          <p class="font-weight-semibold text-muted mb-2">Recent Search :</p>
          <div class="p-2 border br-5 d-flex align-items-center text-muted mb-2 alert">
            <a href="notifications.html"><span>Notifications</span></a>
            <a class="ms-auto lh-1" href="javascript:void(0);" data-bs-dismiss="alert" aria-label="Close"><i class="fe fe-x text-muted"></i></a>
          </div>
          <div class="p-2 border br-5 d-flex align-items-center text-muted mb-2 alert">
            <a href="alerts.html"><span>Alerts</span></a>
            <a class="ms-auto lh-1" href="javascript:void(0);" data-bs-dismiss="alert" aria-label="Close"><i class="fe fe-x text-muted"></i></a>
          </div>
          <div class="p-2 border br-5 d-flex align-items-center text-muted mb-0 alert">
            <a href="mail.html"><span>Mail</span></a>
            <a class="ms-auto lh-1" href="javascript:void(0);" data-bs-dismiss="alert" aria-label="Close"><i class="fe fe-x text-muted"></i></a>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <div class="btn-group ms-auto">
          <button type="button" class="btn btn-sm btn-primary-light">Search</button>
          <button type="button" class="btn btn-sm btn-primary">Clear Recents</button>
        </div>
      </div>
    </div>
  </div>
</div>
<!--Search Modal Popup-->


<!--Country Modal Popup-->
<div class="modal fade" id="countryModal" tabindex="-1" aria-labelledby="countryModal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-body p-4">
        <label class="form-label fs-16">Select Location</label>
        <select class="form-control choices-images"></select>
        <label class="form-label fs-16">Select Language</label>
        <select class="form-control" data-trigger>
          <option value="1">English (En)</option>
          <option value="2">Española (ES)</option>
          <option value="3">Français (FR)</option>
          <option value="4">Deutsch (DE)</option>
          <option value="5">Italiana (IT)</option>
          <option value="6">Русский (RU)</option>
          <option value="7">عربي (AR)</option>
          <option value="8">한국인 (KO)</option>
        </select>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary-light" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div>
<!--Country Modal Popup-->
<!-- Footer Start -->
<footer class="footer mt-auto py-3 bg-white text-center">
  <div class="container">
    <span class="text-muted"> 
      Book Review Website made for Coursework Purposes</span> by GCS250084 - Huynh Minh Thanh
    </span>
  </div>
</footer>
<!-- Footer End -->

</div>


<!-- Scroll To Top -->
<div class="scrollToTop">
  <span class="arrow"><i class="ri-arrow-up-s-fill fs-20"></i></span>
</div>
<div id="responsive-overlay"></div>
<!-- Scroll To Top -->

<!-- JQuery JS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap JS -->
<script src="<?= PUBLIC_PATH ?>/assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- Popper JS -->
<script src="<?= PUBLIC_PATH ?>/assets/libs/@popperjs/core/umd/popper.min.js"></script>

<!-- Choices JS -->
<script src="<?= PUBLIC_PATH ?>/assets/libs/choices.js/public/assets/scripts/choices.min.js"></script>




<!-- Defaultmenu JS -->
<script src="<?= PUBLIC_PATH ?>/assets/js/defaultmenu.min.js"></script>

<!-- Node Waves JS-->
<script src="<?= PUBLIC_PATH ?>/assets/libs/node-waves/waves.min.js"></script>

<!-- Sticky JS -->
<script src="<?= PUBLIC_PATH ?>/assets/js/sticky.js"></script>

<!-- Simplebar JS -->
<script src="<?= PUBLIC_PATH ?>/assets/libs/simplebar/simplebar.min.js"></script>
<script src="<?= PUBLIC_PATH ?>/assets/js/simplebar.js"></script>

<!-- Color Picker JS -->
<script src="<?= PUBLIC_PATH ?>/assets/libs/@simonwep/pickr/pickr.es5.min.js"></script>



<!-- JSVector Maps JS -->
<script src="<?= PUBLIC_PATH ?>/assets/libs/jsvectormap/js/jsvectormap.min.js"></script>

<!-- JSVector Maps MapsJS -->
<script src="<?= PUBLIC_PATH ?>/assets/libs/jsvectormap/maps/world-merc.js"></script>

<!-- Apex Charts JS -->
<script src="<?= PUBLIC_PATH ?>/assets/libs/apexcharts/apexcharts.min.js"></script>

<!-- Chartjs Chart JS -->
<script src="<?= PUBLIC_PATH ?>/assets/libs/chart.js/chart.min.js"></script>

<!-- CRM-Dashboard -->
<!-- <script src="<?= PUBLIC_PATH ?>/assets/js/crm-dashboard.js"></script> -->

<!-- Custom JS -->
<script src="<?= PUBLIC_PATH ?>/assets/js/custom.js"></script>


<!-- Custom-Switcher JS -->
<script src="<?= PUBLIC_PATH ?>/assets/js/custom-switcher.min.js"></script>

<!-- Main Theme Js -->
<script src="<?= PUBLIC_PATH ?>/assets/js/main.js"></script>

<script>
  let divReviewModal = document.getElementById("divReviewModal");
  let modalTitle = document.getElementById("modalTitle");
  let modalBody = document.getElementById("modalBody");

  const myModal = new bootstrap.Modal(divReviewModal);

  function openModal(title, htmlBody){
    if(title){
      modalTitle.innerText = title;
    }
    if(htmlBody){
      modalBody.innerHTML = htmlBody;
    }
    myModal.show();
  }

  function closeModal() {
    myModal.hide();
  }
</script>
</body>

</html>