@extends('layouts.app')

@section('content')
<section class="home-bg-image" style="margin-top:100px;">
    <svg style="opacity:80%;" viewBox="0 0 1265 144" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><path fill="rgba(255, 255, 255, 1)" d="M 0 40 C 164 40 164 20 328 20 L 328 20 L 328 0 L 0 0 Z" stroke-width="0"></path> <path fill="rgba(255, 255, 255, 1)" d="M 327 20 C 445.5 20 445.5 89 564 89 L 564 89 L 564 0 L 327 0 Z" stroke-width="0"></path> <path fill="rgba(255, 255, 255, 1)" d="M 563 89 C 724.5 89 724.5 48 886 48 L 886 48 L 886 0 L 563 0 Z" stroke-width="0"></path><path fill="rgba(255, 255, 255, 1)" d="M 885 48 C 1006.5 48 1006.5 67 1128 67 L 1128 67 L 1128 0 L 885 0 Z" stroke-width="0"></path><path fill="rgba(255, 255, 255, 1)" d="M 1127 67 C 1196 67 1196 0 1265 0 L 1265 0 L 1265 0 L 1127 0 Z" stroke-width="0"></path></svg>
    <div class="section-overlay"></div>
    <div class="container">
        <div class="row">
            <div class=" d-flex justify-content-center wow bounceIn">
                <div class="col-lg-10 col-12">
                    <div class="section-bg-image-block about-bg-image-block2">
                        <p style="font-size:18px; text-align: center; color:black;">The Medical Mission Group Hospitals and Health Services Cooperative of the Philippines Federation</p>
                        <h2 style="font-family:'Montserrat';text-align: center">BOARD OF DIRECTORS & MANAGEMENT</h2>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <svg  viewBox="0 0 1265 144" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><path fill="rgba(255, 255, 255, 1)" d="M 0 40 C 164 40 164 20 328 20 L 328 20 L 328 0 L 0 0 Z" stroke-width="0"></path> <path fill="rgba(255, 255, 255, 1)" d="M 327 20 C 445.5 20 445.5 89 564 89 L 564 89 L 564 0 L 327 0 Z" stroke-width="0"></path> <path fill="rgba(255, 255, 255, 1)" d="M 563 89 C 724.5 89 724.5 48 886 48 L 886 48 L 886 0 L 563 0 Z" stroke-width="0"></path><path fill="rgba(255, 255, 255, 1)" d="M 885 48 C 1006.5 48 1006.5 67 1128 67 L 1128 67 L 1128 0 L 885 0 Z" stroke-width="0"></path><path fill="rgba(255, 255, 255, 1)" d="M 1127 67 C 1196 67 1196 0 1265 0 L 1265 0 L 1265 0 L 1127 0 Z" stroke-width="0"></path></svg>
</section>
<section class="about-section">
    <div class="container"  style="margin-top:-100px;">
        <div class="row">
            <div class="col-lg-12 col-12 text-center wow fadeInUp">
                <h2 class="mb-lg-5 mb-4" style="font-family:'Montserrat'">THE MMG FEDERATION BOARD OF DIRECTORS</h2>
            </div>
            <div class="d-flex justify-content-center" style="margin-bottom:50px;">
                <div class="col-lg-3 col-md-6 col-12">
                    <div class="member-block  wow fadeInUp">
                        <div class="member-block-image-wrap">
                            <img src="{{ asset('assets/images/board/dr-tito.jpg') }}" class="member-block-image img-fluid" alt="">                          
                        </div>
                        <div class="bg-info bg-opacity-10 shadow-sm">
                            <div class="text-center">
                                <h4 class="text-decoration-underline" style="margin-top:10px; font-family:'Montserrat'; font-size:20px;">ROEL TITO A. MARSHAL, M.D.</h4>
                            </div>
                            <div class="text-center">
                                <p style="margin-top:5px">CHAIRMAN <br> MMGHHSCP Federation Board of Directors</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-4 mb-lg-0 mb-md-0 wow fadeInUp" style="margin-bottom:20px;">
                <div class="member-block">
                    <div class="member-block-image-wrap">
                        <img src="{{ asset('assets/images/board/dr-roland.jpg') }}" class="member-block-image img-fluid" alt=""> 
                    </div>
                    <div class="bg-info bg-opacity-10 shadow-sm">
                        <div class="text-center">
                            <h4 class="text-decoration-underline" style="margin-top:10px; font-family:'Montserrat'; font-size:20px;">ROLAND B. HERMO, M.D.</h4>
                        </div>
                        <div class="text-center">
                            <p style="margin-top:5px">VICE-CHAIRMAN <br> MMGHHSCP Federation Board of Directors</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-4 mb-lg-0 mb-md-0 wow fadeInUp">
                <div class="member-block">
                    <div class="member-block-image-wrap">
                        <img src="{{ asset('assets/images/board/dr-geofry.jpg') }}" class="member-block-image img-fluid" alt=""> 
                    </div>
                    <div class="bg-info bg-opacity-10 shadow-sm">
                        <div class="text-center">
                            <h4 class="text-decoration-underline" style="margin-top:10px; font-family:'Montserrat'; font-size:20px;">GEOFFREY M. LOPECILLO, M.D.</h4>
                        </div>
                        <div class="text-center">
                            <p style="margin-top:5px">BOARD MEMBER<br> MMGHHSCP Federation Board of Directors</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12 wow fadeInUp">
                <div class="member-block">
                    <div class="member-block-image-wrap">
                         <img src="{{ asset('assets/images/board/dr-alvin.jpg') }}" class="member-block-image img-fluid" alt=""> 
                    </div>
                    <div class="bg-info bg-opacity-10 shadow-sm">
                        <div class="text-center">
                            <h4 class="text-decoration-underline" style="margin-top:10px; font-family:'Montserrat'; font-size:20px;">ALVIN P. TIMBANCAYA, M.D.</h4>
                        </div>
                        <div class="text-center">
                            <p style="margin-top:5px">BOARD MEMBER<br> MMGHHSCP Federation Board of Directors</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12 wow fadeInUp">
                <div class="member-block">
                    <div class="member-block-image-wrap">
                        <img src="{{ asset('assets/images/board/dr-acedillo.png') }}" class="member-block-image img-fluid" alt=""> 
                    </div>
                    <div class="bg-info bg-opacity-10 shadow-sm">
                        <div class="text-center">
                            <h4 class="text-decoration-underline" style="margin-top:10px; font-family:'Montserrat'; font-size:20px;">ANTHONY ACEDILLO, M.D.</h4>
                        </div>
                        <div class="text-center">
                            <p style="margin-top:5px">BOARD MEMBER<br> MMGHHSCP Federation Board of Directors</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 col-12 text-center" style="margin-top:50px;">
                <br><h2 class="mb-lg-5 mb-4  wow fadeInUp" style="font-family:'Montserrat'">THE MMG FEDERATION MANAGEMENT</h2>
            </div>
            <div class="d-flex justify-content-center " style="margin-bottom:50px;">
                <div class="col-lg-3 col-md-6 col-12">
                    <div class="member-block wow fadeInUp">
                        <div class="member-block-image-wrap">
                             <img src="{{ asset('assets/images/board/dra.jpg') }}" class="member-block-image img-fluid" alt="">                            
                        </div>
                        <div class="bg-info bg-opacity-10 shadow-sm">
                            <div class="text-center">
                                <h4 class="text-decoration-underline" style="margin-top:10px; font-family:'Montserrat'; font-size:20px;">EDWINA G. TAN, M.D.</h4>
                            </div>
                            <div class="text-center">
                                <p style="margin-top:5px">CHIEF EXECUTIVE OFFICER <br> MMGHHSCP Federation</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-center " style="margin-bottom:50px;">
                <div class="col-lg-3 col-md-6 col-12">
                    <div class="member-block wow fadeInUp">
                        <div class="member-block-image-wrap">
                             <img src="{{ asset('assets/images/board/cha.jpg') }}" class="member-block-image img-fluid" alt="">                            
                        </div>
                        <div class="bg-info bg-opacity-10 shadow-sm">
                            <div class="text-center">
                                <h4 class="text-decoration-underline" style="margin-top:10px; font-family:'Montserrat'; font-size:20px;">KRISTHIA MAE P. MACALALAD, C.P.A</h4>
                            </div>
                            <div class="text-center">
                                <p style="margin-top:5px">CHIEF FINANCE OFFICER <br> MMGHHSCP Federation</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-4 mb-lg-0 mb-md-0 wow fadeInUp" style="margin-bottom:20px;">
                <div class="member-block">
                    <div class="bg-info bg-opacity-10 shadow-sm">
                        <div class="text-center">
                            <h4 style="margin-top:10px; font-family:'Montserrat'; font-size:20px;">ADMIN AND CREDIT DIVISION</h4>
                        </div> 
                    </div>
                </div><br>

                <div class="d-flex justify-content-center">
                    <div class="col-md-9 wow fadeInUp" style="margin-bottom:20px;">
                        <div class="member-block">
                            <div class="member-block-image-wrap">
                                <img src="{{ asset('assets/images/board/cha.jpg') }}" class="member-block-image img-fluid" alt="">                            
                            </div>
                            <div class="bg-info bg-opacity-10 shadow-sm">
                                <div class="text-center">
                                    <h4 class="text-decoration-underline" style="margin-top:10px; font-family:'Montserrat'; font-size:13px;">KRISTHIA MAE P. MACALALAD, C.P.A</h4>
                                </div>
                                <div class="text-center">
                                    <p style="margin-top:5px">CHIEF FINANCE OFFICER <br> MMGHHSCP Federation</p>
                                </div> 
                            </div>
                        </div>
                    </div>
                </div><br>

                <div class="d-flex justify-content-center">
                    <div class="col-md-9 wow fadeInUp" style="margin-bottom:20px;">
                        <div class="member-block">
                            <div class="member-block-image-wrap">
                                <img src="{{ asset('assets/images/board/lea.jpg') }}" class="member-block-image img-fluid" alt="">                            
                            </div>
                            <div class="bg-info bg-opacity-10 shadow-sm">
                                <div class="text-center">
                                    <h4 class="text-decoration-underline" style="margin-top:10px; font-family:'Montserrat'; font-size:13px;">LEA B. JACOB</h4>
                                </div>
                                <div class="text-center">
                                    <p style="margin-top:5px">HR OFFICER <br> MMGHHSCP Federation</p>
                                </div> 
                            </div>
                        </div>
                    </div>            
                </div><br> 
                

                 <div class="d-flex justify-content-center">
                    <div class="col-md-9 wow fadeInUp" style="margin-bottom:20px;">
                        <div class="member-block">
                            <div class="member-block-image-wrap">
                                <img src="{{ asset('assets/images/board/glad.jpg') }}" class="member-block-image img-fluid" alt="">                            
                            </div>
                            <div class="bg-info bg-opacity-10 shadow-sm">
                                <div class="text-center">
                                    <h4 class="text-decoration-underline" style="margin-top:10px; font-family:'Montserrat'; font-size:13px;">GLADILYN M. VALLEJO</h4>
                                </div>
                                <div class="text-center">
                                    <p style="margin-top:5px">OFFICE CLERK <br> MMGHHSCP Federation</p>
                                </div>  
                            </div>
                        </div>
                    </div>
                 </div>                
            </div>
            <div class="col-lg-3 col-md-6 col-12 mb-4 mb-lg-0 mb-md-0 wow fadeInUp">
                <div class="member-block">
                    <div class="bg-info bg-opacity-10 shadow-sm">
                        <div class="text-center">
                            <h4 style="margin-top:10px; font-family:'Montserrat'; font-size:20px;">SUPPLY CHAIN DIVISION</h4>
                        </div>
                    </div>
                </div><br>

                <div class="d-flex justify-content-center">
                    <div class="col-md-9 wow fadeInUp" style="margin-bottom:20px;">
                        <div class="member-block">
                            <div class="member-block-image-wrap">
                                <img src="{{ asset('assets/images/board/erns.jpg') }}" class="member-block-image img-fluid" alt="">                            
                            </div>
                            <div class="bg-info bg-opacity-10 shadow-sm">
                                <div class="text-center">
                                    <h4 class="text-decoration-underline" style="margin-top:10px; font-family:'Montserrat'; font-size:13px;">ERNA E. MONTERO</h4>
                                </div>
                                <div class="text-center">
                                    <p style="margin-top:5px">EXECUTIVE ASSITANT<br> MMGHHSCP Federation</p>
                                </div> 
                            </div>
                        </div>
                    </div>
                </div><br>

                 <div class="d-flex justify-content-center">
                    <div class="col-md-9 wow fadeInUp" style="margin-bottom:20px;">
                        <div class="member-block">
                            <div class="member-block-image-wrap">
                                <img src="{{ asset('assets/images/board/ssv.jpg') }}" class="member-block-image img-fluid" alt="">                            
                            </div>
                            <div class="bg-info bg-opacity-10 shadow-sm">
                                <div class="text-center">
                                    <h4 class="text-decoration-underline" style="margin-top:10px; font-family:'Montserrat'; font-size:13px;">SWEENIE SHYEANN T. VALDEZ, RPh</h4>
                                </div>
                                <div class="text-center">
                                    <p style="margin-top:5px">PROCUREMENT & REGULATORY PHARMACIST <br> MMGHHSCP Federation</p>
                                </div> 
                            </div>
                        </div>
                    </div>
                 </div><br>

                 <div class="d-flex justify-content-center">
                        <div class="col-md-9 wow fadeInUp" style="margin-bottom:20px;">
                        <div class="member-block">
                            <div class="member-block-image-wrap">
                                <img src="{{ asset('assets/images/board/jhun.jpg') }}" class="member-block-image img-fluid" alt="">                            
                            </div>
                            <div class="bg-info bg-opacity-10 shadow-sm">
                                <div class="text-center">
                                    <h4 class="text-decoration-underline" style="margin-top:10px; font-family:'Montserrat'; font-size:13px;">JHUNWIL E. PADILLA</h4>
                                </div>
                                <div class="text-center">
                                    <p style="margin-top:5px">INVENTORY CLERK / LOGISTIC <br> MMGHHSCP Federation</p>
                                </div>  
                            </div>
                        </div>
                    </div>
                 </div><br>

                 <div class="d-flex justify-content-center">
                        <div class="col-md-9 wow fadeInUp" style="margin-bottom:20px;">
                        <div class="member-block">
                            <div class="member-block-image-wrap">
                                <img src="{{ asset('assets/images/board/nath.jpg') }}" class="member-block-image img-fluid" alt="">                            
                            </div>
                            <div class="bg-info bg-opacity-10 shadow-sm">
                                <div class="text-center">
                                    <h4 class="text-decoration-underline" style="margin-top:10px; font-family:'Montserrat'; font-size:13px;">NATHALIE A. ANIBAN</h4>
                                </div>
                                <div class="text-center">
                                    <p style="margin-top:5px">BOOKKEEPER, A.R TRADE <br> MMGHHSCP Federation</p>
                                </div>  
                            </div>
                        </div>
                    </div>
                 </div><br>
               
            </div>
            <div class="col-lg-3 col-md-6 col-12 wow fadeInUp">
                <div class="member-block">
                    <div class="bg-info bg-opacity-10 shadow-sm">
                        <div class="text-center">
                            <h4 style="margin-top:10px; font-family:'Montserrat'; font-size:20px;">FEDCIS DIVISION</h4>
                        </div>
                    </div>
                </div><br>

                <div class="d-flex justify-content-center">
                    <div class="col-md-9 wow fadeInUp" style="margin-bottom:20px;">
                        <div class="member-block">
                            <div class="member-block-image-wrap">
                                <img src="~/images/board/dr-roland.jpg" class="member-block-image img-fluid" alt="">                            
                            </div>
                            <div class="bg-info bg-opacity-10 shadow-sm">
                                <div class="text-center">
                                    <h4 class="text-decoration-underline" style="margin-top:10px; font-family:'Montserrat'; font-size:13px;">CHRISTIAN M. OCLEANA</h4>
                                </div>
                                <div class="text-center">
                                    <p style="margin-top:5px">FEDCIS HEAD<br> MMGHHSCP Federation</p>
                                </div> 
                            </div>
                        </div>
                    </div>
                </div><br>

                 <div class="d-flex justify-content-center">
                    <div class="col-md-9 wow fadeInUp" style="margin-bottom:20px;">
                        <div class="member-block">
                            <div class="member-block-image-wrap">
                                <img src="{{ asset('assets/images/board/carl.jpg') }}" class="member-block-image img-fluid" alt="">                            
                            </div>
                            <div class="bg-info bg-opacity-10 shadow-sm">
                                <div class="text-center">
                                    <h4 class="text-decoration-underline" style="margin-top:10px; font-family:'Montserrat'; font-size:13px;">EDDIE CARL L. JESTRE</h4>
                                </div>
                                <div class="text-center">
                                    <p style="margin-top:5px">JUNIOR PROGRAMMER <br> MMGHHSCP Federation</p>
                                </div> 
                            </div>
                        </div>
                    </div>
                 </div><br>

                 <div class="d-flex justify-content-center">
                        <div class="col-md-9 wow fadeInUp" style="margin-bottom:20px;">
                        <div class="member-block">
                            <div class="member-block-image-wrap">
                                <img src="{{ asset('assets/images/board/marvss.jpg') }}" class="member-block-image img-fluid" alt="">                            
                            </div>
                            <div class="bg-info bg-opacity-10 shadow-sm">
                                <div class="text-center">
                                    <h4 class="text-decoration-underline" style="margin-top:10px; font-family:'Montserrat'; font-size:13px;">MARVIN F. ESPERA</h4>
                                </div>
                                <div class="text-center">
                                    <p style="margin-top:5px">JUNIOR PROGRAMMER  <br> MMGHHSCP Federation</p>
                                </div>  
                            </div>
                        </div>
                    </div>
                 </div><br>

                 <div class="d-flex justify-content-center">
                        <div class="col-md-9 wow fadeInUp" style="margin-bottom:20px;">
                        <div class="member-block">
                            <div class="member-block-image-wrap">
                                <img src="{{ asset('assets/images/board/sarim.jpg') }}" class="member-block-image img-fluid" alt="">                            
                            </div>
                            <div class="bg-info bg-opacity-10 shadow-sm">
                                <div class="text-center">
                                    <h4 class="text-decoration-underline" style="margin-top:10px; font-family:'Montserrat'; font-size:13px;">SARIM BANDOQUILLO</h4>
                                </div>
                                <div class="text-center">
                                    <p style="margin-top:5px">JUNIOR PROGRAMMER <br> MMGHHSCP Federation</p>
                                </div>  
                            </div>
                        </div>
                    </div>
                 </div><br>

                 <div class="d-flex justify-content-center">
                    <div class="col-md-9 wow fadeInUp" style="margin-bottom:20px;">
                        <div class="member-block">
                            <div class="member-block-image-wrap">
                                <img src="{{ asset('assets/images/board/jim.jpg') }}" class="member-block-image img-fluid" alt="">                            
                            </div>
                            <div class="bg-info bg-opacity-10 shadow-sm">
                                <div class="text-center">
                                    <h4 class="text-decoration-underline" style="margin-top:10px; font-family:'Montserrat'; font-size:13px;">JIMROS L. GERUELA</h4>
                                </div>
                                <div class="text-center">
                                    <p style="margin-top:5px">JUNIOR PROGRAMMER <br> MMGHHSCP Federation</p>
                                </div>  
                            </div>
                        </div>
                    </div>
                 </div><br>

                  <div class="d-flex justify-content-center">
                    <div class="col-md-9 wow fadeInUp" style="margin-bottom:20px;">
                        <div class="member-block">
                            <div class="member-block-image-wrap">
                                <img src="{{ asset('assets/images/board/marks.jpg') }}" class="member-block-image img-fluid" alt="">                            
                            </div>
                            <div class="bg-info bg-opacity-10 shadow-sm">
                                <div class="text-center">
                                    <h4 class="text-decoration-underline" style="margin-top:10px; font-family:'Montserrat'; font-size:13px;">MARK LOUIE HAGOS</h4>
                                </div>
                                <div class="text-center">
                                    <p style="margin-top:5px">SYSTEM ANALYST <br> MMGHHSCP Federation</p>
                                </div>  
                            </div>
                        </div>
                    </div>
                 </div><br>

                 <div class="d-flex justify-content-center">
                    <div class="col-md-9 wow fadeInUp" style="margin-bottom:20px;">
                        <div class="member-block">
                            <div class="member-block-image-wrap">
                                <img src="{{ asset('assets/images/board/claro.jpg') }}" class="member-block-image img-fluid" alt="">                            
                            </div>
                            <div class="bg-info bg-opacity-10 shadow-sm">
                                <div class="text-center">
                                    <h4 class="text-decoration-underline" style="margin-top:10px; font-family:'Montserrat'; font-size:13px;">CLARO ISRAEL J. VILCHEZ</h4>
                                </div>
                                <div class="text-center">
                                    <p style="margin-top:5px">TECHNICAL SUPPORT / MEDIA <br> MMGHHSCP Federation</p>
                                </div>  
                            </div>
                        </div>
                    </div>
                 </div><br>

            </div>
            <div class="col-lg-3 col-md-6 col-12 wow fadeInUp">
                <div class="member-block">
                    <div class="bg-info bg-opacity-10 shadow-sm">
                        <div class="text-center">
                            <h4 style="margin-top:10px; font-family:'Montserrat'; font-size:20px;">HEMODIALYSIS DIVISION</h4>
                        </div> 
                    </div>
                </div><br>

                <div class="d-flex justify-content-center">
                    <div class="col-md-9 wow fadeInUp" style="margin-bottom:20px;">
                        <div class="member-block">
                            <div class="member-block-image-wrap">
                                <img src="~/images/board/dr-roland.jpg" class="member-block-image img-fluid" alt="">                            
                            </div>
                            <div class="bg-info bg-opacity-10 shadow-sm">
                                <div class="text-center">
                                    <h4 class="text-decoration-underline" style="margin-top:10px; font-family:'Montserrat'; font-size:13px;">CONCHA E. DONES, RN, CNN</h4>
                                </div>
                                <div class="text-center">
                                    <p style="margin-top:5px">HDU CLINICAL CONSULTANT <br> MMGHHSCP Federation</p>
                                </div>  
                            </div>
                        </div>
                    </div>
                 </div><br>

                 <div class="d-flex justify-content-center">
                    <div class="col-md-9 wow fadeInUp" style="margin-bottom:20px;">
                        <div class="member-block">
                            <div class="member-block-image-wrap">
                                <img src="~/images/board/dr-roland.jpg" class="member-block-image img-fluid" alt="">                            
                            </div>
                            <div class="bg-info bg-opacity-10 shadow-sm">
                                <div class="text-center">
                                    <h4 class="text-decoration-underline" style="margin-top:10px; font-family:'Montserrat'; font-size:13px;">JUANA NANIE C. GALOS</h4>
                                </div>
                                <div class="text-center">
                                    <p style="margin-top:5px">HDU ADMIN CONSULTANT<br> MMGHHSCP Federation</p>
                                </div>  
                            </div>
                        </div>
                    </div>
                 </div><br>

            </div>
        </div>
    </div>
</section>
@endsection