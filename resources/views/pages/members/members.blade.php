@extends('layouts.app')

@section('content')
<section class="section-bg-image" style="margin-top:100px;">
    <svg viewBox="0 0 1265 144" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><path fill="rgba(255, 255, 255, 1)" d="M 0 40 C 164 40 164 20 328 20 L 328 20 L 328 0 L 0 0 Z" stroke-width="0"></path> <path fill="rgba(255, 255, 255, 1)" d="M 327 20 C 445.5 20 445.5 89 564 89 L 564 89 L 564 0 L 327 0 Z" stroke-width="0"></path> <path fill="rgba(255, 255, 255, 1)" d="M 563 89 C 724.5 89 724.5 48 886 48 L 886 48 L 886 0 L 563 0 Z" stroke-width="0"></path><path fill="rgba(255, 255, 255, 1)" d="M 885 48 C 1006.5 48 1006.5 67 1128 67 L 1128 67 L 1128 0 L 885 0 Z" stroke-width="0"></path><path fill="rgba(255, 255, 255, 1)" d="M 1127 67 C 1196 67 1196 0 1265 0 L 1265 0 L 1265 0 L 1127 0 Z" stroke-width="0"></path></svg>
     <div class="section-overlay"></div>
    <div class="container">
        <div class="row">
            <div class="d-flex justify-content-center">
                <div class="col-lg-12 col-12">
                    <div class="section-bg-image-block about-bg-image-block2 item wow fadeInUp">
                        <h6 style="font-family:'Montserrat';font-size:25px;">FAQ</h6><hr />
                        <p style="text-align:justify; font-family:'Montserrat'; font-size:18px;">
                            <img src="{{ asset('assets/images/mmgfedlogo.png') }}" style="max-width:25px;">
                            <strong>MEDICAL MISSION GROUP HOSPITALS AND HEALTH SERVICES COOPERATIVE OF THE PHILIPPINES FEDERATION </strong><br> - is a secondary Health Cooperative composed of 24 members.
                            Each of the 24 members of the Federation is a primary Health Service Cooperative that is owned and operated by all the workers in the Hospital and/or Health Facility,
                            from the medical doctors, nurses, allied medical workers, administration and maintenance personnel as common shareholders. Common shareholders are investors in the organization
                            that can vote and be voted upon as members of the Board of Directors, the policy making body of the organization.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <svg viewBox="0 0 1265 144" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><path fill="rgba(255, 255, 255, 1)" d="M 0 40 C 164 40 164 20 328 20 L 328 20 L 328 0 L 0 0 Z" stroke-width="0"></path> <path fill="rgba(255, 255, 255, 1)" d="M 327 20 C 445.5 20 445.5 89 564 89 L 564 89 L 564 0 L 327 0 Z" stroke-width="0"></path> <path fill="rgba(255, 255, 255, 1)" d="M 563 89 C 724.5 89 724.5 48 886 48 L 886 48 L 886 0 L 563 0 Z" stroke-width="0"></path><path fill="rgba(255, 255, 255, 1)" d="M 885 48 C 1006.5 48 1006.5 67 1128 67 L 1128 67 L 1128 0 L 885 0 Z" stroke-width="0"></path><path fill="rgba(255, 255, 255, 1)" d="M 1127 67 C 1196 67 1196 0 1265 0 L 1265 0 L 1265 0 L 1127 0 Z" stroke-width="0"></path></svg>
</section>
<div class="col-lg-12 col 12" style="margin-top:-230px;" id="navMembers">
    <section class="section courses" id="courses">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="section-heading wow fadeInUp" ">
                        <h2 class="mb-lg-5 mb-4" style="font-family:'Montserrat'; font-size:40px;">MMG FEDERATION CHAPTERS</h2>
                    </div>
                </div>
            </div>
            <ul class="event_filter wow fadeInUp" " style="font-family: 'Montserrat';">
                <li>
                    <a class="is_active" href="#!" data-filter="*">Show All Chapters</a>
                </li>
                <li>
                    <a href="#!" data-filter=".luzon">Luzon Chapters</a>
                </li>
                <li>
                    <a href="#!" data-filter=".visayas">Visayas Chapters</a>
                </li>
                <li>
                    <a href="#!" data-filter=".mindanao">Mindanao Chapters</a>
                </li>
                <li>
                    <a href="#!" data-filter=".abroad">Abroad Chapters</a>
                </li>
            </ul>
            <div class="row event_box fadeIn">
                <div class="col-lg-3 col-md-6 align-self-center mb-30 event_outer col-md-6 design luzon">
                    <div class="events_item member-block " style="height:400px;">
                        <div class="wow fadeInUp">
                            <div class="thumb member-block-image-wrap">
                                <a href="#"><img src="{{ asset('assets/images/members/buildings/officemmg.jpg') }}" class="member-block-image img-fluid" alt=""></a>
                                <span class="chapter">MMG ECC</span>
                                <span class="chaplogo"><img src="{{ asset('assets/images/members/mmgecc.png') }}"></span>
                            </div>
                            <div class="down-content member-text">
                                <p class="mb-3">
                                    Medical Mission Group Employees Credit Cooperative
                                </p>
                                <div class="d-flex justify-content-center">
                                    <a href="{{ route('member.mmgecc') }}"class="btn learn-more-btn-fixed me-3" target="_blank">Learn More</a>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 align-self-center mb-30 event_outer col-md-6  visayas">
                    <div class="events_item member-block" style="height:400px;">
                        <div class="wow fadeInUp">
                            <div class="thumb member-block-image-wrap">
                                <a href="#"><img src="{{asset('assets/images/members/buildings/bohol.png')}}" class="member-block-image img-fluid" alt=""></a>
                                <span class="chapter">MMG BOHOL</span>
                                <span class="chaplogo"><img src="{{asset('assets/images/members/bohol-mmg.png')}}"></span>
                            </div>
                            <div class="down-content member-text">
                                <p class="mb-2">
                                    Medical Mission Group Hospitals and Health Services Cooperative of Bohol
                                </p>
                                <div class="d-flex justify-content-center">
                                    <a href="{{ route('member.bohol') }}"class="btn learn-more-btn-fixed me-3" target="_blank">Learn More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 align-self-center mb-30 event_outer col-md-6  mindanao">
                    <div class="events_item member-block " style="height:400px;">
                        <div class="wow fadeInUp">
                            <div class="thumb member-block-image-wrap">
                                <a href="#"><img src="{{asset('assets/images/members/buildings/ro-diagan.png')}}" class="member-block-image img-fluid" alt=""></a>
                                <span class="chapter">R.O DIAGAN</span>
                                <span class="chaplogo"><img src="{{asset('assets/images/members/ro-diagan.png')}}"></span>
                            </div>
                            <div class="down-content member-text">
                                <p class="mb-3">
                                    R.O Diagan Multipurpose Cooperative
                                </p>
                                <div class="d-flex justify-content-center">
                                    <a href="{{ route('member.rodiagan') }}"class="btn learn-more-btn-fixed me-3" target="_blank">Learn More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 align-self-center mb-30 event_outer col-md-6 luzon">
                    <div class="events_item member-block " style="height:400px;">
                        <div class="wow fadeInUp">
                            <div class="thumb member-block-image-wrap">
                                <a href="#"><img src="{{asset('assets/images/members/buildings/smmg.png')}}" class="member-block-image img-fluid" alt=""></a>
                                <span class="chapter">MMG SORSOGON</span>
                                <span class="chaplogo"><img src="{{asset('assets/images/members/smmg.png')}}"></span>
                            </div>
                            <div class="down-content member-text">
                                <p class="mb-3">
                                    Medical Mission Group Hospitals and Health Services Cooperative of Sorsogon
                                </p>
                                 <div class="d-flex justify-content-center">
                                    <a href="{{ route('member.smmg') }}"class="btn learn-more-btn-fixed me-3" target="_blank">Learn More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 align-self-center mb-30 event_outer col-md-6 design visayas">
                    <div class="events_item member-block" style="height:400px;">
                        <div class="wow fadeInUp">
                            <div class="thumb member-block-image-wrap">
                                <a href="#"><img src="{{asset('assets/images/members/buildings/aklan.png')}}" class="member-block-image img-fluid" alt=""></a>
                                <span class="chapter">MMG AKLAN COOP</span>
                                <span class="chaplogo"><img src="{{asset('assets/images/members/aklan-coop.png')}}"></span>
                            </div>
                            <div class="down-content member-text">
                                <p class="mb-3">
                                    Aklan Cooperative Mission Hospital
                                </p>
                                  <div class="d-flex justify-content-center">
                                    <a href="{{ route('member.aklan') }}"class="btn learn-more-btn-fixed me-3" target="_blank">Learn More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 align-self-center mb-30 event_outer col-md-6 design mindanao">
                    <div class="events_item member-block" style="height:400px;">
                        <div class="wow fadeInUp">
                            <div class="thumb member-block-image-wrap">
                                <a href="#"><img src="{{asset('assets/images/members/buildings/mcdc.png')}}" class="member-block-image img-fluid" alt=""></a>
                                <span class="chapter">MCDC</span>
                                <span class="chaplogo"><img src="{{asset('assets/images/members/mcdc.png')}}"></span>
                            </div>
                            <div class="down-content member-text">
                                <p class="mb-3">
                                    Medical Center of Digos Cooperative
                                </p>
                                <div class="d-flex justify-content-center">
                                    <a href="{{ route('member.mcdc') }}"class="btn learn-more-btn-fixed me-3" target="_blank">Learn More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 align-self-center mb-30 event_outer col-md-6 design luzon">
                    <div class="events_item member-block" style="height:400px;">
                        <div class="wow fadeInUp">
                            <div class="thumb member-block-image-wrap">
                                <a href="#"><img src="{{asset('assets/images/members/buildings/bulacan.png')}}" class="member-block-image img-fluid" alt=""></a>
                                <span class="chapter">MMG BULACAN</span>
                                <span class="chaplogo"><img src="{{asset('assets/images/members/bulacan-mmg.png')}}"></span>
                            </div>
                            <div class="down-content member-text">
                                <p class="mb-3">
                                    Bulacan Medical Mission Group Health Service Cooperative
                                </p>
                                <div class="d-flex justify-content-center">
                                    <a href="{{ route('member.bmmg') }}"class="btn learn-more-btn-fixed me-3" target="_blank">Learn More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 align-self-center mb-30 event_outer col-md-6 design visayas">
                    <div class="events_item member-block" style="height:400px;">
                        <div class="wow fadeInUp">
                            <div class="thumb member-block-image-wrap">
                                <a href="#"><img src="{{asset('assets/images/members/buildings/specialty.png')}}" class="member-block-image img-fluid" alt=""></a>
                                <span class="chapter">SPECIALTY CLINIC</span>
                                <span class="chaplogo"><img src="{{asset('assets/images/members/specialty.png')}}"></span>
                            </div>
                            <div class="down-content member-text">
                                <p class="mb-3">
                                    MMG Aklan Specialty Clinic
                                </p>
                                <div class="d-flex justify-content-center">
                                    <a href="{{ route('member.specialty') }}"class="btn learn-more-btn-fixed me-3" target="_blank">Learn More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 align-self-center mb-30 event_outer col-md-6 design mindanao">
                    <div class="events_item member-block" style="height:400px;">
                        <div class="wow fadeInUp">
                            <div class="thumb member-block-image-wrap">
                                <a href="#"><img src="{{asset('assets/images/members/buildings/bislig.png')}}" class="member-block-image img-fluid" alt=""></a>
                                <span class="chapter">MMG BISLIG</span>
                                <span class="chaplogo"><img src="{{asset('assets/images/members/bislig-mmg.png')}}"></span>
                            </div>
                            <div class="down-content member-text">
                                <p class="mb-3">
                                    Andres Soriano Memorial Hospital
                                </p>
                                <div class="d-flex justify-content-center">
                                    <a href="{{ route('member.bislig') }}"class="btn learn-more-btn-fixed me-3" target="_blank">Learn More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 align-self-center mb-30 event_outer col-md-6 design luzon">
                    <div class="events_item member-block" style="height:400px;">
                        <div class="wow fadeInUp">
                            <div class="thumb member-block-image-wrap">
                                <a href="#"><img src="{{asset('assets/images/members/buildings/camsur.png')}}" class="member-block-image img-fluid" alt=""></a>
                                <span class="chapter">MMG CAMSUR</span>
                                <span class="chaplogo"><img src="{{asset('assets/images/members/mmgcamsur.png')}}"></span>
                            </div>
                            <div class="down-content member-text">
                                <p class="mb-3">
                                    MMG Hospital and Health Services Cooperative of Camarines Sur
                                </p>
                                 <div class="d-flex justify-content-center">
                                    <a href="{{ route('member.camsur') }}"class="btn learn-more-btn-fixed me-3" target="_blank">Learn More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 align-self-center mb-30 event_outer col-md-6 design luzon">
                    <div class="events_item member-block" style="height:400px;">
                        <div class="wow fadeInUp">
                            <div class="thumb member-block-image-wrap">
                                <a href="#"><img src="{{asset('assets/images/members/buildings/metro-rizal.png')}}" class="member-block-image img-fluid" alt=""></a>
                                <span class="chapter">METRODOCS</span>
                                <span class="chaplogo"><img src="{{asset('assets/images/members/metro-docs.png')}}"></span>
                            </div>
                            <div class="down-content member-text">
                                <p class="mb-3">
                                    Metro Rizal Doctors Hospital
                                </p>
                                <div class="d-flex justify-content-center">
                                    <a href="{{ route('member.metrodocs') }}"class="btn learn-more-btn-fixed me-3" target="_blank">Learn More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 align-self-center mb-30 event_outer col-md-6 design luzon">
                    <div class="events_item member-block" style="height:400px;">
                        <div class="wow fadeInUp">
                            <div class="thumb member-block-image-wrap">
                                <a href="#"><img src="{{asset('assets/images/members/buildings/east.png')}}" class="member-block-image img-fluid" alt=""></a>
                                <span class="chapter">MISSION HOSPITAL</span>
                                <span class="chaplogo"><img src="{{asset('assets/images/members/mission.png')}}"></span>
                            </div>
                            <div class="down-content member-text">
                                <p class="mb-3">
                                    Medical Mission Group Metro Manila East Hospital and Health Services Cooperative
                                </p>
                                <div class="d-flex justify-content-center">
                                    <a href="{{ route('member.mission') }}"class="btn learn-more-btn-fixed me-3" target="_blank">Learn More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 align-self-center mb-30 event_outer col-md-6 design abroad">
                    <div class="events_item member-block" style="height:400px;">
                        <div class="wow fadeInUp">
                            <div class="thumb member-block-image-wrap">
                                <a href="#"><img src="{{asset('assets/images/members/buildings/qatar.png')}}" class="member-block-image img-fluid" alt=""></a>
                                <span class="chapter">MMG QATAR</span>
                                <span class="chaplogo"><img src="{{asset('assets/images/members/qatar-mmg.png')}}"></span>
                            </div>
                            <div class="down-content member-text">
                                <p class="mb-3">
                                    Medical Mission Qatar (MMGQOFEHHSC)
                                </p>
                                 <div class="d-flex justify-content-center">
                                    <a href="{{ route('member.qatar') }}"class="btn learn-more-btn-fixed me-3" target="_blank">Learn More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 align-self-center mb-30 event_outer col-md-6 design luzon">
                    <div class="events_item member-block" style="height:400px;">
                        <div class="wow fadeInUp">
                            <div class="thumb member-block-image-wrap">
                                <a href="#"><img src="{{asset('assets/images/members/buildings/qmmg.png')}}" class="member-block-image img-fluid" alt=""></a>
                                <span class="chapter">QMMG</span>
                                <span class="chaplogo"><img src="{{asset('assets/images/members/qmmg.png')}}"></span>
                            </div>
                            <div class="down-content member-text">
                                <p class="mb-3">
                                    Quezon Medical Mission Group Multi-Purpose Cooperative
                                </p>
                                <div class="d-flex justify-content-center">
                                    <a href="{{ route('member.qmmg') }}"class="btn learn-more-btn-fixed me-3" target="_blank">Learn More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 align-self-center mb-30 event_outer col-md-6 design luzon">
                    <div class="events_item member-block" style="height:400px;">
                        <div class="wow fadeInUp">
                            <div class="thumb member-block-image-wrap">
                                <a href="#"><img src="{{asset('assets/images/members/buildings/palawan.png')}}" class="member-block-image img-fluid" alt=""></a>
                                <span class="chapter">PMMGMPC</span>
                                <span class="chaplogo"><img src="{{asset('assets/images/members/palawan-mmg.png')}}"></span>
                            </div>
                            <div class="down-content member-text">
                                <p class="mb-3">
                                    Palawan Medical Mission Group Multi-Purpose Cooperative
                                </p>
                                 <div class="d-flex justify-content-center">
                                    <a href="{{ route('member.pmmg') }}"class="btn learn-more-btn-fixed me-3" target="_blank">Learn More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 align-self-center mb-30 event_outer col-md-6 design luzon">
                    <div class="events_item member-block" style="height:400px;">
                        <div class="wow fadeInUp">
                            <div class="thumb member-block-image-wrap">
                                <a href="#"><img src="{{asset('assets/images/members/buildings/masbate.png')}}" class="member-block-image img-fluid" alt=""></a>
                                <span class="chapter">MASBATE MMG</span>
                                <span class="chaplogo"><img src="{{asset('assets/images/members/masbate-mmg.png')}}"></span>
                            </div>
                            <div class="down-content member-text">
                                <p class="mb-3">
                                    Masbate Medical Mission Group Hospital Service Cooperative
                                </p>
                                 <div class="d-flex justify-content-center">
                                    <a href="{{ route('member.mmmg') }}"class="btn learn-more-btn-fixed me-3" target="_blank">Learn More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>                   
                <div class="col-lg-3 col-md-6 align-self-center mb-30 event_outer col-md-6 luzon">
                    <div class="events_item member-block" style="height:400px;">
                        <div class="wow fadeInUp">
                            <div class="thumb member-block-image-wrap">
                                <a href="#"><img src="{{asset('assets/images/members/buildings/zmmg.png')}}" class="member-block-image img-fluid" alt=""></a>
                                <span class="chapter">MMG ZAMBALES</span>
                                <span class="chaplogo"><img src="{{asset('assets/images/members/zambales.png')}}"></span>
                            </div>
                            <div class="down-content member-text">
                                <p class="mb-3">
                                    Zambales Medical Mission Group Hospitals and Health Services Cooperative
                                </p>
                                <div class="d-flex justify-content-center">
                                    <a href="{{ route('member.zmmg') }}"class="btn learn-more-btn-fixed me-3" target="_blank">Learn More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 align-self-center mb-30 event_outer col-md-6 luzon">
                    <div class="events_item member-block" style="height:400px;">
                        <div class="wow fadeInUp">
                            <div class="thumb member-block-image-wrap">
                                <a href="#"><img src="{{asset('assets/images/members/buildings/cmmg.png')}}" class="member-block-image img-fluid" alt=""></a>
                                <span class="chapter">MMG CALAPAN</span>
                                <span class="chaplogo"><img src="{{asset('assets/images/members/cmmg.png')}}"></span>
                            </div>
                            <div class="down-content member-text">
                                <p class="mb-3">
                                   Medical Mission Group Hospital & Health Services Cooperative of Oriental Mindoro Calapan
                                </p>
                                <div class="d-flex justify-content-center">
                                    <a href="{{ route('member.cmmg') }}"class="btn learn-more-btn-fixed me-3" target="_blank">Learn More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 align-self-center mb-30 event_outer col-md-6 design mindanao">
                    <div class="events_item member-block" style="height:400px;">
                        <div class="wow fadeInUp">
                            <div class="thumb member-block-image-wrap">
                                <a href="#"><img src="{{asset('assets/images/members/buildings/tagum.png')}}" class="member-block-image img-fluid" alt=""></a>
                                <span class="chapter">MMG TAGUM</span>
                                <span class="chaplogo"><img src="{{asset('assets/images/members/tagum-mmg.png')}}"></span>
                            </div>
                            <div class="down-content member-text">
                                <p class="mb-3">
                                    Medical Mission Group Hospital and Health Services Cooperative of Tagum 
                                </p>
                                <div class="d-flex justify-content-center">
                                    <a href="{{ route('member.tagum') }}"class="btn learn-more-btn-fixed me-3" target="_blank">Learn More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 align-self-center mb-30 event_outer col-md-6 design mindanao">
                    <div class="events_item member-block" style="height:400px;">
                        <div class="wow fadeInUp">
                            <div class="thumb member-block-image-wrap">
                                <a href="#"><img src="{{asset('assets/images/members/buildings/dipolog.png')}}" class="member-block-image img-fluid" alt=""></a>
                                <span class="chapter">MMG ZAMBOANGA</span>
                                <span class="chaplogo"><img src="{{asset('assets/images/members/dipolog.png')}}"></span>
                            </div>
                            <div class="down-content member-text">
                                <p class="mb-3">
                                   Zamboanga Del Norte Service Cooperative Hospital 
                                </p>
                                <div class="d-flex justify-content-center">
                                    <a href="{{ route('member.dipolog') }}"class="btn learn-more-btn-fixed me-3" target="_blank">Learn More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 align-self-center mb-30 event_outer col-md-6 design mindanao">
                    <div class="events_item member-block" style="height:400px;">
                        <div class="wow fadeInUp">
                            <div class="thumb member-block-image-wrap">
                                <a href="#"><img src="{{asset('assets/images/members/buildings/bupharco.png')}}" class="member-block-image img-fluid" alt=""></a>
                                <span class="chapter">BUPHARCO</span>
                                <span class="chaplogo"><img src="{{asset('assets/images/members/bupharco.png')}}"></span>
                            </div>
                            <div class="down-content member-text">
                                <p class="mb-3">
                                   Bupharco - Bukidnon Pharmaceutical Multipurpose Cooperative
                                </p>
                                <div class="d-flex justify-content-center">
                                    <a href="{{ route('member.bupharco') }}"class="btn learn-more-btn-fixed me-3" target="_blank">Learn More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 align-self-center mb-30 event_outer col-md-6 luzon">
                    <div class="events_item member-block" style="height:400px;">
                        <div class="wow fadeInUp">
                            <div class="thumb member-block-image-wrap">
                                <a href="#"><img src="{{asset('assets/images/members/buildings/albay.png')}}" class="member-block-image img-fluid" alt=""></a>
                                <span class="chapter">MMG ALBAY</span>
                                <span class="chaplogo"><img src="{{asset('assets/images/members/albay.png')}}"></span>
                            </div>
                            <div class="down-content member-text">
                                <p class="mb-3">
                                   Medical Mission Group Multipurpose Cooperative - Albay
                                </p>
                                <div class="d-flex justify-content-center">
                                    <a href="{{ route('member.albay') }}"class="btn learn-more-btn-fixed me-3" target="_blank">Learn More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 align-self-center mb-30 event_outer col-md-6 luzon">
                    <div class="events_item member-block" style="height:400px;">
                        <div class="wow fadeInUp">
                            <div class="thumb member-block-image-wrap">
                                <a href="#"><img src="{{asset('assets/images/members/buildings/pangasinan.png')}}" class="member-block-image img-fluid" alt=""></a>
                                <span class="chapter">PANGASINAN</span>
                                <span class="chaplogo"><img src="{{asset('assets/images/members/pangasinan.png')}}"></span>
                            </div>
                            <div class="down-content member-text">
                                <p class="mb-3">
                                   Pangasinan Medical Mission Group
                                </p>
                                <div class="d-flex justify-content-center">
                                    <a href="{{ route('member.pangasinan') }}"class="btn learn-more-btn-fixed me-3" target="_blank">Learn More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Isotope.js for filtering -->
<script src="https://unpkg.com/isotope-layout@3/dist/isotope.pkgd.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var iso = new Isotope('.event_box', {
            itemSelector: '.event_outer',
            layoutMode: 'fitRows'
        });

        document.querySelectorAll('.event_filter a').forEach(el => {
            el.addEventListener('click', function (e) {
                e.preventDefault();
                const filterValue = el.getAttribute('data-filter');
                iso.arrange({ filter: filterValue });

                document.querySelectorAll('.event_filter a').forEach(link => {
                    link.classList.remove('is_active');
                });
                el.classList.add('is_active');
            });
        });
    });
</script>
@endsection
