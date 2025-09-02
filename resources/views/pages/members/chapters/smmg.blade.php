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
                    <img src="{{asset('assets/images/members/smmg.png')}}" style="max-width:200px; margin-bottom:10px;" />
                </div>
                <h1 class="wow fadeInUp text-capitalize">MEDICAL MISSION GROUP HOSPITAL AND HEALTH SERVICES COOPERATIVE OF SORSOGON</h1>
                <span class="wow fadeInUp">Maharlika Highway, Brgy. Tugos, Sorsogon City</span>
                <a href="#work-process" class="btn btn-outline-info wow bounceIn">MORE DETAILS</a>
            </div>
            <div class="carousel-margin cards">
                <div class="carousel-container wow bounceIn">
                    <img class="carousel-image active" src="{{asset('assets/images/members/chapter/smmg/images/smmg-8.jpg')}}" alt="Slide 1">
                    <img class="carousel-image" src="{{asset('assets/images/members/chapter/smmg/images/smmg-1.jpg')}}" alt="Slide 2">
                    <img class="carousel-image" src="{{asset('assets/images/members/chapter/smmg/images/smmg-2.jpg')}}" alt="Slide 3">
                    <img class="carousel-image" src="{{asset('assets/images/members/chapter/smmg/images/smmg-3.jpg')}}" alt="Slide 4">
                    <img class="carousel-image" src="{{asset('assets/images/members/chapter/smmg/images/smmg-4.jpg')}}" alt="Slide 4">

                    <div class="carousel-caption">
                        <span>❤️ 1000</span>
                        <span><strong>SMMG</strong><br><small style="color: orange;">Medical Mission Group Hospitals and Health Services Cooperative of Sorsogon</small></span>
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
                                <h1 class="display-4 wow fadeInDown text-white" style="font-family:'Montserrat';">Medical Mission Group Hospitals and Health Services Cooperative of Sorsogon</h1>
                                <p class="lead wow fadeInUp text-white" style="font-size:20px;">"Community-Driven Healthcare for All"</p>
                            </div>
                        </section>
                        <section class="about-section wow fadeInUp">
                            <h1 class="about-title">ABOUT US</h1><br>
                            <h5 class="mb-3" style=" text-align: center; font-family:'Montserrat'">SMMG Brief History</h5>
                            <div class="about-subtext wow fadeInUp">
                                <p style="text-align:justify;">
                                    The <strong>Medical Mission Group Hospitals and Health Services Cooperative of Sorsogon </strong> was officially registered with the Cooperative Development Authority (CDA)
                                    on December 20, 2020 as a Credit Cooperative. It was formed with the goal of providing a reliable and accessible financial institution
                                    for the employees of the Medical Mission Group. The cooperative was established to encourage savings, promote financial literacy, and
                                    offer affordable credit services to its members.
                                </p>
                                <p style="text-align:justify;">
                                    Since its registration, the cooperative has remained committed to its mission of improving the economic well-being of its members through
                                    responsible financial services and a strong spirit of cooperation. Guided by cooperative principles, it continues to support the personal
                                    and professional growth of its members while contributing to the broader goals of social and economic development.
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
                                            <h4>SMMG</h4>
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
                                            <h4>SHAPING A BETTER FUTURE</h4>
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
                                            <h4>PARTNERS THAT MAKE IT POSSIBLE</h4>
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
                                        <h4>OUR CORE VALUES</h4>
                                        <div class="row">
                                            <div class="col-md-6 text-box">
                                                <p style="text-align:justify;">
                                                    <strong><i class="bi bi-circle-square"></i> PERSEVERANCE/PATIENCE</strong> – never stop looking for solution, never allow failure and discouragement    to defeat the cooperative.<br />
                                                    <strong><i class="bi bi-circle-square"></i> MOTIVATOR/LEADER</strong> – ability to influence his peers to be directed to common goals.<br />
                                                    <strong><i class="bi bi-circle-square"></i> PROACTIVE </strong> – higher order of positive thinking; resulting to action for the common good.<br />
                                                    <strong><i class="bi bi-circle-square"></i> COMMITTED </strong> – responsible and accountable for the member acts; beyond the confine of job description without excuses and brave to accept the consequences.<br />
                                                    <strong><i class="bi bi-circle-square"></i> RISK TAKER </strong> – accepts challenges in opportunities, willingness to learn; courageous to accept failures to rise again.<br />
                                                    <strong><i class="bi bi-circle-square"></i> TEAM PLAYER</strong> – performs considering the role and interest of the team member or relation to the common action to fulfill its goal.<br />
                                                    <strong><i class="bi bi-circle-square"></i> LOYALTY </strong>-safeguard/protect the interests of the institution and fellow employees; especially in time of need and crisis.<br />
                                                    <strong><i class="bi bi-circle-square"></i> CHEERFULNESS</strong> – work with a smile; happy and optimistic predisposition.<br />
                                                    <strong><i class="bi bi-circle-square"></i> INNOVATIVE/FLEXIBILITY</strong> – revise work to reach the same goal by being resourceful & creative leading to acquire the character of Godliness and the fear of not being able.<br />
                                                    <strong><i class="bi bi-circle-square"></i> COMPETENT/ACHIEVER</strong>  – committed to excellence of efficient for the highest work output.<br />
                                                    <strong><i class="bi bi-circle-square"></i> LEADER</strong> – enable others to reach their highest level in their personal and professional development & potential.<br />
                                                    <strong><i class="bi bi-circle-square"></i> INTEGRITY/PRINCIPLED</strong> – character over personal gain, people over things, service above power, principle over convenience.<br />
                                                    <strong><i class="bi bi-circle-square"></i> DISCERNMENT</strong>  – ability to find the purpose and substance of laws and policies.
                                                </p>
                                            </div>
                                            <div class="col-md-6 text-box mb-5">
                                                <p style="text-align:justify;">
                                                    <strong><i class="bi bi-circle-square"></i> SELF-DISCIPLINE</strong> – untiring to perform services promptly without sacrificing others.<br />
                                                    <strong><i class="bi bi-circle-square"></i> VORACIOUS</strong> – exploration for more knowledge, skills, training for professional upliftment/upgrading.<br />
                                                    <strong><i class="bi bi-circle-square"></i> ACCOMPLISHER</strong> – performs work to the finish on time or earlier without counting on legal provisions.<br />
                                                    <strong><i class="bi bi-circle-square"></i> COURAGEOUS</strong> – able to pursue objectively at whatever pressures no excuses having always the end goal in mind.<br />
                                                    <strong><i class="bi bi-circle-square"></i> COMPASSIONATE</strong> – performing work as a venue for the expression of his inner energies for his spiritual fulfillment and self-esteem.<br />
                                                    <strong><i class="bi bi-circle-square"></i> RESPECTFUL</strong> – recognizing the dignity and rights of others and the authority of seniors and institutions as they deserve.<br />
                                                    <strong><i class="bi bi-circle-square"></i> MENTOR</strong> – working with my fellow employees in accomplishing their responsibilities with the same accountability.<br />
                                                    <strong><i class="bi bi-circle-square"></i> HUMILITY</strong> – realizing and accepting our emptiness as a positive attitude in our pursuit of learning;<br />
                                                    <strong><i class="bi bi-circle-square"></i> MODESTY</strong> – live within his means.<br />
                                                    <strong><i class="bi bi-circle-square"></i> TRUSTWORTHY/VERACITY</strong> – enable to tell and live for the truth at all times.<br />
                                                    <strong><i class="bi bi-circle-square"></i> SPIRITUAL MEANING/FAMILY ORIENTED</strong> – happiness and sense of fulfillment of life not sacrificing his relationship with family and friends; meaningful work, able to use God given talent, and have a meaningful work, which are non-material.<br />
                                                    <strong><i class="bi bi-circle-square"></i> LEGACY</strong>– spend time reflecting on the lasting investment to civilization.<br />
                                                    <strong><i class="bi bi-circle-square"></i> COMMUNITY DEVELOPER</strong>  – not limited but actively extends services that empowers the community, country, and the rest of the world, without discrimination to religion, race, sex and economic status, prioritizing the poor and the marginalized sector.
                                                </p>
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
                                            The Medical Mission Group Hospitals and Health Services Cooperative of Sorsogon is a community-driven healthcare facility
                                            established to provide affordable and quality medical services for the
                                            people of Aklan. Guided by cooperative principles, our hospital is built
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
                                                <div class="carousels-item active">
                                                    <img src="{{ asset('assets/images/members/chapter/smmg/images/smmgb-1.jpg') }}" alt="Carousel Image 1">
                                                </div>
                                                <div class="carousels-item">
                                                    <img src="{{ asset('assets/images/members/chapter/smmg/images/smmgb-2.jpg') }}" alt="Carousel Image 2">
                                                </div>
                                                <div class="carousels-item">
                                                    <img src="{{ asset('assets/images/members/chapter/smmg/images/smmgb-3.jpg') }}" alt="Carousel Image 3">
                                                </div> 
                                                <div class="carousels-item">
                                                    <img src="{{ asset('assets/images/members/chapter/smmg/images/smmgb-4.jpg') }}" alt="Carousel Image 3">
                                                </div>   
                                                <div class="carousels-item">
                                                    <img src="{{ asset('assets/images/members/chapter/smmg/images/smmgb-5.jpg') }}" alt="Carousel Image 3">
                                                </div>                    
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
                                                <div class="carousels-items active">
                                                    <img src="{{ asset('assets/images/members/chapter/smmg/images/smmg-5.jpg') }}" alt="Aklan Staff 1">
                                                </div>
                                                <div class="carousels-items">
                                                    <img src="{{ asset('assets/images/members/chapter/smmg/images/smmg-6.jpg') }}" alt="Aklan Staff 2">
                                                </div>
                                                <div class="carousels-items">
                                                    <img src="{{ asset('assets/images/members/chapter/smmg/images/smmg-7.jpg') }}" alt="Aklan Staff 3">
                                                </div>
                                                <div class="carousels-items">
                                                    <img src="{{ asset('assets/images/members/chapter/smmg/images/smmg-8.jpg') }}" alt="Aklan Staff 4">
                                                </div>
                                                <div class="carousels-items">
                                                    <img src="{{ asset('assets/images/members/chapter/smmg/images/smmg-9.jpg') }}" alt="Aklan Staff 5">
                                                </div>
                                                  <div class="carousels-items">
                                                    <img src="{{ asset('assets/images/members/chapter/smmg/images/smmg-10.jpg') }}" alt="Aklan Staff 5">
                                                </div>
                                            </div>
                                            <button class="carousels-btns next">▶</button>
                                        </div>
                                    </div>
                                    <div class="col-lg-5 col-12 text-staff wow fadeInRight">
                                        <h2>Our Team</h2><hr>
                                        <p style="text-align:justify">
                                            At Medical Mission Group Hospitals and Health Services Cooperative of Sorsogon, our team is made up of dedicated doctors,
                                            compassionate nurses, skilled allied health professionals, and efficient administrative
                                            and support staff. Together, we work with one goal — to provide quality, affordable,
                                            and patient-centered care to the Davaoeño community.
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
                                <h1 class="display-4 wow fadeInDown text-white">Medical Mission Group Hospitals and Health Services Cooperative of Sorsogon <br> BOD and Management</h1>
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
                                <h1 class="display-4 wow fadeInDown text-white">Medical Mission Group Hospitals and Health Services Cooperative of Sorsogon</h1>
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
                                                <i class="fas fa-stethoscope fa-3x text-primary mb-3"></i>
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
                                                <i class="fas fa-heartbeat fa-3x text-danger mb-3"></i>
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
                                                <i class="fas fa-x-ray fa-3x text-success mb-3"></i>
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
                                                <i class="fas fa-syringe fa-3x text-warning mb-3"></i>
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
                                                <i class="fas fa-user-nurse fa-3x text-info mb-3"></i>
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
                                                <i class="fas fa-briefcase-medical fa-3x text-secondary mb-3"></i>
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
                                                    <img src="{{asset('assets/images/members/chapter/smmg/images/smmgb-5.jpg')}}">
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
                                                                <td>Medical Mission Group Hospitals and Health Services Cooperative of Sorsogon, XXHP+9Q8, 1, Sorsogon City, Sorsogon</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="align-top pe-2">
                                                                    <div class="icon-circle  member-block">
                                                                        <i class="bi bi-telephone-forward-fill"></i>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    HOTLINE NUMBERS:<br>

                                                                    EMERGENCY ROOM: 0993-051-8226<br>
                                                                    RADIOLOGY: 0993-051-8230<br>
                                                                    HMO: 0993-051-8235<br>
                                                                    INFORMATION: 0993-051-8237<br>
                                                                    LABORATORY: 0993-051-8240
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="align-top pe-2">
                                                                    <div class="icon-circle  member-block">
                                                                        <i class="bi bi-envelope-open-fill"></i>
                                                                    </div>
                                                                </td>
                                                                <td>customer.smmghhsc@gmail.com</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            <div class="col-lg-6 col-12">
                                                <!-- Map on top -->
                                                <div class="mb-4 wow fadeInDown">
                                                    <div class="ratio ratio-16x9">
                                                        <iframe src="https://maps.google.com/maps?q=12.978676011089856,123.98694096660897&z=18&output=embed"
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
                                                        <a href="https://www.facebook.com/smmghospital" target="_blank"><i class="bi bi-facebook"></i></a>
                                                        <a href="#"><i class="bi bi-twitter"></i></a>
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
         '{{ asset("assets/images/members/chapter/smmg/images/smmg-8.jpg") }}',
         '{{ asset("assets/images/members/chapter/smmg/images/smmg-1.jpg") }}',
         '{{ asset("assets/images/members/chapter/smmg/images/smmg-2.jpg") }}',
         '{{ asset("assets/images/members/chapter/smmg/images/smmg-3.jpg") }}',
         '{{ asset("assets/images/members/chapter/smmg/images/smmg-4.jpg") }}'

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
        blurredBg.style.backgroundSize = "cover";               // Ensure it fills
        blurredBg.style.backgroundPosition = "center";           // Center it
        blurredBg.style.backgroundRepeat = "no-repeat";          // No tiling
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