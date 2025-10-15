<footer class="footer1">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-3 col-md-4 col-sm-6 mb--50 d-flex justify-content-sm-start justify-content-center">
                <div class="footer-widget">
                    <div class="widget-title">
                        <h5>About Company</h5>
                    </div>
                    <p class="text-white">
                        Platinum HR is professionally managed company, specializing in all types of recruitments and has
                        successfully completed hundreds of recruitment assignments
                    </p>
                </div>
            </div>
            <div
                class="col-lg-3 col-md-4 col-sm-6 mb--50 d-flex justify-content-md-center justify-content-sm-end justify-content-center">
                <div class="footer-widget">
                    <div class="widget-title">
                        <h5>Our Services</h5>
                    </div>
                     <?php
                      $Services = App\Models\Service::orderBy('serviceName', 'asc')
                          ->where(['iStatus' => 1, 'isDelete' => 0])->latest()->take(6)->get();
                     ?>
                    <div class="menu-container">
                        <ul>
                             @foreach ($Services as $s)
                            <li><a href="{{route('FrontService',[$s->serviceId])}}">{{ $s->serviceName }}<i class="bx bx-up-arrow-alt"></i></a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            <div
                class="col-lg-2 col-md-4 col-sm-6 mb--50 d-flex justify-content-lg-center justify-content-md-end justify-content-sm-start justify-content-center">
                <div class="footer-widget">
                    <div class="widget-title">
                        <h5>Quick Links</h5>
                    </div>
                    <div class="menu-container">
                        <ul>
                            <li><a href="{{route('FrontIndex')}}">Home</a></li>
                            <li><a href="{{route('FrontAboutus')}}">About Us</a></li>
                            <li><a href="{{route('FrontContact')}}">Contact Us</a></li>
                            <li><a href="{{route('FrontSearchJob')}}">Find Jobs <i class="bx bx-up-arrow-alt"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div
                class="col-lg-4 col-md-4 col-sm-6 d-flex justify-content-lg-end justify-content-md-center justify-content-sm-end justify-content-center">
                <div class="footer-widget four">
                    <div class="widget-title">
                        <h5>Get In Touch</h5>
                    </div>
                    <div class="foot-cont-menu text-white">
                        <ul>
                            <li>
                                <a href="#">
                                    <i class='bx bxs-buildings'></i> S/29, Krushnam complex, opp: Nilkanth Hotel,
                                    Radhanpur road, Mahesana - 384002 </a>
                            </li>
                            <li><a href="tel:+917069410745"><i class='bx bxs-phone-call  '></i> +91 70694 10745 </a>
                            </li>
                            <li><a href="tel:+919664662199"><i class='bx bxs-phone-call  '></i> +91 96646 62199 </a>
                            </li>
                            <li><a href="mailto:sales@platinumhrsolutions.in "><i class='bx bx-envelope'></i>
                                    sales@platinumhrsolutions.in </a></li>
                            <li><a href="mailto:harshil.vyas@platinumhrsolutions.in "><i class='bx bx-envelope'></i>
                                    harshil.vyas@platinumhrsolutions.in </a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-btm">
            <div class="footer-logo">
                <img src="{{ asset('assets/frontassets/images/logo.png')}}" alt>
            </div>
            <div class="row align-items-center">
                <div class="col-lg-6 d-flex justify-content-lg-start justify-content-center">
                    <div class="support">
                        <div class="icon">
                            <img src="{{ asset('assets/frontassets/images/icon/footer-support-icon.svg')}}" alt>
                        </div>
                        <div class="content">
                            <h5>Support Line:</h5>
                            <a href="tel:+917069410745">+91 70694 10745</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 d-flex justify-content-lg-end justify-content-center">
                    <div class="footer-btm-menu">
                        <ul>
                            <li><a href="{{route('FrontIndex')}}">Home</a></li>
                            <li><a href="{{route('FrontAboutus')}}">About Us</a></li>
                            <li><a href="{{route('FrontContact')}}">Contact Us</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="row border-top align-items-center">
                <div class="col-lg-6 d-flex  justify-content-lg-start justify-content-center">
                    <div class="copyright-area">
                        <p>©Copyright {{ date('Y') }} <a href="{{'FrontIndex'}}">Platinum HR Solutions</a> | Design By <a href="https://www.apolloinfotech.com" target="_blank">Apollo
                                Infotech</a></p>
                    </div>
                </div>
                <div class="col-lg-6 d-flex justify-content-lg-end justify-content-center">
                    <div class="social-area">
                        <h6>Follow Platinum HR Solutions:</h6>
                        <ul>
                        <li><a href="https://www.facebook.com/share/uWdr64VKojKki5eD/?mibextid=A7sQZp"><i class="bx bxl-facebook"></i></a></li>
                        <li><a href="https://www.linkedin.com/company/platinum-hr-solutions/"><i class="bx bxl-linkedin"></i></a></li>
                        <li><a href="https://www.instagram.com/platinumhrservicesmehsana/?igsh=aXp1d25jcTFxdm85"><i class="bx bxl-instagram"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>