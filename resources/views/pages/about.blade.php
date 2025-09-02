@extends('layouts.app')

@section('content')
<section class="home-bg-image" style="margin-top:100px;">
    <svg  viewBox="0 0 1265 144" style="opacity:80%;" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><path fill="rgba(255, 255, 255, 1)" d="M 0 40 C 164 40 164 20 328 20 L 328 20 L 328 0 L 0 0 Z" stroke-width="0"></path> <path fill="rgba(255, 255, 255, 1)" d="M 327 20 C 445.5 20 445.5 89 564 89 L 564 89 L 564 0 L 327 0 Z" stroke-width="0"></path> <path fill="rgba(255, 255, 255, 1)" d="M 563 89 C 724.5 89 724.5 48 886 48 L 886 48 L 886 0 L 563 0 Z" stroke-width="0"></path><path fill="rgba(255, 255, 255, 1)" d="M 885 48 C 1006.5 48 1006.5 67 1128 67 L 1128 67 L 1128 0 L 885 0 Z" stroke-width="0"></path><path fill="rgba(255, 255, 255, 1)" d="M 1127 67 C 1196 67 1196 0 1265 0 L 1265 0 L 1265 0 L 1127 0 Z" stroke-width="0"></path></svg>
     <div class="section-overlay"></div>
    <div class="container">
        <div class="row">
            <div class="d-flex justify-content-center wow bounceIn">
                <div class="col-lg-10 col-12" style="padding-top:2em;">
                    <div class="about-bg-image-block about-bg-image-block2 shadow">
                        <p style="font-family: 'Montserrat'; font-size: 25px; text-align: center;"><strong>“Health is a Basic Human Rights”</strong></p>
                        <p style="font-size:20px; text-align:justify; font-family:'Montserrat'">
                            "Until every pain and affliction,
                            Every cry of anguish and hunger
                            Can seek attention and care
                            Without fear of inaccessibility,
                            Rejection nor discrimination…
                            Until then,"
                        </p>
                        <h5 style="text-align: center; font-weight:normal; font-family:'Montserrat'">
                            Our work is never done!!
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <svg viewBox="0 0 1265 144" margin-top:80px;" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><path fill="rgba(255, 255, 255, 1)" d="M 0 40 C 164 40 164 20 328 20 L 328 20 L 328 0 L 0 0 Z" stroke-width="0"></path> <path fill="rgba(255, 255, 255, 1)" d="M 327 20 C 445.5 20 445.5 89 564 89 L 564 89 L 564 0 L 327 0 Z" stroke-width="0"></path> <path fill="rgba(255, 255, 255, 1)" d="M 563 89 C 724.5 89 724.5 48 886 48 L 886 48 L 886 0 L 563 0 Z" stroke-width="0"></path><path fill="rgba(255, 255, 255, 1)" d="M 885 48 C 1006.5 48 1006.5 67 1128 67 L 1128 67 L 1128 0 L 885 0 Z" stroke-width="0"></path><path fill="rgba(255, 255, 255, 1)" d="M 1127 67 C 1196 67 1196 0 1265 0 L 1265 0 L 1265 0 L 1127 0 Z" stroke-width="0"></path></svg>
</section>
<section>
    <div class="services section" style="margin-top:-100px;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-12 wow fadeInUp text-center">
                    <h2 class="mb-lg-5 mb-4 " style="font-size: 40px; font-family: 'Montserrat'">MMG MISSION, VISION & CORE VALUES</h2>
                </div><br>
                <div class="col-lg-4 col-md-6 mt-5">
                    <div class="service-item ">

                        <div class="main-content group-block wow fadeInUp">
                            <h4 class="border-bottom text-center" style="font-family: 'Montserrat';">Our Mission</h4>
                            <p style="font-family:'Montserrat'; font-size:20px; text-align:center;">
                                Our mission is to provide adequate health care for all Filipinos through preventive,
                                promotive, curative, and rehabilitative services throughout the land.
                            </p>
                            <div class="main-button">
                                <a href="#">Read More</a>
                            </div>
                        </div>
                        <div class="img-icon-mission wow bounceIn">
                            <img src="{{asset('assets/images/gif/mission.gif')}}" alt="online degrees">
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mt-5">
                    <div class="service-item ">
                        <div class="main-content group-block wow fadeInUp"> 
                            <h4 class="border-bottom text-center" style="font-family: 'Montserrat';">Our Vision</h4>
                            <p style="font-family: 'Montserrat'; font-size: 20px; text-align: center;">Sustainable development of marginalized communities to achieve economic freedom through health in 2026.</p>
                            <div class="main-button">
                                <br />
                                <a href="#">Read More</a>
                            </div>
                        </div>
                        <div class="img-icon-vision wow bounceIn">
                            <img src="{{asset('assets/images/gif/vision.gif')}}" alt="short courses">
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mt-5">
                    <div class="service-item ">
                        <div class="main-content group-block wow fadeInUp">
                            <h4 class="border-bottom text-center" style="font-family: 'Montserrat'; ">Core Values</h4>
                            <p style="font-family: 'Montserrat'; font-size: 20px; text-align: center;">
                                Integrity,
                                Honesty,
                                Accountability,
                                Commitment,
                                Teamwork,
                                Bias for action,
                                Excellence,
                                Loyalty,
                                Social Justice,
                                Fairness,
                                Equity
                            </p>
                            <div class="main-button">
                                <a href="#">Read More</a>
                            </div>
                        </div>
                        <div class="img-icon-values wow bounceIn">
                            <img src="{{asset('assets/images/gif/values.gif')}}" alt="web experts">
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 col-md-6 mt-5">
                    <div class="service-item ">
                        <div class="main-content group-block wow fadeInUp">
                            <h4 class="border-bottom text-center" style="font-family: 'Montserrat';">Our Goal</h4>
                            <p style="font-family: 'Montserrat'; font-size: 20px; text-align: center;">
                                Capacity building and enhancement through IT development, continuous education and networking.

                                – Support chapter members in the upgrade of their facilities and establishment of referral centers in their respective areas of operation.
                                – Expansion by building satellites in the community.
                                – Creation of affiliate subsidiaries in the community thru community organization and development.
                                – Creation of sustainable community health programs thru establishment of community based health related industries.
                                – Continuous education of members on MMG culture of sharing, ethics and social responsibility.
                            </p>
                            <div class="main-button">
                                <a href="#">Read More</a>
                            </div>
                        </div>
                        <div class="img-icon-goals wow bounceIn">
                            <img src="{{asset('assets/images/gif/goals.gif')}}" alt="web experts">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
