<section class="contact-section section-padding jumbotron-footer wow fadeInRight" id="section_5">
    <div class="container">
        <div class="row">

            <div class="col-lg-4 col-12 mx-auto wow fadeIn">
                <form class="bg-white shadow p-5" action="{{ route('feedback.send') }}" method="POST" role="form" style="border-radius:25px;" id="feedbackForm">
                    @csrf

                    <div class="text-center mb-5">
                        <h2 class="mb-1">Send us your Feedback</h2>
                    </div>

                    <div class="card-body">
                        <div class="form-group mb-3 d-flex justify-content-center">
                            <input type="text" name="Name" class="form-control" placeholder="Your Name" required>
                        </div>

                        <div class="form-group mb-3 d-flex justify-content-center">
                            <input type="email" name="Email" class="form-control" placeholder="your@email.com" required>
                        </div>

                        <div class="form-group mb-3 d-flex justify-content-center">
                            <textarea name="Message" class="form-control" placeholder="Your Message" rows="4" required></textarea>
                        </div>

                        <div class="d-flex justify-content-center">
                            <button type="submit" class="btn btn-primary bg-info" style="width:280px;">Submit Feedback</button>
                        </div>
                    </div>
                </form>

                <div class="position-fixed top-0 start-50 translate-middle-x p-3" style="z-index: 1055;">
                    <div id="submitToasts" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
                        <div class="d-flex">
                            <div class="toast-body">
                                ✅ Your feedback has been submitted successfully!
                            </div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                    </div>
                </div>             
            </div>
            <div class="col-lg-6 col-12 wow fadeInDown">
                <h2 class="mt-5 text-white" >Say hi and talk to us</h2>
                <h2 class="mb-4 text-white" >Contact</h2>
                <p class="mb-3"><i class="bi-geo-alt me-2"></i>Ground Floor Mission Medical Plaza km 17 Ortigas Ave. Ext., Rosario, Pasig City, Metro Manila, Philippines</p>
                <p class="mb-2"><a href="tel: 010-020-0340" class="contact-link">010-020-0340</a></p>
                <p><a href="mailto:info@company.com" class="contact-link">info@mmgphil.org</a></p>
                <h6 class="site-footer-title mt-5 mb-3">Social</h6>
                <ul class="social-icon mb-4">
                    <li class="social-icon-item"><a href="#" class="social-icon-link bi-youtube"></a></li>
                    <li class="social-icon-item"><a href="#" class="social-icon-link bi-facebook"></a></li>
                    <li class="social-icon-item"><a href="#" class="social-icon-link bi-messenger"></a></li>
                </ul>
                <p class="copyright-text">Copyright © 2025 MMG FEDERATION<br>
            </div>
        </div>
    </div>
</section>
 <script>
        document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('feedbackForm');

        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const formData = new FormData(form);
            formData.append('_token', '{{ csrf_token() }}');

            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    form.reset();

                    const toastEl = document.getElementById('submitToasts');
                    const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
                    toast.show();
                } else {
                    alert('❌ Failed to send feedback.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('⚠️ An error occurred.');
            });
        });
    });

</script>