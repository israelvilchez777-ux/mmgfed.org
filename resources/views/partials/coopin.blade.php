

<div class="offcanvas offcanvas-end" data-bs-scroll="true" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasExampleLabel">Become a Member</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>

    <div class="offcanvas-body d-flex flex-column">
        <form class="custom-form member-login-form"
              action="{{ route('store.coopin') }}"
              method="POST"
              role="form"
              id="registrationForm">
            @csrf
            <div class="member-login-form-body">
                <div class="mb-4">
                    <label class="form-label mb-2">CDA Registered Hospital Name:</label>
                    <input type="text" name="HosName" class="form-control" placeholder="Hospital Cooperative Name" required>
                </div>

                <div class="mb-4">
                    <label class="form-label mb-2">Email Address:</label>
                    <input type="email" name="Email" class="form-control" placeholder="Email" required>
                </div>

                <div class="mb-4">
                    <label class="form-label mb-2">CDA Registration No.:</label>
                    <input type="text" name="RegNo" class="form-control" placeholder="RN:9520..." required>
                </div>

                <div class="mb-4">
                    <label class="form-label mb-2">CDA Registered Address:</label>
                    <input type="text" name="Address" class="form-control" placeholder="Hospital Address" required>
                </div>

                <div class="mb-4">
                    <label class="form-label mb-2">Contact Person:</label>
                    <input type="text" name="ContactP" class="form-control" placeholder="Point person to contact" required>
                </div>

                <div class="mb-4">
                    <label class="form-label mb-2">Contact Number:</label>
                    <input type="text" name="ContactN" class="form-control" placeholder="Contact Number" required>
                </div>

                <div class="col-lg-5 col-md-7 col-8 mx-auto">
                    <button type="submit" class="btn btn-primary">Apply Now</button>
                </div>
            </div>
        </form>
        <br>

        <div class="mt-auto mb-5">
            <p>
                <strong class="text-white me-3">For More Inquiries Call Us</strong>
                <a href="tel:010-020-0340" class="contact-link">010-020-0340</a>
            </p>
        </div>
    </div>

    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
        <path fill="#f2cc8f" fill-opacity="1" d="M0,224L34.3,192C68.6,160,137,96,206,90.7C274.3,85,343,139,411,144C480,149,549,107,617,122.7C685.7,139,754,213,823,240C891.4,267,960,245,1029,224C1097.1,203,1166,181,1234,160C1302.9,139,1371,117,1406,106.7L1440,96L1440,320L1405.7,320C1371.4,320,1303,320,1234,320C1165.7,320,1097,320,1029,320C960,320,891,320,823,320C754.3,320,686,320,617,320C548.6,320,480,320,411,320C342.9,320,274,320,206,320C137.1,320,69,320,34,320L0,320Z"></path>
    </svg>
</div>

@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Example using Bootstrap 5 Toast
        var toastEl = document.getElementById('successToast');
        var toast = new bootstrap.Toast(toastEl);
        toast.show();
    });
</script>
@endif

<!-- Toast HTML -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1055">
    <div id="successToast" class="toast align-items-center text-bg-success border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body">
                {{ session('success') }}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>