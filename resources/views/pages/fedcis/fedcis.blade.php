@extends('layouts.app')

@section('content')
<section class="home-bg-image" style="margin-top:100px;">
    <svg style="opacity:80%;" viewBox="0 0 1265 144" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><path fill="rgba(255, 255, 255, 1)" d="M 0 40 C 164 40 164 20 328 20 L 328 20 L 328 0 L 0 0 Z" stroke-width="0"></path> <path fill="rgba(255, 255, 255, 1)" d="M 327 20 C 445.5 20 445.5 89 564 89 L 564 89 L 564 0 L 327 0 Z" stroke-width="0"></path> <path fill="rgba(255, 255, 255, 1)" d="M 563 89 C 724.5 89 724.5 48 886 48 L 886 48 L 886 0 L 563 0 Z" stroke-width="0"></path><path fill="rgba(255, 255, 255, 1)" d="M 885 48 C 1006.5 48 1006.5 67 1128 67 L 1128 67 L 1128 0 L 885 0 Z" stroke-width="0"></path><path fill="rgba(255, 255, 255, 1)" d="M 1127 67 C 1196 67 1196 0 1265 0 L 1265 0 L 1265 0 L 1127 0 Z" stroke-width="0"></path></svg>
    <div class="section-overlay"></div>
    <div class="container">
        <div class="row">
            <div class=" d-flex justify-content-center">
                <div class="col-lg-10 col-12">
                    <div class="section-bg-image-block about-bg-image-block2 wow bounceIn">
                        <p style="font-size:18px;text-align: center; color:black;">The Medical Mission Group Hospitals and Health Services Cooperative of the Philippines Federation</p>
                        <h2 style="font-family:'Montserrat';text-align: center">FEDCIS DIVISION</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <svg viewBox="0 0 1265 144" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><path fill="rgba(255, 255, 255, 1)" d="M 0 40 C 164 40 164 20 328 20 L 328 20 L 328 0 L 0 0 Z" stroke-width="0"></path> <path fill="rgba(255, 255, 255, 1)" d="M 327 20 C 445.5 20 445.5 89 564 89 L 564 89 L 564 0 L 327 0 Z" stroke-width="0"></path> <path fill="rgba(255, 255, 255, 1)" d="M 563 89 C 724.5 89 724.5 48 886 48 L 886 48 L 886 0 L 563 0 Z" stroke-width="0"></path><path fill="rgba(255, 255, 255, 1)" d="M 885 48 C 1006.5 48 1006.5 67 1128 67 L 1128 67 L 1128 0 L 885 0 Z" stroke-width="0"></path><path fill="rgba(255, 255, 255, 1)" d="M 1127 67 C 1196 67 1196 0 1265 0 L 1265 0 L 1265 0 L 1127 0 Z" stroke-width="0"></path></svg>
</section>
<section class="about-section" id="section_2">
    <div class="container"  style="margin-top:-100px;">
        <div class="row">
            <div class="col-lg-12 col-12 text-center">
                <h2 class="mb-lg-5 mb-4"></h2>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-4 mb-lg-0 mb-md-0">
                <div class="member-block">
                    <div class="member-block-image-wrap wow fadeInUp">
                        <img src="{{ asset('assets/images/fedcis/cris.jpeg') }}" class="member-block-image img-fluid" alt="">
                        <ul class="social-icon">
                            <li class="social-icon-item">
                                <a href="#" class="social-icon-link bi-twitter"></a>
                            </li>
                            <li class="social-icon-item">
                                <a href="#" class="social-icon-link bi-whatsapp"></a>
                            </li>
                        </ul>
                    </div>
                    <div class="text-center wow fadeInUp">
                        <h4 style="margin-top:10px">Christian M. Ocleana</h4>
                    </div>
                    <div class="text-center wow fadeInUp">
                        <p style="margin-top:10px">Fedcis Division Supervisor<br>Senior Programmer</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-4 mb-lg-0 mb-md-0">
                <div class="member-block">
                    <div class="member-block-image-wrap wow fadeInUp">
                         <img src="{{ asset('assets/images/fedcis/carl1.jpg') }}" class="member-block-image img-fluid" alt="">
                        <ul class="social-icon">
                            <li class="social-icon-item">
                                <a href="#" class="social-icon-link bi-twitter"></a>
                            </li>

                            <li class="social-icon-item">
                                <a href="#" class="social-icon-link bi-whatsapp"></a>
                            </li>
                        </ul>
                    </div>
                    <div class="text-center wow fadeInUp">
                        <h4 style="margin-top:10px">Eddie Carl L. Jestre</h4>
                    </div>
                    <div class="text-center wow fadeInUp">
                        <p style="margin-top:10px">Junior Programmer</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12">
                <div class="member-block">
                    <div class="member-block-image-wrap wow fadeInUp">
                         <img src="{{ asset('assets/images/fedcis/marvs.jpg') }}" class="member-block-image img-fluid" alt="">
                        <ul class="social-icon">
                            <li class="social-icon-item">
                                <a href="#" class="social-icon-link bi-linkedin"></a>
                            </li>
                            <li class="social-icon-item">
                                <a href="#" class="social-icon-link bi-twitter"></a>
                            </li>
                        </ul>
                    </div>
                    <div class="text-center wow fadeInUp">
                        <h4 style="margin-top:10px">Marvin F. Espera</h4>
                    </div>
                    <div class="text-center wow fadeInUp">
                        <p style="margin-top:10px">Junior Programmer</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12">
                <div class="member-block">
                    <div class="member-block-image-wrap wow fadeInUp">
                         <img src="{{ asset('assets/images/fedcis/sarim.jpeg') }}" class="member-block-image img-fluid" alt="">
                        <ul class="social-icon">
                            <li class="social-icon-item">
                                <a href="#" class="social-icon-link bi-linkedin"></a>
                            </li>
                            <li class="social-icon-item">
                                <a href="#" class="social-icon-link bi-twitter"></a>
                            </li>
                        </ul>
                    </div>
                    <div class="text-center wow fadeInUp">
                        <h4 style="margin-top:10px">Sarim Bandoquillo</h4>
                    </div>
                    <div class="text-center wow fadeInUp">
                        <p style="margin-top:10px">Junior Programmer</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12">
                <div class="member-block">
                    <div class="member-block-image-wrap wow fadeInUp">
                        <img src="~/images/founder/successful-asian-lady-boss-red-blazer-holding-clipboard-with-documens-pen-working-looking-happy-white-background.jpg" class="member-block-image img-fluid" alt="">
                        <ul class="social-icon">
                            <li class="social-icon-item">
                                <a href="#" class="social-icon-link bi-linkedin"></a>
                            </li>
                            <li class="social-icon-item">
                                <a href="#" class="social-icon-link bi-twitter"></a>
                            </li>
                        </ul>
                    </div>
                    <div class="text-center wow fadeInUp">
                        <h4 style="margin-top:10px">Jimros L. Geruela</h4>
                    </div>
                    <div class="text-center wow fadeInUp">
                        <p style="margin-top:10px">Junior Programmer</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12">
                <div class="member-block">
                    <div class="member-block-image-wrap wow fadeInUp">
                        <img src="{{ asset('assets/images/fedcis/mark.jpeg') }}" class="member-block-image img-fluid" alt="">
                        <ul class="social-icon">
                            <li class="social-icon-item">
                                <a href="#" class="social-icon-link bi-linkedin"></a>
                            </li>
                            <li class="social-icon-item">
                                <a href="#" class="social-icon-link bi-twitter"></a>
                            </li>
                        </ul>
                    </div>
                    <div class="text-center wow fadeInUp">
                        <h4 style="margin-top:10px">Mark Louie Hagos</h4>
                    </div>
                    <div class="text-center wow fadeInUp">
                        <p style="margin-top:10px">System Analyst</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12">
                <div class="member-block">
                    <div class="member-block-image-wrap wow fadeInUp">
                         <img src="{{ asset('assets/images/fedcis/claro1.jpg') }}" class="member-block-image img-fluid" alt="">
                        <ul class="social-icon">
                            <li class="social-icon-item">
                                <a href="#" class="social-icon-link bi-linkedin"></a>
                            </li>
                            <li class="social-icon-item">
                                <a href="#" class="social-icon-link bi-twitter"></a>
                            </li>
                        </ul>
                    </div>
                    <div class="text-center wow fadeInUp">
                        <h4 style="margin-top:10px">Claro Israel J. Vilchez</h4>
                    </div>
                    <div class="text-center wow fadeInDown">
                        <p style="margin-top:10px">Tehcnical Support</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection