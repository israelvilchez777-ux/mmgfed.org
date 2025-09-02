@extends('layouts.app')

@section('content')
<section>
    <div class="hero">
        <div class="blurred-bg" id="blurredBg"></div>
        <div class="svg-top-wave">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                <path fill="#ffffff" fill-opacity="1" d="M0,224L34.3,192C68.6,160,137,96,206,90.7C274.3,85,343,139,411,144C480,149,549,107,617,122.7C685.7,139,754,213,823,240C891.4,267,960,245,1029,224C1097.1,203,1166,181,1234,160C1302.9,139,1371,117,1406,106.7L1440,96L1440,0L1405.7,0C1371.4,0,1303,0,1234,0C1165.7,0,1097,0,1029,0C960,0,891,0,823,0C754.3,0,686,0,617,0C548.6,0,480,0,411,0C342.9,0,274,0,206,0C137.1,0,69,0,34,0L0,0Z" />
            </svg>
        </div>
        <div class="section-overlay"></div>
        <div class="hero-content">
            <div class="text ">
                <div class="wow bounceIn">
                    <img src="{{asset('assets/images/members/bupharco.png')}}" style="max-width:200px;" />
                </div>
                <h1 class="wow fadeInUp">BUKIDNON PHARMACEUTICAL MULTIPURPOSE COOPERATIVE</h1>
                <span class="wow fadeInUp">Bupharco Bldg., Brgy. Poblacion, Valencia, Philippines, 8709</span>
                <a href="#work-process" class="btn btn-outline-info wow bounceIn">MORE DETAILS</a>
            </div>
            <div class="carousel-margin cards">
                <div class="carousel-container wow bounceIn">
                    <img class="carousel-image active" src="{{asset('assets/images/members/chapter/bupharco/images/bupharco-5.jpg')}}" alt="Slide 0">
                    <img class="carousel-image " src="{{asset('assets/images/members/chapter/bupharco/images/bupharco-4.jpg')}}" alt="Slide 1">
                    <img class="carousel-image " src="{{asset('assets/images/members/chapter/bupharco/images/bupharco-3.jpg')}}" alt="Slide 2">
                    <img class="carousel-image " src="{{asset('assets/images/members/chapter/bupharco/images/bupharco-2.jpg')}}" alt="Slide 2">
                    <img class="carousel-image " src="{{asset('assets/images/members/chapter/bupharco/images/bupharco-1.jpg')}}" alt="Slide 2">
                    <img class="carousel-image " src="{{asset('assets/images/members/chapter/bupharco/images/bupharco-6.jpg')}}" alt="Slide 2">
                    <img class="carousel-image " src="{{asset('assets/images/members/chapter/bupharco/images/bupharco-7.jpg')}}" alt="Slide 2">
                    <div class="carousel-caption">
                        <span>❤️ 1000</span>
                        <span><strong>BUPHARCO</strong><br><small style="color: orange;">Bupharco - Bukidnon Pharmaceutical Multipurpose Cooperative </small></span>
                    </div>

                    <div class="carousel-nav left" onclick="prevSlide()">❮</div>
                    <div class="carousel-nav right" onclick="nextSlide()">❯</div>
                </div>

            </div>
        </div>
    </div>
    <div class="grey-divider"></div>
</section>
<section class="mini shadow-sm" id="work-process">
    <div class="mini-content">
        <div class="nav-align-top">
            <div class="row d-flex justify-content-center nav nav-tabs nav-fill" role="tablist">

                <div class="d-flex justify-content-between align-items-center">
                    <a href="@Url.Action("Masbate", "Home")" class="btn prev-links-btn smoothscroll mb-3">◀ Prev </a>
                   @include('partials.membernavbar')
                    <a href="@Url.Action("Employees", "Home")" class="btn next-links-btn smoothscroll mb-3">Next ▶</a>
                </div>

                <div class="tab-content pt-4">
                    <div class="tab-pane fade show active p-3" id="navs-about" role="tabpanel">

                        <section class="jumbotron text-center py-5" style="margin-top:-65px;">
                            <div class="container">
                                <h1 class="display-4 wow fadeInDown text-white" style="font-family:'Montserrat';">Bupharco - Bukidnon Pharmaceutical Multipurpose Cooperative </h1>
                                <p class="lead wow fadeInUp text-white" style="font-size:20px;">"Community-Driven Healthcare for All"</p>
                            </div>
                        </section>
                        <section class="about-section wow fadeInUp">
                            <h1 class="about-title">ABOUT US</h1><br>
                            <h5 class="mb-3" style=" text-align: center; font-family:'Montserrat'">BUPHARCO Brief History</h5>
                            <div class="about-subtext wow fadeInUp">
                                <p style="text-align:justify;">
                                    During the early 1990s, the chain of drugstores, Mercury Drug and Rose Pharmacy, started putting up branches in Bukidnon, 
                                    specifically in the cities of Malaybalay and Valencia. Naturally, the owners of small drugstores not only in the cities mentioned 
                                    but also in the nearby municipalities were quite anxious of the presence of these giant drug companies. 
                                    The notion of forming a cooperative among pharmacists was conceived by<strong> Mr. Cripin P. Doldolea</strong>, a pharmacist and cooperative worker.
                                    He was ably supported by <strong>Mrs. Raymunda C. Villahermosa</strong>, owner of the largest drugstore in Valencia City and by then, 
                                    President of the <strong> Bukidnon Pharmaceutical Association</strong>, <strong>Mrs. Guadalupe C. Tubio</strong>. Thus, the birth of the Bukidnon Pharmaceutical Multipurpose Cooperative (BUPHARCO) 
                                    came about as a project of the <strong>Bukidnon Pharmaceutical Association</strong>. With the organization of BUPHARCO, the pharmacists felt they had a better chance of competing 
                                    with these chain of drugstores. With their funds pooled together, the pharmacist-owners could now purchase directly from the suppliers and also avail of
                                    volume discounts; thus, the lower costs allowed them to lower their selling prices to competitive standards. <strong>BUPHARCO</strong> is the first of its kind in the Philippines.                                    
                                </p>
                                <p style="text-align:justify;">
                                    Despite attendant pains that accompany births, the cooperative was finally organized on September 13, 1994. 
                                    It was first registered with <strong> Cooperative Development Authority (CDA) Region X on October 2, 1995</strong>. There were initially only 15 pharmacists who bonded together
                                    to form <strong> BUPHARCO</strong>. Initial capitalization was only Php 150,000.00. Over the years, the coop’s membership and asset have grown. On November 10, 2004, 
                                    its registration was amended to expand its area of operation and its capitalization. It opened its doors to non-pharmacists accepting them as associate members. 
                                    Initially, the coop was created to serve the interests of the pharmacists but over the years, the essence of cooperativism was inculcated in the minds of the officers, staff,
                                    and members so that now it strives to serve the welfare not just of the shareholders but also the communities it serves.
                                </p>
                            </div>
                            <div class="line"></div>

                            <!-- Tab List -->
                            <div class="tabs wow fadeInUp" role="tablist">
                                <button role="tab" class="tab active" aria-selected="true" data-tab="mission">MISSION</button>
                                <button role="tab" class="tab" aria-selected="false" data-tab="vision">VISION</button>
                                <button role="tab" class="tab" aria-selected="false" data-tab="cooppledge">COOPERATIVE PLEDGE</button>
                                <button role="tab" class="tab" aria-selected="false" data-tab="goals">GOALS</button>
                                <button role="tab" class="tab" aria-selected="false" data-tab="corevalues">CORE VALUES</button>
                            </div>

                            <!-- Tab Panels -->
                            <div class="tab-content active">
                                <div class="tab-panel active" data-tab="mission">
                                    <div class="about-content">
                                        <div class="text-box">
                                            <h2>OUR MISSION</h2>
                                            <p style="text-align:justify">
                                              “We are committed to providing accessible, high-quality healthcare through skilled professionals, advanced medical technology, and compassionate service—ensuring the well-being of every patient we serve.”
                                            </p>
                                        </div>
                                        <div class="image-box cards">
                                            <img src="{{asset('assets/images/gif/mem-mission.gif')}}" alt="Mission" style="border: 2px solid #b6b6fd" />
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-panel" data-tab="vision">
                                    <div class="about-content">
                                        <div class="image-box cards">
                                            <img src="{{asset('assets/images/gif/mem-vision.gif')}}" alt="Vision" style="border: 2px solid #b6b6fd" />
                                        </div>
                                        <div class="text-box">
                                            <h2>OUR VISION</h2>
                                            <p>
                                               “To be the region’s most trusted healthcare institution, delivering compassionate, innovative, and patient-centered care that promotes healing, advances medical excellence, and inspires healthier communities.”
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-panel" data-tab="cooppledge">
                                    <div class="about-content">
                                        <div class="text-box">
                                            <h2>COOPERATIVE PLEDGE</h2>
                                            <p style="margin-top:10px">
                                                As a Filipino
                                                And I believe in the cooperative.
                                            </p>
                                            <p style="margin-top:-15px">
                                                Alone I am weak.
                                                But with others I am strong.
                                            </p>
                                            <p style="margin-top:-15px">
                                                So I commit myself to work, to cooperate.
                                                For all to be prosperous.
                                            </p>
                                            <p style="margin-top:-15px">
                                                Harmony, industry I will value.
                                                Cooperative affairs, I will attend.
                                            </p>
                                            <p style="margin-top:-15px">
                                                Responsibilities I will assume.
                                                The cooperative philosophy I will live.
                                            </p>
                                            <p style="margin-top:-15px">
                                                One vision, one belief, one feeling.
                                                In cooperatavism, my life I pledge.
                                                So help me God.
                                            </p>
                                        </div>
                                        <div class="image-box cards">
                                            <img src="{{asset('assets/images/gif/mem-pledge.gif')}}" alt="Sponsors" style="border: 2px solid #b6b6fd" />
                                        </div>
                                    </div>
                                </div>
                                    <div class="tab-panel" data-tab="goals">
                                        <div class="about-content">
                                            <div class="image-box mt-5">
                                                <img src="{{asset('assets/images/gif/mem-goals.gif')}}" alt="Sponsors" style="border: 2px solid #b6b6fd; box-shadow:rgba(0,0,0,0.5)" />
                                            </div>
                                            <div class="text-box mb-5">
                                                <h2>OUR GOALS</h2>
                                                <p style="text-align:justify;">
                                                    To pool the resources of its members and develop their respective families as investment to the cooperative to provide optimum social and economic benefits of its members.<br>
                                                    To direct the business emphasizing the economy of scale to lower the cost of goods and by bulk buying.<br>
                                                    To provide opportunities to its members and deserving recipients of the community to be a more productive member of the community and increase their ownership of the nation’s wealth.<br>
                                                    To direct its programs to also serve the unprivileged especially the youth directed to create an ideal, harmonious and prosperous community.<br>
                                                    To network in partnership with government agencies and non-government organizations with the same concerns.<br>
                                                    To initiate activities and projects to process and market the products of the cooperative and the community especially the farmers and fisherman.<br>
                                                    To encourage thrift and initiate activities to restore and maintain the environment advocating alternative sources of energy.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-panel" data-tab="corevalues">
                                    <div class="about-content">
                                        <div class="image-box cards mt-5">
                                            <img src="{{asset('assets/images/gif/mem-core.gif')}}" alt="Sponsors" style="border: 2px solid #b6b6fd; box-shadow:rgba(0,0,0,0.5)" />
                                        </div>
                                        <div class="text-box mb-5">
                                        <h2>OUR CORE VALUES</h2>
                                        <div class="row">
                                            <div class="col-md-12 text-box">
                                                <p style="text-align: justify;">
                                                    <strong><i class="bi bi-circle-square"></i> Clients comes first</strong> – Prioritize client needs and satisfaction.<br />
                                                    <strong><i class="bi bi-circle-square"></i> Pursue Excellence</strong> – Strive for the highest quality in all work.<br />
                                                    <strong><i class="bi bi-circle-square"></i> Willing to Change </strong> – Embrace new ideas and adapt quickly.<br />
                                                    <strong><i class="bi bi-circle-square"></i> Upholding Stewardship </strong> – Use resources wisely and responsibly.<br />
                                                    <strong><i class="bi bi-circle-square"></i> Passionate about work </strong> – Work with energy and dedication.<br />
                                                    <strong><i class="bi bi-circle-square"></i> Championing Teamwork</strong> – Collaborate to achieve shared goals.<br />
                                                    <strong><i class="bi bi-circle-square"></i> Advocating Accountability </strong> – Own actions and deliver on promises.<br />                                                  
                                                </p>
                                            </div> 
                                        </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="grey-dividers" style="margin-top:-40px"></div>
                        </section>
                        <section class="hospital-section">
                            <div class="container">
                                <div class="row align-items-center">
                                    <div class="col-lg-6  wow fadeInLeft">
                                        <h2>Our Hospital</h2><hr>
                                        <p style="text-align:justify">
                                            The Bupharco - Bukidnon Pharmaceutical Multipurpose Cooperative is a community-driven pharmacy facility
                                            established to provide affordable and quality medical services for the
                                            people of Mindanao particular in Tagum. Guided by cooperative principles, our hospital is built
                                            on a strong foundation of compassion, service, and shared responsibility.
                                        </p>
                                        <p style="text-align:justify">
                                            We continue to expand our services, upgrade our facilities, and deliver
                                            patient-centered care to ensure the health and well-being of our community.
                                        </p>
                                        <a href="#about" class="btn btn-primary mt-3">Learn More</a>
                                    </div>
                                    <div class="col-lg-5 mt-5 wow fadeInRight">
                                        <div class="carousels-hos">
                                            <button class="carousels-btn prev">◀</button>
                                            <div class="carousels-track">
                                                <div class="carousels-item active"><img src="{{asset('assets/images/members/chapter/bupharco/images/bupharcob-1.jpg')}}"></div>
                                                <div class="carousels-item "><img src="{{asset('assets/images/members/chapter/bupharco/images/bupharcob-2.jpg')}}"></div>
                                                <div class="carousels-item "><img src="{{asset('assets/images/members/chapter/bupharco/images/bupharcob-3.jpg')}}"></div>
                                                <div class="carousels-item "><img src="{{asset('assets/images/members/chapter/bupharco/images/bupharcob-4.jpg')}}"></div>
                                                <div class="carousels-item "><img src="{{asset('assets/images/members/chapter/bupharco/images/bupharcob-5.jpg')}}"></div>
                                                <div class="carousels-item "><img src="{{asset('assets/images/members/chapter/bupharco/images/bupharcob-6.jpg')}}"></div>
                                                <div class="carousels-item "><img src="{{asset('assets/images/members/chapter/bupharco/images/bupharcob-7.jpg')}}"></div>
                                            </div>
                                            <button class="carousels-btn next">▶</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="staff-section">
                            <div class="container">
                                <div class="row align-items-center">
                                    <div class="col-lg-5 col-12 wow fadeInLeft">
                                        <div class="carousels-staff">
                                            <button class="carousels-btns prev">◀</button>
                                            <div class="carousels-tracks">
                                                <div class="carousels-items active"><img src="assets/images/members/chapter/bupharco/images/bupharco-7.jpg"></div>
                                                <div class="carousels-items active"><img src="assets/images/members/chapter/bupharco/images/bupharco-8.jpg"></div>
                                                <div class="carousels-items active"><img src="assets/images/members/chapter/bupharco/images/bupharco-9.jpg"></div>
                                                <div class="carousels-items active"><img src="assets/images/members/chapter/bupharco/images/bupharco-10.jpg"></div>
                                                <div class="carousels-items active"><img src="assets/images/members/chapter/bupharco/images/bupharco-12.jpg"></div>
                                                <div class="carousels-items active"><img src="assets/images/members/chapter/bupharco/images/bupharco-13.jpg"></div>
                                                <div class="carousels-items active"><img src="assets/images/members/chapter/bupharco/images/bupharco-14.jpg"></div>
                                                <div class="carousels-items active"><img src="assets/images/members/chapter/bupharco/images/bupharco-15.jpg"></div>
                                            </div>
                                            <button class="carousels-btns next">▶</button>
                                        </div>
                                    </div>
                                    <div class="col-lg-5 col-12 text-staff wow fadeInRight">
                                        <h2>Our Team</h2><hr>
                                        <p style="text-align:justify">
                                            At Bupharco - Bukidnon Pharmaceutical Multipurpose Cooperative, our team is made up of dedicated 
                                            skilled professionals, and efficient administrative and support staff. Together, we work with one goal — 
                                            to provide quality, affordable, and patient-centered care to the community.
                                        </p>
                                        <p style="text-align:justify">
                                            United by our mission and the cooperative spirit, we serve with excellence,
                                            compassion, and integrity every step of the way.
                                        </p>
                                        <a href="#about" class="btn btn-primary mt-3">Learn More</a>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                    <!--BOD MANAGEMENT-->
                    <div class="tab-pane fade p-3" id="navs-management" role="tabpanel">
                        <section class="jumbotron text-center py-5" style="margin-top:-65px;">
                            <div class="container">
                                <h1 class="display-4 wow fadeInDown text-white">Bupharco - Bukidnon Pharmaceutical Multipurpose Cooperative<br> BOD and Management</h1>
                                <p class="lead wow fadeInUp text-white" style="font-size:20px;">“Guiding Excellence. Empowering Communities.”</p>
                            </div>
                        </section><br>
                        <section class="bg-light ">
                            <div class="container py-5 wow fadeInUp">
                                <h2 class="text-center mb-5">Organizational Chart</h2>

                                <!-- Top Level -->
                                <div class="row justify-content-center">
                                    <div class="col-md-3">
                                        <div class="org-card member-block">
                                            <img src="{{asset('assets/images/icons/user.png')}}" class="member-block-image img-fluid" alt="Director">
                                            <h5>Dr. Juan Dela Cruz</h5>
                                            <p class="text-muted">Pharmaceutical Director</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="org-line"></div>

                                <!-- Second Level -->
                                <div class="row justify-content-center mt-4">
                                    <div class="col-md-3 col-6 mb-3">
                                        <div class="org-card member-block">
                                            <img src="{{asset('assets/images/icons/user.png')}}" class="member-block-image img-fluid" alt="">
                                            <h6>Maria Santos</h6>
                                            <p class="text-muted">Admin Head</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-6 mb-3">
                                        <div class="org-card member-block">
                                            <img src="{{asset('assets/images/icons/user.png')}}" class="member-block-image img-fluid" alt="">
                                            <h6>Jose Ramirez</h6>
                                            <p class="text-muted">Medical Director</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-6 mb-3">
                                        <div class="org-card member-block">
                                            <img src="{{asset('assets/images/icons/user.png')}}" class="member-block-image img-fluid" alt="">
                                            <h6>Ana Cruz</h6>
                                            <p class="text-muted">Finance Head</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="org-line"></div>
                                <!-- Third Level -->
                                <div class="row justify-content-center mt-4">
                                    <div class="col-md-2 col-6 mb-3">
                                        <div class="org-card member-block">
                                            <img src="{{asset('assets/images/icons/user.png')}}" class="member-block-image img-fluid" alt="">
                                            <h6>Pedro Lopez</h6>
                                            <p class="text-muted">HR Officer</p>
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-6 mb-3">
                                        <div class="org-card member-block">
                                            <img src="{{asset('assets/images/icons/user.png')}}" class="member-block-image img-fluid" alt="">
                                            <h6>Maria Reyes</h6>
                                            <p class="text-muted">Chief Nurse</p>
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-6 mb-3">
                                        <div class="org-card member-block">
                                            <img src="{{asset('assets/images/icons/user.png')}}" class="member-block-image img-fluid" alt="">
                                            <h6>Juan Pablo</h6>
                                            <p class="text-muted">Accounting Officer</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                    <!---Services-->
                    <div class="tab-pane fade p-3" id="navs-services" role="tabpanel">
                        <section class="jumbotron text-center py-5" style="margin-top:-65px;">
                            <div class="container">
                                <h1 class="display-4 wow fadeInDown text-white">Bupharco - Bukidnon Pharmaceutical Multipurpose Cooperative</h1>
                                <p class="lead wow fadeInUp text-white" style="font-size:20px;">“Caring Together, Building Healthier Communities.”</p>
                            </div>
                        </section>
                        <section class="py-5">
                            <div class="container">
                                <div>
                                    <h2 class="section-title text-center wow fadeInUp">Our Pharmaceutical Services</h2>
                                </div><br>
                                <div class="row g-4">
                                    <!-- Service Card 1 -->
                                    <div class="col-lg-4 col-md-6 services-wrapper wow fadeInUp" id="services">
                                        <div class="member-block card service-card p-3">
                                            <img src="{{asset('assets/images/icons/pharma-1.jpg')}}" class="card-img-top" alt="Prescription Dispensing">
                                            <div class="card-body text-center">
                                                <h5 class="card-title">Prescription Dispensing</h5>
                                                <p class="card-text">Accurate preparation and dispensing of prescribed medicines by licensed pharmacists.</p>
                                                <button class="btn btn-outline-primary learn-more-btn mt-2" data-bs-toggle="modal" data-bs-target="#modalDispensing">
                                                    Learn More
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Service Card 2 -->
                                    <div class="col-lg-4 col-md-6 services-wrapper wow fadeInUp">
                                        <div class="member-block card service-card p-3">
                                            <img src="{{asset('assets/images/icons/pharma-2.jpg')}}" class="card-img-top rounded" alt="Medication Counseling">
                                            <div class="card-body text-center">
                                                <h5 class="card-title">Medication Counseling</h5>
                                                <p class="card-text">Guidance on proper medication use, side effects, and dosage schedules for safe treatment.</p>
                                                <button class="btn btn-outline-primary learn-more-btn mt-2" data-bs-toggle="modal" data-bs-target="#modalCounseling">
                                                    Learn More
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Service Card 3 -->
                                    <div class="col-lg-4 col-md-6 services-wrapper wow fadeInUp">
                                        <div class="member-block card service-card p-3">
                                            <img src="{{asset('assets/images/icons/pharma-3.jpg')}}" class="card-img-top rounded" alt="Compounding Services">
                                            <div class="card-body text-center">
                                                <h5 class="card-title">Compounding Services</h5>
                                                <p class="card-text">Customized medication preparation for patients with special dosage or ingredient needs.</p>
                                                <button class="btn btn-outline-primary learn-more-btn mt-2" data-bs-toggle="modal" data-bs-target="#modalCompounding">
                                                    Learn More
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Service Card 4 -->
                                    <div class="col-lg-4 col-md-6 services-wrapper wow fadeInUp">
                                        <div class="member-block card service-card p-3">
                                            <img src="{{asset('assets/images/icons/pharma-4.jpg')}}" class="card-img-top rounded" alt="Vaccination Services">
                                            <div class="card-body text-center">
                                                <h5 class="card-title">Vaccination Services</h5>
                                                <p class="card-text">Administration of essential vaccines in a safe and professional environment.</p>
                                                <button class="btn btn-outline-primary learn-more-btn mt-2" data-bs-toggle="modal" data-bs-target="#modalVaccine">
                                                    Learn More
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Service Card 5 -->
                                    <div class="col-lg-4 col-md-6 services-wrapper wow fadeInUp">
                                        <div class="member-block card service-card p-3">
                                            <img src="{{asset('assets/images/icons/pharma-5.jpg')}}" class="card-img-top rounded" alt="Chronic Care Support">
                                            <div class="card-body text-center">
                                                <h5 class="card-title">Chronic Care Support</h5>
                                                <p class="card-text">Ongoing medication management for long-term conditions like diabetes or hypertension.</p>
                                                <button class="btn btn-outline-primary learn-more-btn mt-2" data-bs-toggle="modal" data-bs-target="#modalChronicCare">
                                                    Learn More
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Service Card 6 -->
                                    <div class="col-lg-4 col-md-6 services-wrapper wow fadeInUp">
                                        <div class="member-block card service-card p-3">
                                            <img src="{{asset('assets/images/icons/pharma-6.jpg')}}" class="card-img-top rounded" alt="Health Outreach Programs">
                                            <div class="card-body text-center">
                                                <h5 class="card-title">Health Outreach Programs</h5>
                                                <p class="card-text">Community-based pharmaceutical and health awareness activities.</p>
                                                <button class="btn btn-outline-primary learn-more-btn mt-2" data-bs-toggle="modal" data-bs-target="#modalOutreach">
                                                    Learn More
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <!-- MODALS -->
                        <div class="modal fade" id="modalDispensing" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Prescription Dispensing</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        Our licensed pharmacists ensure prescriptions are dispensed accurately, with proper dosage and patient verification for safety.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="modalCounseling" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Medication Counseling</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        Our pharmacists provide detailed guidance on medicine usage, timing, interactions, and lifestyle tips for better treatment results.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="modalCompounding" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Compounding Services</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        We prepare personalized medications by altering dosage forms, removing allergens, or combining multiple prescriptions.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="modalVaccine" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Vaccination Services</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        Our trained professionals administer vaccines for flu, COVID-19, hepatitis, and other preventable diseases with proper safety protocols.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="modalChronicCare" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Chronic Care Support</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        We help manage long-term conditions with medication plans, reminders, and consultations to ensure adherence and better health outcomes.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="modalOutreach" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Health Outreach Programs</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        We organize community events for free health checks, medicine drives, and awareness campaigns on proper medication use.
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>
                    <div class="tab-pane fade p-3" id="navs-contact" role="tabpanel">
                        <div class="col-lg-12 col-12">
                            <div class="section-heading  " data-wow-duration="1s" data-wow-delay="0.2s">
                                <section class="jumbotron text-center py-5" style="margin-top:-65px;">
                                    <div class="container">
                                        <h1 class="display-4 wow fadeInDown text-white">Contact Us</h1>
                                        <p class="lead wow fadeInUp text-white" style="font-size:20px;">"We’re here to help and answer any question you might have."</p>
                                    </div>
                                </section>
                                <!-- Contact Section -->
                                <section class="py-5">
                                    <div class="container">
                                        <div class="row g-4">
                                            <!-- Contact Info -->
                                            <div class="col-lg-6 col-12 mb-4 wow fadeInDown">
                                                <div class="contact-form p-4 bg-light h-100">
                                                    <img src="{{asset('assets/images/members/chapter/bupharco/images/bupharcob-1.jpg')}}">
                                                    <hr />
                                                    <h2 class="mb-4">Need to get in touch?</h2>
                                                    <p class="mb-4" style="font-family:'Montserrat';">
                                                        Feel free to reach out to us for inquiries, membership details, or assistance with our services.
                                                        Contact our team today to get connected
                                                    </p>
                                                    <table class="table table-borderless contact-info mb-4">
                                                        <tbody>
                                                            <tr>
                                                                <td class="align-top pe-2">
                                                                    <div class="icon-circle member-block">
                                                                        <i class="bi bi-geo-alt-fill"></i>
                                                                    </div>
                                                                </td>
                                                                <td>Bukidnon Pharmaceutical Multipurpose Cooperative, Bupharco Bldg., Brgy. Poblacion, Valencia, Philippines, 8709</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="align-top pe-2">
                                                                    <div class="icon-circle  member-block">
                                                                        <i class="bi bi-telephone-forward-fill"></i>
                                                                    </div>
                                                                </td>
                                                                <td>0919 492 4442</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="align-top pe-2">
                                                                    <div class="icon-circle  member-block">
                                                                        <i class="bi bi-envelope-open-fill"></i>
                                                                    </div>
                                                                </td>
                                                                <td>bupharco5937@gmail.com</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            <div class="col-lg-6 col-12">
                                                <!-- Map on top -->
                                                <div class="mb-4 wow fadeInDown">
                                                    <div class="ratio ratio-16x9">
                                                        <iframe src="https://maps.google.com/maps?q=7.912679740563087, 125.09264041491998&z=18&output=embed"
                                                                style="border: 10px solid #fff; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);"
                                                                allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                                                        </iframe>
                                                    </div>
                                                </div>

                                                <!-- Contact With Us below the map -->
                                                <div class="social-section bg-azure p-4 wow fadeInDown">
                                                    <h3>Connect With Us</h3>
                                                    <p class="text-muted mb-4">Follow us on social media to stay updated with our latest news and events.</p>
                                                    <div class="social-icons">
                                                        <a href="https://www.facebook.com/bupharcompc"><i class="bi bi-facebook"></i></a>
                                                        <a href="https://www.instagram.com/bupharcompc/"><i class="bi bi-instagram"></i></a>
                                                        <a href="#"><i class="bi bi-linkedin"></i></a>
                                                        <a href="#"><i class="bi bi-youtube"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
    const images = [
         '{{ asset("assets/images/members/chapter/bupharco/images/bupharco-5.jpg") }}',
         '{{ asset("assets/images/members/chapter/bupharco/images/bupharco-4.jpg") }}',
         '{{ asset("assets/images/members/chapter/bupharco/images/bupharco-3.jpg") }}',
         '{{ asset("assets/images/members/chapter/bupharco/images/bupharco-2.jpg") }}',
         '{{ asset("assets/images/members/chapter/bupharco/images/bupharco-1.jpg") }}',
         '{{ asset("assets/images/members/chapter/bupharco/images/bupharco-6.jpg") }}',
         '{{ asset("assets/images/members/chapter/bupharco/images/bupharco-7.jpg") }}'
    ];

    let currentIndex = 0;
    const imageEls = document.querySelectorAll(".carousel-image");
    const blurredBg = document.getElementById("blurredBg");

    function updateSlide() {
        imageEls.forEach((img, i) => {
            img.classList.remove("active");
            if (i === currentIndex) img.classList.add("active");
        });

        const bgImage = images[currentIndex];
        console.log("Setting blurred background to:", bgImage);
        blurredBg.style.backgroundImage = `url('${bgImage}')`;
        blurredBg.style.backgroundSize = "cover";              
        blurredBg.style.backgroundPosition = "center";       
        blurredBg.style.backgroundRepeat = "no-repeat";          
    }

    function nextSlide() {
        currentIndex = (currentIndex + 1) % images.length;
        updateSlide();
    }

    function prevSlide() {
        currentIndex = (currentIndex - 1 + images.length) % images.length;
        updateSlide();
    }

    setInterval(nextSlide, 5000);
    updateSlide();
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const buttons = document.querySelectorAll(".learn-more-btn");
        const cards = document.querySelectorAll(".service-card");
        let activeIndex = null;

        // Learn More click
        buttons.forEach((btn, index) => {
            btn.addEventListener("click", function (e) {
                e.preventDefault();
                e.stopPropagation();

                // Toggle
                if (activeIndex === index) {
                    clearBlur();
                } else {
                    activeIndex = index;
                    cards.forEach((card, i) => {
                        if (i !== index) {
                            card.classList.add("blurred");
                        } else {
                            card.classList.remove("blurred");
                        }
                    });
                }
            });
        });

        // Click outside to clear blur (only when modal is NOT open)
        document.addEventListener("click", function (e) {
            const isModalOpen = document.querySelector('.modal.show') !== null;
            if (activeIndex !== null && !isModalOpen) {
                const selectedCard = cards[activeIndex];
                if (!selectedCard.contains(e.target)) {
                    clearBlur();
                }
            }
        });

        // Force clear blur when ANY modal opens (Bootstrap 5)
        const observer = new MutationObserver(() => {
            if (document.querySelector('.modal.show')) {
                clearBlur();
            }
        });

        observer.observe(document.body, { childList: true, subtree: true });

        function clearBlur() {
            cards.forEach(card => card.classList.remove("blurred"));
            activeIndex = null;
        }
    });

</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const cards = document.querySelectorAll(".service-card");

        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('show.bs.modal', function () {
                cards.forEach(card => card.classList.remove("blurred"));
            });
        });
    });
</script>
@endsection
