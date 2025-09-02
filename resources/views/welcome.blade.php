@extends('layouts.app')
    
<link href="{{ asset('build/assets/css/style.css') }}" rel="stylesheet">
@section('content')
<section class="hero-section d-flex justify-content-center align-items-center" id="section_1">
    <div class="section-overlay"></div>
    <svg class="mt-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="#ffffff" fill-opacity="1" opacity="80%" d="M0,224L34.3,192C68.6,160,137,96,206,90.7C274.3,85,343,139,411,144C480,149,549,107,617,122.7C685.7,139,754,213,823,240C891.4,267,960,245,1029,224C1097.1,203,1166,181,1234,160C1302.9,139,1371,117,1406,106.7L1440,96L1440,0L1405.7,0C1371.4,0,1303,0,1234,0C1165.7,0,1097,0,1029,0C960,0,891,0,823,0C754.3,0,686,0,617,0C548.6,0,480,0,411,0C342.9,0,274,0,206,0C137.1,0,69,0,34,0L0,0Z"></path></svg>
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-12 mt-3 mb-lg-0 wow fadeInLeft">
                <h2 class="text-white display-6" style="background-color:deepskyblue; text-align:center; border-radius:10px 10px; padding: 4px 0px 7px 0px;font-weight:bold;">Welcome to MMG FEDERATION</h2>
                <h2 class="cd-headline rotate-1 text-white mb-4 pb-2 border-bottom">
                    <span class="shadow display-5">HEALTH is a...</span>
                    <span class="cd-words-wrapper">
                        <b class="is-visible" style="font-size:40px;">Daily commitment.</b>
                        <b style="font-size:40px;">Basic Human Rights.</b>
                        <b style="font-size:40px;">Choice we make every day.</b>
                    </span>
                </h2>
                <h6 class="text-white head-text">The Cooperative Health System believes that there are no such things as Private Health, all Health is Public, like wealth must be in the hand of the people.</h6>
                <br />
                <div class="custom-btn-group">
                    <a href="#history" class="btn custom-btn smoothscroll" style="font-size:20px; padding:10px;  margin-top: -10px;">Our Story</a>
                </div>
            </div>
            <div class="col-lg-6 col-12 mb-5 mb-lg-0  wow fadeInRight">
                <div class="ratio ratio-16x9">
                    <iframe width="560" height="315" src="https://www.youtube.com/embed/rAfgLkgcjP8" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
    <svg  class="mt-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="#ffffff" fill-opacity="1" d="M0,224L34.3,192C68.6,160,137,96,206,90.7C274.3,85,343,139,411,144C480,149,549,107,617,122.7C685.7,139,754,213,823,240C891.4,267,960,245,1029,224C1097.1,203,1166,181,1234,160C1302.9,139,1371,117,1406,106.7L1440,96L1440,320L1405.7,320C1371.4,320,1303,320,1234,320C1165.7,320,1097,320,1029,320C960,320,891,320,823,320C754.3,320,686,320,617,320C548.6,320,480,320,411,320C342.9,320,274,320,206,320C137.1,320,69,320,34,320L0,320Z"></path></svg>
</section>
    <section class="about-section section-padding mt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-12 text-center wow fadeIn">
                    <h2 class="mb-lg-5 mb-4 " style="font-size: 40px; font-family: 'Montserrat'">MMG FEDERATION FOUNDER</h2>
                </div>
                <div class="col-lg-6 col-12 me-auto mb-6 mb-lg-0 scrollable-paragraph wow fadeInUp"
                     id="history"
                     style="padding: 15px;">
                    <h3 class="mb-3" style="text-align: center; font-weight: normal; font-family: 'Montserrat';">Brief History</h3>

                    <p style="text-align:justify;">
                        Early in <strong>1980’s</strong>, the <strong>Medical Mission Group Hospital and Health Services Cooperative Philippines (MMGHHSCP)</strong> was simply a vision.
                        It was a time when Nationalism was THE issue and the young doctors from the state-owned Davao Medical Center (DMC). Mindanao only medical training center,
                        were not exempt from participating in the struggle to help improve the condition in the country, especially pertaining to the less fortunate members of society.
                        Healthcare was one area that needed Healing
                        People came in droves to the DMC to seek medical attention as there was a dire lack of adequate health care (both preventive and curative in their communities) and most of them could not afford the services of a private hospital.
                    </p>
                    <p style="text-align:justify;">
                        <strong>1982</strong>
                        <strong>The first Medical Mission Group hospital </strong> opened in <strong>Davao City</strong>. It was housed in a small rented commercial space along J.P Laurel Avenue,
                        beside hardware stores and in front of the Davao Mental hospital. it was a four bed “hospital” with spartan amenities but with an operating room,
                        an X-ray and a consultation room and was manned by volunteer resident and consultants mostly from DMC’s Department of Surgery.
                    </p>
                    <p style="text-align:justify;">
                        <strong>MMGHHSCP</strong> transferred the hospital to an old house at <strong>Barrio Obrero which the Carriedo family</strong> rented out to us for a song.
                        It was now an accredited, special surgical hospital with 12 beds. Many of our patients were surgical cases.
                        We were joined by specialist from other departments in <strong>Davao Medical Center (DMC)</strong>.
                    </p>
                    <p style="text-align:justify;">
                        The first Medical Mission Group outside Davao City. <strong>
                            The Medical Mission Hospital in
                            Tagum
                        </strong> was a 25 beds secondary hospital to serve the working class in that area.
                        The hospital was also manned by our graduates from Davao Medical Center.
                    </p>
                    <p style="text-align:justify;">
                        The creation of Medical Mission Group Hospital and Health Services Cooperative. In May 1990, the MMG Board of Directors
                        approved a move to cooperative the two hospital. and so was born the of Medical Mission Group Hospital and Health Services
                        Cooperative (MMGHHSC). After a series of consultations, seminars, planning, haggling and lots of prayers, the first of Medical
                        Mission Group Cooperative Hospital, a tertiary care 80 beds hospital was inaugurated on November 16, 1991 in Davao City.
                    </p>
                    <p style="text-align:justify;">
                        The MMGSHHC concept, principles, and practices were featured in the Philippines Daily Inquirer, the country’s most widely circulated Sunday Magazine. As a result, doctors and health workers in the Philippines were inspired to establish their own health cooperative in various parts of the country.
                        The first Medical Mission Group Cooperative General Assembly was held in Davao City on March 23, 1993, with members from all over the country attending,
                        both new and old, New ideas were proposed, new commitments were made, new investment were accepted, and new areas of membership were targeted.
                    </p>
                </div>
                <div class="col-lg-5 col-md-7 col-12 mb-5 mb-lg-0 mb-md-0 wow fadeIn">
                    <div class="member-block">
                        <div class="member-block-image-wrap shadow-lg">
                             <img src="{{ asset('assets/images/photos/docTing.jpg') }}" class="member-block-image img-fluid" alt=""">
                        </div>
                        <div class="text-center">
                            <h4 style="margin-top:10px">Dr. Jose M. Tiongco</h4>
                        </div>
                        <div class="text-center">
                            <p style="margin-top:10px">
                                Former C.E.O and Founder of the MMG FEDERATION <br />
                                The Father of Health Cooperative of the Philippines
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="section-bg-image">
    <svg viewBox="0 0 1265 144" xmlns="http://www.w3.org/2000/svg">
        <path fill="white" d="M 0 40 C 164 40 164 20 328 20 L 328 20 L 328 0 L 0 0 Z"></path>
        <path fill="white" d="M 327 20 C 445.5 20 445.5 89 564 89 L 564 89 L 564 0 L 327 0 Z"></path>
        <path fill="white" d="M 563 89 C 724.5 89 724.5 48 886 48 L 886 48 L 886 0 L 563 0 Z"></path>
        <path fill="white" d="M 885 48 C 1006.5 48 1006.5 67 1128 67 L 1128 67 L 1128 0 L 885 0 Z"></path>
        <path fill="white" d="M 1127 67 C 1196 67 1196 0 1265 0 L 1265 0 L 1265 0 L 1127 0 Z"></path>
    </svg>

    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-12 wow bounceIn">
                <div class="section-bg-image-block">
                    <h2 class="mb-lg-3">Be One with MMG</h2>
                    <p style="color:#; text-align:justify;">
                        The <strong>MEDICAL MISSION GROUP HOSPITALS AND HEALTH SERVICES COOPERATIVE OF THE PHILIPPINES FEDERATION</strong> is a secondary Health Cooperative composed of 24 members.
                        Each of the 24 members of the Federation is a primary Health Service Cooperative that is owned and operated by all the workers in the Hospital and/or Health Facility—from medical doctors, nurses,
                        allied medical workers, administration and maintenance personnel—as common shareholders. Common shareholders are investors in the organization that can vote and be voted upon as members of the Board of Directors, the policy-making body of the organization.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <svg viewBox="0 0 1265 144" xmlns="http://www.w3.org/2000/svg">
        <path fill="white" d="M 0 40 C 164 40 164 20 328 20 L 328 20 L 328 0 L 0 0 Z"></path>
        <path fill="white" d="M 327 20 C 445.5 20 445.5 89 564 89 L 564 89 L 564 0 L 327 0 Z"></path>
        <path fill="white" d="M 563 89 C 724.5 89 724.5 48 886 48 L 886 48 L 886 0 L 563 0 Z"></path>
        <path fill="white" d="M 885 48 C 1006.5 48 1006.5 67 1128 67 L 1128 67 L 1128 0 L 885 0 Z"></path>
        <path fill="white" d="M 1127 67 C 1196 67 1196 0 1265 0 L 1265 0 L 1265 0 L 1127 0 Z"></path>
    </svg>
</section>
<section class="events-section section-bg section-padding">
    <div class="container">
        <div class="row">
            <div class="row custom-block mb-3 justify-content-center">
                <div class="col-lg-4 col-md-8 col-12 order-1 order-lg-0 wow fadeIn">
                    <div class="custom-block-image-wrap">
                        <img src="{{ asset('assets/images/officemmg.jpg') }}" class="custom-block-image img-fluid" alt="">
                    </div>
                </div>
                <div class="col-lg-6 col-12 order-3 order-lg-0 wow fadeInUp">
                    <div class="custom-block-info mt-2 mt-lg-0">
                        <a href="#" class="events-title mb-3"><i class="bi-pin-map" style="margin-right:0.5em;"></i>Where are you located?</a>
                        <p class="mb-0" style="font-size:17px;">
                            The main office of the Federation is located at  Ground Floor Mission Medical Plaza, KM 17 Ortigas Avenue Ext., Rosario, Pasig City.
                        </p>
                        <div class="d-flex flex-wrap border-top mt-2 pt-3 wow fadeInUp">
                            <div class="d-flex align-items-center ms-lg-auto">
                                <a href="#" class="btn custom-btn">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row custom-block custom-block-bg justify-content-center">
                <div class="col-lg-6 col-12 order-3 order-lg-0 wow fadeInUp">
                    <div class="custom-block-info mt-2 mt-lg-0">
                        <a href="#" class="events-title mb-3"><i class="bi-heart-pulse" style="margin-right:0.5em;"></i>What is a Health Cooperative Hospital?</a>
                        <p class="mb-0" style="font-size:17px;">It is owned and operated by all the workers in the Hospital and/or Health Facility, from the medical doctors, nurses, allied medical workers, administration and maintenance personnel as common shareholders.</p>
                        <div class="d-flex flex-wrap border-top mt-2 pt-3">
                            <div class="wow fadeInUp">
                                <a href="#" class="btn custom-btn">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-8 col-12 order-1 order-lg-0 wow fadeIn">
                    <div class="custom-block-image-wrap">
                         <img src="{{ asset('assets/images/fed.png') }}" class="custom-block-image img-fluid" alt="">
                    </div>
                </div>
            </div>
            <div class="row custom-block mb-3 justify-content-center">
                <div class="col-lg-4 col-md-8 col-12 order-1 order-lg-0 wow fadeIn">
                    <div class="custom-block-image-wrap">
                         <img src="{{ asset('assets/images/fedchap.png') }}" class="custom-block-image img-fluid" alt="">
                    </div>
                </div>
                <div class="col-lg-6 col-12 order-3 order-lg-0">
                    <div class="custom-block-info mt-2 mt-lg-0 wow fadeInUp">
                        <a href="#" class="events-title mb-3"><i class="bi-bookmark" style="margin-right:0.5em;"></i>What does the Federation do?</a>
                        <p class="mb-0" style="font-size:17px;">
                            The Federation serves as a support institution to its member Chapters in terms of Financial, Merchandise, Technology and Education.
                        </p>
                        <div class="d-flex flex-wrap border-top mt-2 pt-3">
                            <div class="d-flex align-items-center ms-lg-auto wow fadeInUp">
                                <a href="#" class="btn custom-btn">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
