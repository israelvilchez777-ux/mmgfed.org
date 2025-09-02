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
                    <img class="mb-2" src="{{asset('assets/images/members/palawan-mmg.png')}}" style="width:200px;" />
                </div>
                <h1 class="wow fadeInUp text-capitalize">PALAWAN MEDICAL MISSION GROUP MULTI-PURPOSE COOPERATIVE</h1>
                <span class="wow fadeInUp">Corner Burgos/Mabini Streets, Puerto Princesa, Philippines</span>
                <a href="#work-process" class="btn btn-outline-info wow bounceIn">MORE DETAILS</a>
            </div>
            <div class="carousel-margin cards">
                <div class="carousel-container wow bounceIn">
                    <img class="carousel-image active" src="{{asset('assets/images/members/chapter/pmmg/images/pmmg-7.jpg')}}" alt="Slide 0">
                    <img class="carousel-image" src="{{asset('assets/images/members/chapter/pmmg/images/pmmg-2.jpg')}}" alt="Slide 1">
                    <img class="carousel-image" src="{{asset('assets/images/members/chapter/pmmg/images/pmmg-3.jpg')}}" alt="Slide 2">
                    <img class="carousel-image" src="{{asset('assets/images/members/chapter/pmmg/images/pmmg-4.jpg')}}" alt="Slide 3">
                    <img class="carousel-image" src="{{asset('assets/images/members/chapter/pmmg/images/pmmg-5.jpg')}}" alt="Slide 4">
                    <img class="carousel-image" src="{{asset('assets/images/members/chapter/pmmg/images/pmmg-6.jpg')}}" alt="Slide 5">
                    <img class="carousel-image" src="{{asset('assets/images/members/chapter/pmmg/images/pmmg-1.jpg')}}" alt="Slide 6">
                    <div class="carousel-caption">
                        <span>❤️ 1000</span>
                        <span><strong>PMMGMPC</strong><br><small style="color: orange;">Palawan Medical Mission Group Multi-Purpose Cooperative</small></span>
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
                                <h1 class="display-4 wow fadeInDown text-white" style="font-family:'Montserrat';">Palawan Medical Mission Group Multi-Purpose Cooperative</h1>
                                <p class="lead wow fadeInUp text-white" style="font-size:20px;">"Community-Driven Healthcare for All"</p>
                            </div>
                        </section>
                        <section class="about-section wow fadeInUp">
                            <h1 class="about-title">ABOUT US</h1><br>
                            <h5 class="mb-3" style=" text-align: center; font-family:'Montserrat'">PMMGMPC Brief History</h5>
                            <div class="about-subtext  scrollable-paragraph wow fadeInUp">

                                <p style="text-align:justify;">
                                In <strong>April of 1993, Dr. Jose “Ting” M. Tiongco</strong>, the founder of the first health cooperative in Mindanao, visited Puerto Princesa City where he met Dr. John Mendoza and introduced the idea of a health cooperative.  Dr. Mendoza through the help of some medical professionals in Puerto Princesa gathered and discussed the possibility of a health cooperative in the area.  In October of the same year, Dr. Mendoza together with his wife, Mrs. Zenaida Mendoza, decided to go to Davao City to meet up with Dr. Tiongco.
                                In 1996, a health cooperative was established in Palawan.  An infirmary was created in a rented place at the old seminary building in Puerto Princesa City.  This health cooperative was designed after the existing cooperative in Mindanao wherein it is a business entity owned by the community and established to meet their needs adequately by pooling their resources. The health cooperative is owned jointly by the Health Care Providers (Medical and Auxiliary) all over the Philippines.
                                In 1998, to take advantage of the cooperative principle of Economy of Scale, Medical Mission Group – Puerto Princesa Chapter (MMG-PPC) Cooperative Hospital joined the 23 primary health cooperatives to form a secondary cooperative, a Federation, nationwide. (Tiongco, 2015)
                                In September 21, 1998, MMG-PPC Hospital was officially recognized by the Cooperative Development Authority (CDA) as a Cooperative.
                                </p>

                                <p  style="text-align:justify;">The <strong >PMMGMPC</strong> Hospital is serving to about 10-15% of its total population and that it is serving almost all types of medical problems considering that we have in the hospital the most complete laboratory facility, equipped hospital facility and the medical staff organization having almost all medical, dental as well as physical therapist specialties.
                                In 2001 a 1,300 sq. m piece of land was bought intended for the construction of a one (1) story 25-bed hospital building with offices.  The construction of the old hospital building was finished and inaugurated on July 1, 2001.  In 2010, a 3,600 square meter lot adjacent to the old building was procured.  Then on the third quarter of 2011, another lot, 2,400 sq. m, at the back of the old hospital building was acquired. This lot is now the location of the three Storey hospital building.  The new two-story hospital building was inaugurated April 8, 2013.  With its completion, the hospital now had a total of 80 hospital beds and in Level 1 category as approved by the Department of Health.
                                In 2015, the hospital was able to complete its laboratory service with bacteriology and aphaeresis as its latest possession which has contributed to the modernization of our laboratory, Level 3 Laboratory, to be of better service to our patients as well as the residents of Palawan.
                                In <strong>October 2018</strong>, the CDA approved the changing of tradename from MMG-PPC Cooperative Hospital to Palawan Medical Mission Group Multipurpose Cooperative Hospital.
                                The Board of Directors, the CEO and the management of PMMGMPC Hospital has a big responsibility toward its members to secure its finances.
                                In February 17, 2020, the Department of Health approved the hospital as a Level 2, with 120-bed hospital, a PhilHealth Accredited as Center for Safety.
                                The PMMGMPC Hospital Vision: “A world class health care provider that recognizes health as basic human right”.  Puerto Princesa City and Palawan being a tourist destination in the country caters not only the Palaweňo’s but foreign nationals as well.  The hospital is continuously upgrading its services to be able to offer the best medical services of world class quality.
                                </p>

                                <p><strong>It’s Mission: “Accessible, affordable, quality and sustainable health care delivery system to all”.</strong> PMMGMPC Hospital offers medical services of reasonable value at its best quality.
                                The Cooperative Tagline:<strong> “We care for life”</strong>.  The PMMGMPC Hospital tenders the utmost supervision to the patients who comes to the institution seeking for medical assistance.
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
                                                Accessible, affordable, quality and sustainable health care delivery system to all.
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
                                               A world class health care provider that recognizes health as basic human right.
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
                                            The MMG-PPC Cooperative Hospital now known as Palawan Medical Mission Group Multipurpose Cooperative (PMMGMPC) Hospital is owned and managed by its members 
                                            whose aim is to provide affordable health services to its members and to the community through cooperatively owned hospital, clinics and diagnostic centers.
                                            It is a member of MMG Federation whose mandate is to support and complement the business activities of the chapters through education and advisory work, 
                                            coordination and networking of the activities of its member-cooperatives while taking advantage of the economy scale. (Edwina Tan, November 2015)
                                        </p>
                                        <a href="#about" class="btn btn-primary mt-3">Learn More</a>
                                    </div>
                                    <div class="col-lg-5 mt-5 wow fadeInRight">
                                        <div class="carousels-hos">
                                            <button class="carousels-btn prev">◀</button>
                                            <div class="carousels-track">
                                                <div class="carousels-item active"><img src="{{asset('assets/images/members/chapter/pmmg/images/pmmgb-1.jpg')}}"></div>
                                                <div class="carousels-item active"><img src="{{asset('assets/images/members/chapter/pmmg/images/pmmgb-2.jpg')}}"></div>
                                                <div class="carousels-item active"><img src="{{asset('assets/images/members/chapter/pmmg/images/pmmgb-3.jpg')}}"></div>
                                                <div class="carousels-item active"><img src="{{asset('assets/images/members/chapter/pmmg/images/pmmgb-4.jpg')}}"></div>
                                                <div class="carousels-item active"><img src="{{asset('assets/images/members/chapter/pmmg/images/pmmgb-5.jpg')}}"></div>
                                                <div class="carousels-item active"><img src="{{asset('assets/images/members/chapter/pmmg/images/pmmgb-6.jpg')}}"></div>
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
                                                <div class="carousels-items active"><img src="{{asset('assets/images/members/chapter/pmmg/images/pmmg-8.jpg')}}"></div>
                                                <div class="carousels-items active"><img src="{{asset('assets/images/members/chapter/pmmg/images/pmmg-9.jpg')}}"></div>
                                                <div class="carousels-items active"><img src="{{asset('assets/images/members/chapter/pmmg/images/pmmg-10.jpg')}}"></div>
                                                <div class="carousels-items active"><img src="{{asset('assets/images/members/chapter/pmmg/images/pmmg-11.jpg')}}"></div>
                                                <div class="carousels-items active"><img src="{{asset('assets/images/members/chapter/pmmg/images/pmmg-12.jpg')}}"></div>
                                                 <div class="carousels-items active"><img src="{{asset('assets/images/members/chapter/pmmg/images/pmmg-13.jpg')}}"></div>
                                            </div>
                                            <button class="carousels-btns next">▶</button>
                                        </div>
                                    </div>
                                    <div class="col-lg-5 col-12 text-staff wow fadeInRight">
                                        <h2>Our Team</h2><hr>
                                        <p style="text-align:justify">
                                            At Palawan Medical Mission Group Multi-Purpose Cooperative, our team is made up of dedicated doctors,
                                            compassionate nurses, skilled allied health professionals, and efficient administrative
                                            and support staff. Together, we work with one goal — to provide quality, affordable,
                                            and patient-centered care to the Palawenño community.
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
                                <h1 class="display-4 wow fadeInDown text-white">Palawan Medical Mission Group Multi-Purpose Cooperative<br> BOD and Management</h1>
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
                                            <p class="text-muted">Hospital Director</p>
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
                                <h1 class="display-4 wow fadeInDown text-white">Palawan Medical Mission Group Multi-Purpose Cooperative</h1>
                                <p class="lead wow fadeInUp text-white" style="font-size:20px;">“Caring Together, Building Healthier Communities.”</p>
                            </div>
                        </section>
                        <section class="py-5">
                            <div class="container">
                                <div>
                                    <h2 class="section-title text-center wow fadeInUp">What We Offer</h2>
                                </div><br>
                                <div class="row g-4">
                                    <!-- Service Card 1 -->
                                    <div class="col-lg-4 col-md-6 services-wrapper wow fadeInUp" id="services">
                                        <div class="member-block card service-card p-3">
                                            <img src="{{asset('assets/images/icons/service-1.jpg')}}" class="card-img-top" alt="General Consultation">
                                            <div class="card-body text-center">
                                                <h5 class="card-title">General Consultation</h5>
                                                <p class="card-text">Comprehensive medical consultations with experienced physicians for all ages.</p>
                                                <button class="btn btn-outline-primary learn-more-btn mt-2" data-bs-toggle="modal" data-bs-target="#modalGeneral">
                                                    Learn More
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Service Card 2 -->
                                    <div class="col-lg-4 col-md-6 services-wrapper wow fadeInUp">
                                        <div class="member-block card service-card p-3">
                                            <img src="{{asset('assets/images/icons/service-2.jpg')}}" class="card-img-top rounded" alt="Emergency Services">
                                            <div class="card-body text-center">
                                                <h5 class="card-title">Emergency Services</h5>
                                                <p class="card-text">24/7 emergency care to address urgent medical needs with prompt attention.</p>
                                                <button class="btn btn-outline-primary learn-more-btn mt-2" data-bs-toggle="modal" data-bs-target="#modalEmergency">
                                                    Learn More
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Service Card 3 -->
                                    <div class="col-lg-4 col-md-6 services-wrapper wow fadeInUp">
                                        <div class="member-block card service-card p-3">
                                            <img src="{{asset('assets/images/icons/service-3.jpg')}}" class="card-img-top rounded" alt="Diagnostic Services">
                                            <div class="card-body text-center">
                                                <h5 class="card-title">Diagnostic Services</h5>
                                                <p class="card-text">State-of-the-art laboratory and imaging services for accurate diagnostics.</p>
                                                <button class="btn btn-outline-primary learn-more-btn mt-2" data-bs-toggle="modal" data-bs-target="#modalDiagnostic">
                                                    Learn More
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Service Card 4 -->
                                    <div class="col-lg-4 col-md-6 services-wrapper wow fadeInUp">
                                        <div class="member-block card service-card p-3">
                                            <img src="{{asset('assets/images/icons/service-4.jpg')}}" class="card-img-top rounded" alt="Diagnostic Services">
                                            <div class="card-body text-center">
                                                <h5 class="card-title">Vaccination Programs</h5>
                                                <p class="card-text">State-of-the-art laboratory and imaging services for accurate diagnostics.</p>
                                                <button class="btn btn-outline-primary learn-more-btn mt-2" data-bs-toggle="modal" data-bs-target="#modalVaccine">
                                                    Learn More
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Service Card 5 -->
                                    <div class="col-lg-4 col-md-6 services-wrapper wow fadeInUp">
                                        <div class="member-block card service-card p-3">
                                            <img src="{{asset('assets/images/icons/service-5.jpg')}}" class="card-img-top rounded" alt="Patient Care Services">
                                            <div class="card-body text-center">
                                                <h5 class="card-title">In-Patient Care</h5>
                                                <p class="card-text">State-of-the-art laboratory and imaging services for accurate diagnostics.</p>
                                                <button class="btn btn-outline-primary learn-more-btn mt-2" data-bs-toggle="modal" data-bs-target="#modalPatientCare">
                                                    Learn More
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Service Card 6 -->
                                    <div class="col-lg-4 col-md-6 services-wrapper wow fadeInUp">
                                        <div class="member-block card service-card p-3">
                                            <img src="{{asset('assets/images/icons/service-6.jpg')}}" class="card-img-top rounded" alt="Outreach Services">
                                            <div class="card-body text-center">
                                                <h5 class="card-title">Outreach Programs</h5>
                                                <p class="card-text">State-of-the-art laboratory and imaging services for accurate diagnostics.</p>
                                                <button class="btn btn-outline-primary learn-more-btn mt-2" data-bs-toggle="modal" data-bs-target="#modalOutReach">
                                                    Learn More
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!---MODALS-->
                                    <!-- Modal OUTSIDE the services-wrapper -->
                                    <div class="container">
                                        <div class="modal fade" id="modalGeneral" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">General Consultation</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">...</div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Modal OUTSIDE the services-wrapper -->
                                    <div class="container">
                                        <div class="modal fade" id="modalEmergency" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Emergency Services</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">...</div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Modal OUTSIDE the services-wrapper -->
                                    <div class="container">
                                        <div class="modal fade" id="modalDiagnostic" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Diagnostic Services</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">...</div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Modal OUTSIDE the services-wrapper -->
                                    <div class="container">
                                        <div class="modal fade" id="modalVaccine" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Vaccine Program</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">...</div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Modal OUTSIDE the services-wrapper -->
                                    <div class="container">
                                        <div class="modal fade" id="modalPatientCare" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">In-Patient Care</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">...</div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Modal OUTSIDE the services-wrapper -->
                                    <div class="container">
                                        <div class="modal fade" id="modalOutReach" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Outreach Programs</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">...</div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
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
                                                    <img src="{{asset('assets/images/members/chapter/pmmg/images/pmmgb-2.jpg')}}">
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
                                                                <td>
                                                                   Palawan Medical Mission Group Multipurpose Cooperative , a Level 2 120 Bed capacity Hospital located at Corner Burgos and Mabini Streets, Bgy. Princesa, Puerto Princesa City, Palawan
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="align-top pe-2">
                                                                    <div class="icon-circle  member-block">
                                                                        <i class="bi bi-telephone-forward-fill"></i>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    (048) 434-5580/434-3255,433-3038 Fax: (048) 433-6137
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="align-top pe-2">
                                                                    <div class="icon-circle  member-block">
                                                                        <i class="bi bi-envelope-open-fill"></i>
                                                                    </div>
                                                                </td>
                                                                <td>pmmgmpc1998@yahoo.com</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            <div class="col-lg-6 col-12">
                                                <!-- Map on top -->
                                                <div class="mb-4 wow fadeInDown">
                                                    <div class="ratio ratio-16x9">
                                                        <iframe src="https://maps.google.com/maps?q=9.73562302141764,118.733848617944&z=18&output=embed"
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
                                                        <a href="https://www.facebook.com/Palawanmmg" target="_blank"><i class="bi bi-facebook"></i></a>
                                                        <a href="https://palawancoophospital.com/" target="_blank"><i class="bi bi-globe"></i></a>
                                                        <a href="#"><i class="bi bi-instagram"></i></a>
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
         '{{ asset("assets/images/members/chapter/pmmg/images/pmmg-7.jpg") }}',
         '{{ asset("assets/images/members/chapter/pmmg/images/pmmg-2.jpg") }}',
         '{{ asset("assets/images/members/chapter/pmmg/images/pmmg-3.jpg") }}',
         '{{ asset("assets/images/members/chapter/pmmg/images/pmmg-4.jpg") }}',
         '{{ asset("assets/images/members/chapter/pmmg/images/pmmg-5.jpg") }}',
         '{{ asset("assets/images/members/chapter/pmmg/images/pmmg-6.jpg") }}',
         '{{ asset("assets/images/members/chapter/pmmg/images/pmmg-1.jpg") }}',    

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