<?php
$governances = App\Models\Governance::orderBy('order_by', 'asc')->where('parent_id', null)->get();
$projects = App\Models\Project::orderBy('order_by', 'asc')->where('parent_id', null)->get();

$evidences = App\Models\Evidence::orderBy('order_by', 'asc')->where('parent_id', null)->get();
$electronicServices = App\Models\ElectronicService::orderBy('order_by', 'asc')->where('parent_id', null)->get();

$volunteers = App\Models\Volunteer::orderBy('order_by', 'asc')->where('parent_id', null)->get();
$offices = App\Models\Office::orderBy('order_by', 'asc')->where('parent_id', null)->get();
$episodeGuides = App\Models\EpisodeGuide::orderBy('order_by', 'asc')->where('parent_id', null)->get();

$about = App\Models\About::first();
$langs = App\Models\Lang::get();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="" />
    <meta name="keywords" content="" />
    <link rel="icon" href="assets/images/favicon2.png" sizes="32x32" type="image/png">
    <title>@yield('title', 'App Name')</title>

    <link rel="stylesheet" href="{{ asset('theme/site/assets/css/icons.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('theme/site/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('theme/site/assets/css/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('theme/site/assets/css/fancybox.min.css') }}">
    <link rel="stylesheet" href="{{ asset('theme/site/assets/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('theme/site/assets/css/jquery.circliful.css') }}">
    <link rel="stylesheet" href="{{ asset('theme/site/assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('theme/site/assets/css/rtl.css') }}">
    <link rel="stylesheet" href="{{ asset('theme/site/assets/css/responsive.css') }}">
    {{-- fonts  --}}
    <link href="https://fonts.googleapis.com/css2?family=Changa:wght@400;700&display=swap" rel="stylesheet">
    <!-- Color Scheme -->
    <link rel="stylesheet" href="{{ asset('theme/site/assets/css/colors/color3.css') }}" title="color" /><!-- Color -->
    <link href="https://fonts.googleapis.com/css?family=Cairo:400,700" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('theme/site/assets/css/main.css') }}">
    <style>
        body,
        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        a,
        p,
        span {
            font-family: 'Cairo', sans-serif !important;
        }

        nav>div>a+ul {
            margin: 0 0 0 0px;
        }

        .style2 .logo img {
            position: relative;
            left: 22px;
        }


    </style>
</head>

<body>
    <main>
        <header class="{{ request()->is('/') ? 'style1' : "style2" }}">
            <div class="container">
                <nav>
                    <div class="logo"><a href="{{ url('/') }}" title="Logo"><img
                                src="{{ asset('theme/site/assets/images/logo6.png') }}" style="width: 150px;"
                                alt="logo4.png"></a></div>
                    <div class="menu">
                        {{-- <a class="srch-btn" href="#" title=""><i class="fa fa-search"></i></a> --}}
                        <ul>
                            <li><a href="{{ url('/') }}" title="">{{ getLangs('home') }}</a></li>

                            <li class="menu-item-has-children"><a href="#"
                                    title="">{{ getLangs('about2') }}</a>
                                <ul>
                                    <li>
                                        <a href="{{ url('about') }}" target="_self"
                                            title="">{{ getLangs('about3') }}</a>
                                    </li>

                                    {{-- <li>
                                        <a href="{{ url('institutionalists') }}" target="_self"
                                            title="">{{ getLangs('founders') }}</a>
                                    </li>

                                    <li>
                                        <a href="{{ url('administrative-structure') }}" target="_self"
                                            title="">{{ getLangs('administrative') }}</a>
                                    </li>

                                    <li>
                                        <a href="{{ url('managers') }}" target="_self"
                                            title="">{{ getLangs('managers') }}</a>
                                    </li> --}}
                                </ul>
                            </li>

                            <li class="menu-item-has-children"><a href="#"
                                    title="">{{ getLangs('governance') }}</a>
                                <ul>
                                    @foreach ($governances as $governance)
                                        @if ($governance->Childs->count() > 0)
                                            <li class="menu-item-has-children"><a href="{{ $governance->getUrl() }}"
                                                    title="">{{ $governance->name }}</a>
                                                <ul>
                                                    @foreach ($governance->Childs as $child)
                                                        <li><a href="{{ $child->getUrl() }}"
                                                                title="">{{ $child->name }}</a></li>
                                                    @endforeach
                                                </ul>
                                            </li>
                                        @else
                                            <li>
                                                <a href="{{ $governance->getUrl() }}" target="_self"
                                                    title="">{{ $governance->name }}</a>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </li>

                            <li class="menu-item-has-children"><a href="#"
                                    title="">{{ getLangs('projects') }}</a>
                                <ul>
                                    @foreach ($projects as $project)
                                        @if ($project->Childs->count() > 0)
                                            <li class="menu-item-has-children"><a href="{{ $project->getUrl() }}"
                                                    title="">{{ $project->name }}</a>
                                                <ul>
                                                    @foreach ($project->Childs as $child)
                                                        <li><a href="{{ $child->getUrl() }}"
                                                                title="">{{ $child->name }}</a></li>
                                                    @endforeach
                                                </ul>
                                            </li>
                                        @else
                                            <li>
                                                <a href="{{ $project->getUrl() }}" target="_self"
                                                    title="">{{ $project->name }}</a>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </li>

                            {{-- <li class="menu-item-has-children"><a href="#"
                                    title="">{{ getLangs('evidence') }}</a>
                                <ul>
                                    @foreach ($evidences as $evidence)
                                        @if ($evidence->Childs->count() > 0)
                                            <li class="menu-item-has-children"><a href="{{ $evidence->getUrl() }}"
                                                    title="">{{ $evidence->name }}</a>
                                                <ul>
                                                    @foreach ($evidence->Childs as $child)
                                                        <li><a href="{{ $child->getUrl() }}"
                                                                title="">{{ $child->name }}</a></li>
                                                    @endforeach
                                                </ul>
                                            </li>
                                        @else
                                            <li>
                                                <a href="{{ $evidence->getUrl() }}" target="_self"
                                                    title="">{{ $evidence->name }}</a>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </li> --}}

                            <li class="menu-item-has-children"><a href="#"
                                    title="">{{ getLangs('electronic_services') }}</a>
                                <ul>
                                    @foreach ($electronicServices as $electronicService)
                                        @if ($electronicService->Childs->count() > 0)
                                            <li class="menu-item-has-children"><a
                                                    href="{{ $electronicService->getUrl() }}"
                                                    title="">{{ $electronicService->name }}</a>
                                                <ul>
                                                    @foreach ($electronicService->Childs as $child)
                                                        <li><a href="{{ $child->getUrl() }}"
                                                                title="">{{ $child->name }}</a></li>
                                                    @endforeach
                                                </ul>
                                            </li>
                                        @else
                                            <li>
                                                <a href="{{ $electronicService->getUrl() }}" target="_self"
                                                    title="">{{ $electronicService->name }}</a>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </li>

                            {{-- <li class="menu-item-has-children"><a href="#"
                                    title="">{{ getLangs('volunteering') }}</a>
                                <ul>
                                    @foreach ($volunteers as $volunteer)
                                        @if ($volunteer->Childs->count() > 0)
                                            <li class="menu-item-has-children"><a href="{{ $volunteer->getUrl() }}"
                                                    title="">{{ $volunteer->name }}</a>
                                                <ul>
                                                    @foreach ($volunteer->Childs as $child)
                                                        <li><a href="{{ $child->getUrl() }}"
                                                                title="">{{ $child->name }}</a></li>
                                                    @endforeach
                                                </ul>
                                            </li>
                                        @else
                                            <li>
                                                <a href="{{ $volunteer->getUrl() }}" target="_self"
                                                    title="">{{ $volunteer->name }}</a>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </li> --}}

                            {{-- <li class="menu-item-has-children"><a href="#" title="">{{getLangs('offices')}}</a>
                                <ul>
                                    @foreach ($offices as $office)
                                        @if ($office->Childs->count() > 0)
                                            <li class="menu-item-has-children"><a href="{{$office->getUrl()}}" title="">{{$office->name}}</a>
                                                <ul>
                                                    @foreach ($office->Childs as $child)
                                                        <li><a href="{{$child->getUrl()}}" title="">{{$child->name}}</a></li>
                                                    @endforeach
                                                </ul>
                                            </li>
                                        @else
                                            <li>
                                                <a href="{{$office->getUrl()}}" target="_self" title="">{{$office->name}}</a>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </li> --}}

                            <li class="menu-item-has-children"><a href="#"
                                    title="">{{ getLangs('episode_guide') }}</a>
                                <ul>
                                    @foreach ($episodeGuides as $episodeGuide)
                                        @if ($episodeGuide->Childs->count() > 0)
                                            <li class="menu-item-has-children"><a
                                                    href="{{ $episodeGuide->getUrl() }}"
                                                    title="">{{ $episodeGuide->name }}</a>
                                                <ul>
                                                    @foreach ($episodeGuide->Childs as $child)
                                                        <li><a href="{{ $child->getUrl() }}"
                                                                title="">{{ $child->name }}</a></li>
                                                    @endforeach
                                                </ul>
                                            </li>
                                        @else
                                            <li>
                                                <a href="{{ $episodeGuide->getUrl() }}" target="_self"
                                                    title="">{{ $episodeGuide->name }}</a>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>
        </header><!-- Header -->
        <div class="rspn-hdr">
            <div class="rspn-mdbr">
                <ul class="rspn-scil">
                    <li><a href="#" title="Twitter" target="_blank"><i class="fa fa-twitter"></i></a></li>
                    <li><a href="#" title="Facebook" target="_blank"><i class="fa fa-facebook"></i></a></li>
                    <li><a href="#" title="Linkedin" target="_blank"><i class="fa fa-linkedin"></i></a></li>
                    <li><a href="#" title="Google Plus" target="_blank"><i class="fa fa-google-plus"></i></a>
                    </li>
                </ul>
                <form class="rspn-srch">
                    <input type="text" placeholder="Enter Your Keyword" />
                    <button type="submit"><i class="fa fa-search"></i></button>
                </form>
            </div>
            <div class="lg-mn">
                <div class="rspn-cnt">
                    <span><i class="fa fa-envelope thm-clr"></i><a href="#"
                            title="">{{ $about->email }}</a></span>
                    <span><i class="fa fa-phone thm-clr"></i>{{ $about->phone }}</span>
                </div>
                <span class="rspn-mnu-btn"><i class="fa fa-list-ul"></i></span>
            </div>
            <div class="rsnp-mnu">
                <span class="rspn-mnu-cls"><i class="fa fa-times"></i></span>
                <ul>
                    {{-- الصفحة الرئيسية  --}}
                    <li><a href="{{ url('/') }}" title="">{{ getLangs('home') }}</a></li>

                    {{-- من نحن --}}
                    <li class="menu-item-has-children"><a href="#" title="">{{ getLangs('about2') }}</a>
                        <ul>
                            <li>
                                <a href="{{ url('about') }}" target="_self"
                                    title="">{{ getLangs('about3') }}</a>
                            </li>

                            <li>
                                <a href="{{ url('institutionalists') }}" target="_self"
                                    title="">{{ getLangs('founders') }}</a>
                            </li>

                            <li>
                                <a href="{{ url('administrative-structure') }}" target="_self"
                                    title="">{{ getLangs('administrative') }}</a>
                            </li>

                            <li>
                                <a href="{{ url('managers') }}" target="_self"
                                    title="">{{ getLangs('managers') }}</a>
                            </li>
                        </ul>
                    </li>
                    {{-- الحوكمة --}}
                    <li class="menu-item-has-children"><a href="#"
                            title="">{{ getLangs('governance') }}</a>
                        <ul>
                            @foreach ($governances as $governance)
                                @if ($governance->Childs->count() > 0)
                                    <li class="menu-item-has-children"><a href="{{ $governance->getUrl() }}"
                                            title="">{{ $governance->name }}</a>
                                        <ul>
                                            @foreach ($governance->Childs as $child)
                                                <li><a href="{{ $child->getUrl() }}"
                                                        title="">{{ $child->name }}</a></li>
                                            @endforeach
                                        </ul>
                                    </li>
                                @else
                                    <li>
                                        <a href="{{ $governance->getUrl() }}" target="_self"
                                            title="">{{ $governance->name }}</a>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </li>
                    {{-- المشاريع --}}
                    <li class="menu-item-has-children"><a href="#"
                            title="">{{ getLangs('projects') }}</a>
                        <ul>
                            @foreach ($projects as $project)
                                @if ($project->Childs->count() > 0)
                                    <li class="menu-item-has-children"><a href="{{ $project->getUrl() }}"
                                            title="">{{ $project->name }}</a>
                                        <ul>
                                            @foreach ($project->Childs as $child)
                                                <li><a href="{{ $child->getUrl() }}"
                                                        title="">{{ $child->name }}</a></li>
                                            @endforeach
                                        </ul>
                                    </li>
                                @else
                                    <li>
                                        <a href="{{ $project->getUrl() }}" target="_self"
                                            title="">{{ $project->name }}</a>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </li>

                    {{-- <li class="menu-item-has-children"><a href="#"
                            title="">{{ getLangs('evidence') }}</a>
                        <ul>
                            @foreach ($evidences as $evidence)
                                @if ($evidence->Childs->count() > 0)
                                    <li class="menu-item-has-children"><a href="{{ $evidence->getUrl() }}"
                                            title="">{{ $evidence->name }}</a>
                                        <ul>
                                            @foreach ($evidence->Childs as $child)
                                                <li><a href="{{ $child->getUrl() }}"
                                                        title="">{{ $child->name }}</a></li>
                                            @endforeach
                                        </ul>
                                    </li>
                                @else
                                    <li>
                                        <a href="{{ $evidence->getUrl() }}" target="_self"
                                            title="">{{ $evidence->name }}</a>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </li> --}}

                    <li class="menu-item-has-children"><a href="#"
                            title="">{{ getLangs('electronic_services') }}</a>
                        <ul>
                            @foreach ($electronicServices as $electronicService)
                                @if ($electronicService->Childs->count() > 0)
                                    <li class="menu-item-has-children"><a href="{{ $electronicService->getUrl() }}"
                                            title="">{{ $electronicService->name }}</a>
                                        <ul>
                                            @foreach ($electronicService->Childs as $child)
                                                <li><a href="{{ $child->getUrl() }}"
                                                        title="">{{ $child->name }}</a></li>
                                            @endforeach
                                        </ul>
                                    </li>
                                @else
                                    <li>
                                        <a href="{{ $electronicService->getUrl() }}" target="_self"
                                            title="">{{ $electronicService->name }}</a>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </li>

                    {{-- <li class="menu-item-has-children"><a href="#"
                            title="">{{ getLangs('volunteering') }}</a>
                        <ul>
                            @foreach ($volunteers as $volunteer)
                                @if ($volunteer->Childs->count() > 0)
                                    <li class="menu-item-has-children"><a href="{{ $volunteer->getUrl() }}"
                                            title="">{{ $volunteer->name }}</a>
                                        <ul>
                                            @foreach ($volunteer->Childs as $child)
                                                <li><a href="{{ $child->getUrl() }}"
                                                        title="">{{ $child->name }}</a></li>
                                            @endforeach
                                        </ul>
                                    </li>
                                @else
                                    <li>
                                        <a href="{{ $volunteer->getUrl() }}" target="_self"
                                            title="">{{ $volunteer->name }}</a>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </li> --}}

                    {{-- <li class="menu-item-has-children"><a href="#"
                            title="">{{ getLangs('offices') }}</a>
                        <ul>
                            @foreach ($offices as $office)
                                @if ($office->Childs->count() > 0)
                                    <li class="menu-item-has-children"><a href="{{ $office->getUrl() }}"
                                            title="">{{ $office->name }}</a>
                                        <ul>
                                            @foreach ($office->Childs as $child)
                                                <li><a href="{{ $child->getUrl() }}"
                                                        title="">{{ $child->name }}</a></li>
                                            @endforeach
                                        </ul>
                                    </li>
                                @else
                                    <li>
                                        <a href="{{ $office->getUrl() }}" target="_self"
                                            title="">{{ $office->name }}</a>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </li> --}}

                    <li class="menu-item-has-children"><a href="#"
                            title="">{{ getLangs('episode_guide') }}</a>
                        <ul>
                            @foreach ($episodeGuides as $episodeGuide)
                                @if ($episodeGuide->Childs->count() > 0)
                                    <li class="menu-item-has-children"><a href="{{ $episodeGuide->getUrl() }}"
                                            title="">{{ $episodeGuide->name }}</a>
                                        <ul>
                                            @foreach ($episodeGuide->Childs as $child)
                                                <li><a href="{{ $child->getUrl() }}"
                                                        title="">{{ $child->name }}</a></li>
                                            @endforeach
                                        </ul>
                                    </li>
                                @else
                                    <li>
                                        <a href="{{ $episodeGuide->getUrl() }}" target="_self"
                                            title="">{{ $episodeGuide->name }}</a>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </li>
                </ul>
            </div><!-- Responsive Menu -->
        </div><!-- Responsive Header -->
        <div class="header-search">
            <span class="srch-cls-btn brd-rd5"><i class="fa fa-times"></i></span>
            <form>
                <input type="text" placeholder="Search here...">
                <button type="submit"><i class="fa fa-search"></i></button>
            </form>
        </div><!-- Header Search -->
        <div class="contact-form-model-wrap text-center">
            <span class="model-close"><i class="fa fa-times"></i></span>
            <div class="contact-form-inner">
                <div class="sec-title text-center">
                    <div class="sec-title-inner">
                        <span>لديك سؤال</span>
                        <h3>إرسال رسالة</h3>
                    </div>
                </div>
                <div class="contact-form text-center">
                    <form action="{{ url('/send-message') }}" method="get">
                        @csrf
                        <div class="row mrg20">
                            <div class="col-md-6 col-sm-6 col-lg-6">
                                <input type="text" name="name" placeholder="الاسم">
                            </div>
                            <div class="col-md-6 col-sm-6 col-lg-6">
                                <input type="text" name="phone" placeholder="رقم الجوال">
                            </div>
                            <div class="col-md-6 col-sm-6 col-lg-6">
                                <input type="email" name="email" placeholder="البريد الإلكتروني">
                            </div>
                            <div class="col-md-6 col-sm-6 col-lg-6">
                                <input type="text" name="subject" placeholder="الموضوع">
                            </div>
                            <div class="col-md-12 col-sm-12 col-lg-12">
                                <textarea name="message" placeholder="الرسالة"></textarea>
                                <button class="thm-btn brd-rd40" type="submit">{{ getLangs('contact') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div><!-- Contact Form Model Wrap -->


        @yield('content')

        <footer>
            <div class="footer gap top-spac70 drk-bg2 remove-bottom">
                <div class="container">
                    {{-- <div class="footer-data">
                        <div class="row">
                            <div class="col-md-4 col-sm-12 col-lg-4">
                                <div class="wdgt-box style2" style="text-align: center;">
                                    <div class="logo"><a href="{{url('/')}}" title="Logo" style="position: relative;top: -25px;"><img src="{{ asset('theme/site/assets/images/logo5.png')}}" style="width: 250px;" alt="logo5.png"></a></div>
                                    <p>{{$about->address}}</p>
                                </div>
                            </div>
                            <div class="col-md-8 col-sm-12 col-lg-8">
                                <div class="row">
                                    <div class="col-md-4 col-sm-4 col-lg-4">
                                        <div class="wdgt-box">
                                            <h4>{{getLangs('links')}}</h4>
                                            <ul>
                                                <li><a href="{{url('/')}}" title="">الصفحة الرئيسية</a></li>
                                                <li><a href="{{url('about')}}" target="_self" title="">نبذة عن الجمعية</a></li>
                                                <li><a href="{{url('institutionalists')}}" target="_self" title="">مؤسسو الجمعية</a></li>
                                                <li><a href="{{url('administrative-structure')}}" target="_self" title="">الهيكل الإدار و التنظيمي</a></li>
                                                <li><a href="{{url('managers')}}" target="_self" title="">مديرو الإدارات</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-4 col-lg-4">
                                        <div class="wdgt-box">
                                            <h4>{{getLangs('links')}}</h4>
                                            <ul>
                                                @foreach ($governances->take(5) as $governance)
                                                    <li><a href="{{$governance->getUrl()}}" target="_self" title="">{{$governance->name}}</a></li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-4 col-lg-4">
                                        <div class="wdgt-box">
                                            <h4>{{getLangs('contact')}}</h4>
                                            <ul class="cont-lst">
                                                <li><i class="flaticon-location-pin"></i>{{$about->address}}</li>
                                                <li><i class="flaticon-call"></i>{{$about->phone}}</li>
                                                <li><i class="flaticon-email"></i><a href="#" title="">{{$about->email}}</a></li>
                                                <li class="contact_us_us" style="cursor: pointer;"><i class="flaticon-email"></i>{{getLangs('contact')}}</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div><!-- Footer Data --> --}}
                    <div class="bottom-bar">
                        <div class="copyright">
                            <p>الخالدية - جمعية التنمية الأهلية بالخالدية بالأفلاج</p>
                            <p style="display: block;
        width: 100%;
        text-align: right">جميع الحقوق
                                محفوظة &copy; لشركة Schemecode</p>
                        </div>
                        <div class="scl">
                            <a href="{{ $about->twitter }}" title="twitter" target="_blank">
                                <i class="fa-brands fa-x-twitter"></i>
                                </a>
                            <a href="https://wa.me/{{ $about->whatsapp_phone }}" title="twitter" target="_blank">
                                <i class="fa-brands fa-whatsapp"></i>
                                </a>
                            <a href="{{ $about->instagram }}" title="instagram" target="_blank">
                                <i class="fa-brands fa-instagram"></i>
                                </a>
                            {{-- <a href="{{ $about->facebook }}" title="Facebook" target="_blank"><i
                                    class="fa fa-facebook"></i></a>
                            <a href="{{ $about->telegram }}" title="telegram" target="_blank"><i
                                    class="fa fa-telegram"></i></a> --}}
                            <a href="{{ $about->youtube }}" title="youtube" target="_blank">
                                <i class="fa-brands fa-youtube"></i>
                                </a>
                        </div>
                    </div><!-- Bottom Bar -->
                </div>
            </div>
        </footer>
    </main><!-- Main Wrapper -->

    <a class="contact-btn" href="#" title=""><i
            class="flaticon-comment"></i>{{ getLangs('contact') }}</a>
    {{-- <a class="donation" href="{{ $about->donation_url }}" target="_blank" title=""
        style="margin-top:160px;">{{ getLangs('donate') }}</a> --}}
    <style>
        .donation {
            position: fixed;
            top: -10px;
            right: 25px;
            z-index: 10000000;
            color: #fff;
            font-size: 15px;
            background-color: #e8c960;
            -webkit-transform: rotate(-90deg);
            -ms-transform: rotate(-90deg);
            -o-transform: rotate(-90deg);
            transform: rotate(-90deg);
            -webkit-transform-origin: center right;
            -ms-transform-origin: center right;
            -o-transform-origin: center right;
            transform-origin: center right;
            -webkit-border-radius: 5px 5px 0 0;
            border-radius: 5px 5px 0 0;
            padding: 10px 25px;
            line-height: initial;
            text-align: center;
            -webkit-box-shadow: 0 0 15px rgba(0, 0, 0, .15);
            -ms-box-shadow: 0 0 15px rgba(0, 0, 0, .15);
            -o-box-shadow: 0 0 15px rgba(0, 0, 0, .15);
            box-shadow: 0 0 15px rgba(0, 0, 0, .15);
        }
    </style>
{{--
    <a href="https://wa.me/{{ $about->whatsapp_phone }}" target="_blank"
        style="position: fixed;left: 20px;bottom: 20px;with:75px;z-index: 10000;width: 75px;"><img
            src="{{ url('whatsapp.webp') }}"></a> --}}

    <script src="{{ asset('theme/site/assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('theme/site/assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('theme/site/assets/js/downCount.js') }}"></script>
    <script src="{{ asset('theme/site/assets/js/fancybox.min.js') }}"></script>
    <script src="{{ asset('theme/site/assets/js/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('theme/site/assets/js/perfectscrollbar.min.js') }}"></script>
    <script src="{{ asset('theme/site/assets/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('theme/site/assets/js/jquery.circliful.min.js') }}"></script>
    @include('Site.partail.js')
    @yield('script')
</body>

</html>
