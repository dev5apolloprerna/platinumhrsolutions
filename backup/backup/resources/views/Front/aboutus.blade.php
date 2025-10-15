@extends('layouts.front')
@section('content')
<div class="inner-banner">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="banner-content text-center">
                    <h1>About Us</h1>
                    <span></span>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route('FrontIndex')}}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">About Us</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="home3-about-area mt-120 mb-60">
    <div class="container">
        <div class="row g-lg-4 gy-5 align-items-center">
            <div class="col-lg-5">
                <div class="about-left">
                    <div class="section-title1 mb-60">
                        <h2>About <span> Platinum HR
                                Solutions </span> </h2>
                        <p>Formally known as a Platinum HR is professionally managed company, specializing in all types
                            of
                            recruitments and has successfully completed several hundreds of national recruitment
                            assignments with eminent business houses and organizations.
                        </p>
                        <p>
                            PHRS was established by Mr. Harshil Vyas with a commitment to partner corporate in their
                            growth
                            by providing total recruitment solutions. Mr. Harshil Vyas Master of Business Administration by
                            profession with vast national as well as international experience in ﬁeld of HR.
                        </p>

                    </div>

                </div>
            </div>
            <div class="col-lg-7">
                <div class="about-right">
                    <div class="about-img1">
                        <img class="img-fluid" src="{{ asset('assets/frontassets/images/bg/about-img-31.png')}}" alt>
                    </div>
                    <div class="about-img2">
                        <img class="img-fluid" src="{{ asset('assets/frontassets/images/bg/about-img-32.png')}}" alt>
                        <div class="ellipse">
                        </div>
                        <div class="best-quality-card">
                            <div class="quality-icon">
                                <img src="{{ asset('assets/frontassets/images/icon/best-quality-icon.svg')}}" alt>
                            </div>
                            <div class="content">
                                <h6><span>Best Quality</span> For Jobs Site</h6>
                                <p>To Make Sure Your Job Opportunity.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <p>
                    PHRS started from a seed in recruitment and labor contract and is on its growing phase and
                    within a few years it will be a HR tree with various branches spread across India offering total HR
                    solutions.
                </p>
                <p>
                    Since our inspections, we have a focused and concentrated approach in partnering our client in
                    their growth and searching the best talent for them.
                </p>

            </div>
        </div>
    </div>
</div>

<div class="home3-value-area  mb-60">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-6 ">
                <div class="col-lg-12  value-box">
                    <h3>Our <span>Vision</span></h3>
                    <p>To provide highest quality support clients, in tune with its quality policy, objectives and
                        Values and Services for it.</p>
                    <p>
                        To establish our company amongst one of the largest players in all departments of our core
                        competency.</p>
                </div>
                <div class="col-lg-12   value-box">
                    <h3>Our <span>Value</span></h3>
                    <p>Our core values are integrity, care, innovation, passion and trust.</p>
                </div>
            </div>

            <div class="col-lg-6  col-md-6 value-box">
                <h3>Our <span>Mission</span></h3>
                <p>To work closely with our clients and help they succeed in setting and meeting their goals.</p>
                <p>
                    To provide innovative, professional and customized services to corporate through HR Solutions</p>
                <p>
                    To increase the numbers of outsourced associates.</p>
                <p>
                    To increase PHRS direct manpower strength.</p>
                <p>
                    To establish our new branch ofﬁces at Delhi, Jaipur, Indore, Mumbai.</p>
                <p>
                    To set up HR recruitment for Gulf Countries.</p>
            </div>
        </div>
    </div>
</div>






<div class="home3-categor-area mb-120">
    <div class="container">
        <div class="row mb-60">
            <div class="col-12 d-flex flex-wrap align-items-end justify-content-md-between justify-content-start gap-3">
                <div class="section-title1">
                    <h2>Our <span>Services</span> List</h2>
                    <p>To choose your trending job dream &amp; to make future bright.</p>
                </div>
                <div class="swiper-btn-2">
                    <div class="swiper-prev prev-5">
                        <i class="bi bi-chevron-left"></i>
                    </div>
                    <div class="swiper-next next-5">
                        <i class="bi bi-chevron-right"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="swiper category3-slider">
                <div class="swiper-wrapper">
                 @foreach($service as $svalue)
                    <div class="swiper-slide">
                        <div class="category-card3">
                            @if($svalue->photo == '')
                                <img src="{{ asset('assets/images/noImage.png')}}"  class="img-fluid">
                            @else
                                <img src="{{ asset('/Service/').'/'.$svalue->photo}}"  class="img-fluid" >
                            @endif

                            <div class="category-content">

                                <h5><a href="{{route('FrontService',[$svalue->serviceId])}}">{{ $svalue->serviceName }}</a></h5>

                            </div>
                        </div>
                    </div>
                    @endforeach


                </div>
            </div>
        </div>
    </div>
</div>

<div class="home3-work-area ">
    <div class="container">
        <div class="row mb-60">
            <div class="col-12 d-flex justify-content-center">
                <div class="section-title1 text-center">
                    <h2>How It <span>Works</span></h2>
                    <p>To choose your trending job dream & to make future bright.</p>
                </div>
            </div>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="single-work-area">
                    <div class="work-icon">
                        <svg width="28" height="28" viewBox="0 0 28 28" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M24.5929 15.7577V14.6788C24.5929 13.9677 23.9453 13.3891 23.1492 13.3891H22.8067V6.35884C22.8067 6.1326 22.6013 5.94918 22.3481 5.94918C22.0948 5.94918 21.8895 6.1326 21.8895 6.35884V13.389H20.2353L19.9094 12.4999C19.7146 11.9686 19.1632 11.6116 18.5374 11.6116H12.1323C11.5064 11.6116 10.955 11.9686 10.7603 12.4999L10.6614 12.7696L10.5625 12.4999C10.3677 11.9686 9.81636 11.6116 9.19047 11.6116H2.70343V0.937016C2.70343 0.872156 2.7625 0.819383 2.83517 0.819383H21.7578C21.8304 0.819383 21.8895 0.872156 21.8895 0.937016V4.46152C21.8895 4.68776 22.0948 4.87118 22.3481 4.87118C22.6013 4.87118 22.8067 4.68776 22.8067 4.46152V0.937016C22.8067 0.420383 22.3362 0 21.7578 0H2.83511C2.25673 0 1.78621 0.420383 1.78621 0.937016V11.6116H1.44376C0.647682 11.6116 0 12.1902 0 12.9014V21.3107C0 21.537 0.205324 21.7204 0.458581 21.7204C0.711838 21.7204 0.917162 21.537 0.917162 21.3107V12.9013C0.917162 12.6419 1.15334 12.431 1.44369 12.431H9.19035C9.41863 12.431 9.61973 12.5612 9.6908 12.755L10.1202 13.9263C10.1819 14.0946 10.3577 14.2084 10.556 14.2084H23.1491C23.4395 14.2084 23.6757 14.4195 23.6757 14.6788V15.6661C23.6688 15.6661 23.662 15.6656 23.6551 15.6656C21.2593 15.6656 19.3103 17.4068 19.3103 19.547C19.3103 21.6871 21.2593 23.4283 23.6551 23.4283C23.662 23.4283 23.6688 23.4279 23.6757 23.4278V26.7102C23.6757 26.9696 23.4395 27.1806 23.1491 27.1806H1.44376C1.1534 27.1806 0.917223 26.9696 0.917223 26.7102V23.2386C0.917223 23.0123 0.711899 22.8289 0.458642 22.8289C0.205385 22.8289 6.11839e-05 23.0123 6.11839e-05 23.2386V26.7102C6.11839e-05 27.4214 0.647743 28 1.44382 28H23.1492C23.9453 28 24.593 27.4214 24.593 26.7102V23.3362C26.5393 22.952 28 21.3994 28 19.547C28 17.6945 26.5392 16.1419 24.5929 15.7577ZM11.3994 13.3891L11.6319 12.755C11.703 12.5612 11.904 12.431 12.1323 12.431H18.5373C18.7656 12.431 18.9667 12.5612 19.0377 12.755L19.2702 13.3891H11.3994ZM23.6551 22.6089C21.7652 22.6089 20.2276 21.2353 20.2276 19.547C20.2276 17.8586 21.7652 16.485 23.6551 16.485C25.5451 16.485 27.0827 17.8586 27.0827 19.547C27.0827 21.2353 25.5451 22.6089 23.6551 22.6089Z" />
                            <path
                                d="M26.2611 18.7759C26.1715 18.5293 25.9374 18.3529 25.6501 18.3157L24.7407 18.1976L24.334 17.4614C24.2055 17.229 23.9455 17.0845 23.6552 17.0845C23.365 17.0845 23.105 17.2289 22.9765 17.4614L22.5698 18.1976L21.6603 18.3157C21.3732 18.3529 21.139 18.5293 21.0493 18.7758C20.9596 19.0224 21.033 19.288 21.2409 19.4689L21.899 20.042L21.7436 20.8512C21.6946 21.1067 21.81 21.3602 22.0448 21.5126C22.1774 21.5987 22.3327 21.6424 22.4889 21.6424C22.6092 21.6424 22.7301 21.6165 22.8418 21.564L23.6553 21.1819L24.4687 21.5639C24.7256 21.6846 25.031 21.6649 25.2658 21.5125C25.5006 21.3602 25.616 21.1067 25.5669 20.8512L25.4116 20.042L26.0696 19.469C26.2774 19.2881 26.3508 19.0225 26.2611 18.7759ZM24.7109 19.5079C24.5325 19.6633 24.4512 19.887 24.4933 20.1063L24.608 20.7037L24.0074 20.4217C23.7869 20.3181 23.5236 20.3181 23.3031 20.4217L22.7025 20.7037L22.8172 20.1063C22.8593 19.887 22.778 19.6633 22.5995 19.5078L22.1137 19.0848L22.7852 18.9976C23.0317 18.9656 23.2448 18.8273 23.355 18.6277L23.6553 18.0842L23.9555 18.6277C24.0658 18.8274 24.2788 18.9656 24.5254 18.9977L25.1968 19.0848L24.7109 19.5079Z" />
                            <path
                                d="M19.9362 7.39624H4.65682C4.40357 7.39624 4.19824 7.57966 4.19824 7.8059C4.19824 8.03215 4.40357 8.21557 4.65682 8.21557H19.9362C20.1895 8.21557 20.3948 8.03215 20.3948 7.8059C20.3948 7.57966 20.1895 7.39624 19.9362 7.39624Z" />
                            <path
                                d="M19.9362 9.37964H4.65682C4.40357 9.37964 4.19824 9.56306 4.19824 9.7893C4.19824 10.0155 4.40357 10.199 4.65682 10.199H19.9362C20.1895 10.199 20.3948 10.0155 20.3948 9.7893C20.3948 9.56306 20.1895 9.37964 19.9362 9.37964Z" />
                            <path
                                d="M5.38624 6.12415C5.55214 6.12415 5.72845 6.08893 5.90684 6.0005C6.26918 5.8208 6.49434 5.47566 6.49434 5.0999V2.6592C6.49434 2.43307 6.28914 2.24976 6.03601 2.24976C5.78287 2.24976 5.57767 2.43307 5.57767 2.6592V5.0999C5.57767 5.17838 5.53329 5.24909 5.46191 5.28453C5.27544 5.37706 5.10342 5.13567 4.96464 5.06944C4.78392 4.9832 4.57652 4.99655 4.42715 5.12763C4.24704 5.28568 4.24392 5.5443 4.42047 5.70579C4.68065 5.94368 5.00082 6.12415 5.38624 6.12415Z" />
                            <path
                                d="M13.7824 2.24976H12.7894C12.5363 2.24976 12.3311 2.43307 12.3311 2.6592V5.71301C12.3311 5.93914 12.5363 6.12245 12.7894 6.12245H13.9558C14.7158 6.12245 15.3342 5.56841 15.3342 4.88739C15.3342 4.50917 15.1422 4.17038 14.8409 3.9443C14.9583 3.77466 15.0273 3.5756 15.0273 3.36188C15.0273 2.74867 14.4688 2.24976 13.7824 2.24976ZM13.2478 3.0687H13.7824C13.9634 3.0687 14.1107 3.20028 14.1107 3.36194C14.1107 3.52359 13.9634 3.65517 13.7824 3.65517C13.7089 3.65517 13.2478 3.65599 13.2478 3.65599V3.0687ZM13.9558 5.30356H13.2478V4.47543C13.3056 4.47521 13.9558 4.47488 13.9558 4.47488C14.2104 4.47488 14.4176 4.65994 14.4176 4.88744C14.4176 5.11686 14.2105 5.30356 13.9558 5.30356Z" />
                            <path
                                d="M11.6457 4.18608C11.6457 3.11836 10.6733 2.24976 9.47814 2.24976C8.28293 2.24976 7.31055 3.11841 7.31055 4.18608C7.31055 5.25374 8.28293 6.12245 9.47814 6.12245C10.6733 6.12245 11.6457 5.25379 11.6457 4.18608ZM8.22728 4.18608C8.22728 3.56991 8.7884 3.06865 9.47814 3.06865C10.1679 3.06865 10.729 3.56991 10.729 4.18608C10.729 4.80224 10.1679 5.30356 9.47814 5.30356C8.7884 5.30351 8.22728 4.80224 8.22728 4.18608Z" />
                        </svg>
                    </div>
                    <div class="content">
                        <h5><a href="{{route('FrontSearchJob') }}">Find Jobs</a></h5>
                        <p>To create your account be confident & safely.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="single-work-area">
                    <div class="work-icon">
                        <svg width="21" height="28" viewBox="0 0 21 28" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M15.4828 5.49051H5.51995C5.27402 5.49051 5.07617 5.29546 5.07617 5.05301V2.61942C5.07617 1.89937 5.66973 1.31421 6.40011 1.31421H7.84794C8.09387 1.31421 8.29172 1.50926 8.29172 1.75171C8.29172 1.99416 8.09387 2.18921 7.84794 2.18921H6.40011C6.15973 2.18921 5.96373 2.38244 5.96373 2.61942V4.61369H15.039V2.61942C15.039 2.38244 14.843 2.18921 14.6026 2.18921H13.1548C12.9089 2.18921 12.711 1.99416 12.711 1.75171C12.711 1.50926 12.9089 1.31421 13.1548 1.31421H14.6026C15.333 1.31421 15.9266 1.89937 15.9266 2.61942V5.05119C15.9266 5.29364 15.7287 5.49051 15.4828 5.49051Z" />
                            <path
                                d="M19.7537 28H1.24813C0.560271 28 0 27.4477 0 26.7695V4.12891C0 3.45078 0.560271 2.89844 1.24813 2.89844H5.5195C5.76543 2.89844 5.96328 3.09349 5.96328 3.33594C5.96328 3.57839 5.76543 3.77344 5.5195 3.77344H1.24813C1.04843 3.77344 0.887558 3.93385 0.887558 4.12891V26.7695C0.887558 26.9664 1.05028 27.125 1.24813 27.125H19.7519C19.9516 27.125 20.1124 26.9646 20.1124 26.7695V4.12891C20.1124 3.93203 19.9497 3.77344 19.7519 3.77344H15.4805C15.2346 3.77344 15.0367 3.57839 15.0367 3.33594C15.0367 3.09349 15.2346 2.89844 15.4805 2.89844H19.7519C20.4397 2.89844 21 3.45078 21 4.12891V26.7695C21.0018 27.4477 20.4416 28 19.7537 28Z" />
                            <path
                                d="M13.154 3.22474H7.8471C7.60117 3.22474 7.40332 3.02969 7.40332 2.78724V0.802083C7.40332 0.359115 7.76759 0 8.21692 0H12.7841C13.2335 0 13.5977 0.359115 13.5977 0.802083V2.78724C13.5977 3.02969 13.398 3.22474 13.154 3.22474ZM8.29088 2.34974H12.7102V0.875H8.29088V2.34974Z" />
                            <path
                                d="M17.8856 18.2893H7.13323C6.8873 18.2893 6.68945 18.0943 6.68945 17.8518C6.68945 17.6094 6.8873 17.4143 7.13323 17.4143H17.8856C18.1316 17.4143 18.3294 17.6094 18.3294 17.8518C18.3294 18.0943 18.1297 18.2893 17.8856 18.2893Z" />
                            <path
                                d="M3.76278 18.6574C3.64999 18.6574 3.53534 18.6155 3.44844 18.5298L2.80126 17.8918C2.62745 17.7204 2.62745 17.4433 2.80126 17.2738C2.97507 17.1043 3.25613 17.1025 3.4281 17.2738L3.76093 17.6019L4.94619 16.4334C5.12 16.2621 5.40106 16.2621 5.57303 16.4334C5.74684 16.6048 5.74684 16.8819 5.57303 17.0514L4.07527 18.528C3.99022 18.6155 3.87557 18.6574 3.76278 18.6574Z" />
                            <path
                                d="M17.8856 21.8657H7.13323C6.8873 21.8657 6.68945 21.6707 6.68945 21.4282C6.68945 21.1858 6.8873 20.9907 7.13323 20.9907H17.8856C18.1316 20.9907 18.3294 21.1858 18.3294 21.4282C18.3294 21.6707 18.1297 21.8657 17.8856 21.8657Z" />
                            <path
                                d="M3.76278 22.2358C3.64444 22.2358 3.53164 22.1902 3.44844 22.1082L2.80126 21.4701C2.62745 21.2988 2.62745 21.0217 2.80126 20.8522C2.97507 20.6826 3.25613 20.6808 3.4281 20.8522L3.76093 21.1803L4.94434 20.0118C5.11815 19.8405 5.39921 19.8405 5.57118 20.0118C5.74499 20.1832 5.74499 20.4603 5.57118 20.6298L4.07342 22.1063C3.99391 22.1884 3.88112 22.2358 3.76278 22.2358Z" />
                            <path
                                d="M17.8856 25.4424H7.13323C6.8873 25.4424 6.68945 25.2473 6.68945 25.0049C6.68945 24.7624 6.8873 24.5674 7.13323 24.5674H17.8856C18.1316 24.5674 18.3294 24.7624 18.3294 25.0049C18.3294 25.2473 18.1297 25.4424 17.8856 25.4424Z" />
                            <path
                                d="M3.76278 25.8123C3.64999 25.8123 3.53534 25.7704 3.44844 25.6847L2.80126 25.0467C2.62745 24.8753 2.62745 24.5983 2.80126 24.4287C2.97507 24.2592 3.25613 24.2574 3.4281 24.4287L3.76093 24.7569L4.94434 23.5902C5.11815 23.4188 5.39921 23.4188 5.57118 23.5902C5.74499 23.7615 5.74499 24.0386 5.57118 24.2082L4.07342 25.6847C3.99022 25.7704 3.87557 25.8123 3.76278 25.8123Z" />
                            <path
                                d="M13.4678 14.1643C13.2848 14.1643 13.1146 14.0531 13.0499 13.8744C12.6838 12.8645 11.7075 12.1846 10.6184 12.1846H10.3835C9.29444 12.1846 8.31813 12.8627 7.95201 13.8744C7.8688 14.1023 7.61548 14.2208 7.38434 14.1387C7.15321 14.0567 7.03302 13.807 7.11623 13.5791C7.60808 12.221 8.92093 11.3096 10.3835 11.3096H10.6184C12.081 11.3096 13.3939 12.221 13.8857 13.5791C13.9689 13.807 13.8469 14.0567 13.6176 14.1387C13.5677 14.1551 13.5177 14.1643 13.4678 14.1643Z" />
                            <path
                                d="M10.5005 12.1846C9.33746 12.1846 8.39258 11.2512 8.39258 10.1064C8.39258 8.96165 9.33931 8.02832 10.5005 8.02832C11.6636 8.02832 12.6103 8.96165 12.6103 10.1064C12.6103 11.2512 11.6636 12.1846 10.5005 12.1846ZM10.5005 8.9015C9.82746 8.9015 9.28014 9.44108 9.28014 10.1046C9.28014 10.7682 9.82746 11.3077 10.5005 11.3077C11.1736 11.3077 11.7228 10.7682 11.7228 10.1046C11.7228 9.44108 11.1736 8.9015 10.5005 8.9015Z" />
                            <path
                                d="M10.5001 15.4402C9.30005 15.4402 8.17211 14.979 7.32338 14.1423C6.47465 13.3055 6.00684 12.1936 6.00684 11.0105C6.00684 9.82743 6.47465 8.71545 7.32338 7.87873C8.17211 7.04201 9.30005 6.58081 10.5001 6.58081C11.7002 6.58081 12.8281 7.04201 13.6768 7.87873C14.5255 8.71545 14.9934 9.82743 14.9934 11.0105C14.9934 12.1936 14.5255 13.3055 13.6768 14.1423C12.8281 14.979 11.7002 15.4402 10.5001 15.4402ZM10.5001 7.45581C8.51234 7.45581 6.89439 9.05086 6.89439 11.0105C6.89439 12.9701 8.51234 14.5652 10.5001 14.5652C12.4879 14.5652 14.1058 12.9701 14.1058 11.0105C14.1058 9.05086 12.4879 7.45581 10.5001 7.45581Z" />
                        </svg>
                    </div>
                    <div class="content">
                        <h5><a href="{{ route('FrontDirectapply') }}">Apply Jobs</a></h5>
                        <p>To create your account be confident & safely.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>




<div class="home1-trusted-company two mt-120 mb-120">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title">
                    <h5>Our Trusted Company</h5>
                </div>
                <div class="swiper trusted-company-slider">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="company-logo">
                                <img src="{{ asset('assets/frontassets/images/bg/company-logo/trusted-company-01.png')}}" alt>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="company-logo">
                                <img src="{{ asset('assets/frontassets/images/bg/company-logo/trusted-company-02.png')}}" alt>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="company-logo">
                                <img src="{{ asset('assets/frontassets/images/bg/company-logo/trusted-company-03.png')}}" alt>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="company-logo">
                                <img src="{{ asset('assets/frontassets/images/bg/company-logo/trusted-company-04.png')}}" alt>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="company-logo">
                                <img src="{{ asset('assets/frontassets/images/bg/company-logo/trusted-company-05.png')}}" alt>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="company-logo">
                                <img src="{{ asset('assets/frontassets/images/bg/company-logo/trusted-company-06.png')}}" alt>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection