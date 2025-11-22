@extends('layouts.site')
@section('title', 'جمعية التنمية الاهلية بالخالدية بمحافظة الافلاج')

<?php
$langs = App\Models\Lang::get();
?>
@section('content')

    {{-- @include('Site.partail.slider') --}}

    <div class="banner">
        <div class="container">
            <div class="heading">
                <h1>نرحب بكم
                    <span>في</span>
                    الموقع الاكتروني
                </h1>
                <p>
                    لجمعية التنمية الاهلية
                 
                    بالخالدية في الافلاج
                </p>
            </div>
        </div>

    </div>

    <section class="parent-new-section">
        <div class="gap white-layer opc9">
            <div class="fixed-bg ptrn-bg"
                style="background-image: url({{ asset('theme/site/assets/images/pattern-bg.jpg') }});"></div>
            <div class="container">
                <div class="sec-title text-center">
                    <div class="sec-title-inner">
                        <h3>{{ getLangs('news') }}</h3>
                    </div>
                </div>
                <div class="testi-wrap text-center">
                    <div class="news-section owl-carousel">
                        @foreach ($news as $new)
                            <div class="news-card">
                                <div class="news-image">
                                    <a href="{{ url('news/' . $new->id) }}" title=""><img src="{{ $new->getImage() }}"
                                            alt="evnt-img1.jpg"></a>
                                </div>
                                <div class="news-title">
                                    {{ $new->title }}
                                </div>
                                <a href="{{ url('news') }}" class="read-more">للمزيد</a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- <section>
    <div class="gap">
        <div class="container">
            <div class="evnt-pry-wrap">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="sec-title">
                            <div class="sec-title-inner">
                                <h3>{{getLangs('news')}}</h3>
                            </div>
                        </div>
                        <div class="evnt-wrap remove-ext5">
                            <div class="row mrg20">
                                @foreach ($news as $new)
                                    <div class="col-lg-4">
                                        <div class="evnt-box">
                                            <div class="evnt-thmb">
                                                <a href="{{url('news/' . $new->id)}}" title=""><img src="{{$new->getImage()}}" alt="evnt-img1.jpg"></a>
                                            </div>
                                            <div class="evnt-info">
                                                <h4>{{$new->title}}</h4>
                                                <ul class="pst-mta">
                                                    <li class="thm-clr">{{Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $new->created_at)->format('Y-m-d')}}</li>
                                                </ul>
                                                <p>{{$new->short_description}}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="row mrg20" style="text-align: center;">
                                <a class="secndry-btn brd-rd40" href="{{url('news')}}" title="">المزيد</a>
                            </div>
                        </div><!-- Events Wrap -->
                    </div>
                </div>
            </div><!-- Events & Prayer Wrap -->
        </div>
    </div>
</section> --}}
    <section class="statistics">
        <div class="container">
            <div class="section-title">أرقام الجمعية</div>
            <div class="tabs">
                <div class="tab tab_ajax" data-date="2021">2021</div>
                <div class="tab tab_ajax" data-date="2022">2022</div>
                <div class="tab tab_ajax" data-date="2023">2023</div>
                <div class="tab tab_ajax active_tab" data-date="2024">2024</div>
            </div>
            <div class="content content-statistics">
                <h3>أرقام الجمعية لعام 2024</h3>
                <div class="stats">
                    <div class="stat">
                        <div class="circle"><span>{{ $statistics['statistic1_2024'] }}</span></div>
                        <p>{{ $statistics['statistic_name1'] }}</p>
                    </div>
                    <div class="stat">
                        <div class="circle"><span>{{ $statistics['statistic2_2024'] }}</span></div>
                        <p>{{ $statistics['statistic_name2'] }}</p>
                    </div>
                    <div class="stat">
                        <div class="circle"><span>{{ $statistics['statistic3_2024'] }}</span></div>
                        <p>{{ $statistics['statistic_name3'] }}</p>
                    </div>
                </div>
            </div>
        </div>

    </section>

    {{-- <section>
    <div class="gap top-spac170 bottom-spac170 black-layer2 opc85">
        <img class="top-shp shp-img" src="{{ asset('theme/site/assets/images/shp4.png')}}" alt="shp4.png">
        <img class="botm-shp shp-img" src="{{ asset('theme/site/assets/images/shp5.png')}}" alt="shp5.png">
        <div class="fixed-bg" style="background-image: url({{ $information->getImage()}});"></div>
        <div class="container">
            <div class="suprt-wrap">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-lg-12">
                        <div class="suprt-sec">
                            <div class="sec-title">
                                <div class="sec-title-inner">
                                    <h3>{{getLangs('information')}}</h3>
                                </div>
                            </div>
                            <p>{!! $information->description !!}</p>
                            <div class="suprt-prgrs" style="margin: auto;">
                                <div class="suprt-prg" id="suprt-prg1"></div>
                                <div class="suprt-prg" id="suprt-prg2"></div>
                                <div class="suprt-prg" id="suprt-prg3"></div>
                                <div class="suprt-prg" id="suprt-prg4"></div>
                                <div class="suprt-prg" id="suprt-prg5"></div> 
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- Support Wrap -->
        </div>
    </div>
</section> --}}



    <section>
        <div class="gap white-layer opc9">
            <div class="fixed-bg ptrn-bg"
                style="background-image: url({{ asset('theme/site/assets/images/pattern.png') }});"></div>
            <div class="container">
                <div class="sec-title text-center">
                    <div class="sec-title-inner">
                        <h3>شركاء النجاح</h3>
                    </div>
                </div>
                <div class="testi-wrap text-center">
                    <div class="our-partner owl-carousel">
                        @foreach ($ourPartners as $ourPartner)
                            <div class="partner-box">
                                <i><img src="{{ $ourPartner->getImage() }}" style="width: 106px;height: 106px;"
                                        alt="testi-img1.jpg"></i>

                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('script')

    <script>
        $(document).ready(function() {
            $(".tab_ajax").on('click', function() {
                var date = $(this).data('date');
                $.ajax({
                    method: "get",
                    url: "{{ route('getStatistics') }}",
                    data: {
                        date: date,
                    },

                    success:   (data) => {
                        $('.content-statistics').html(data);
                        $(this).addClass("active_tab");
                        $(this).siblings().removeClass("active_tab");
                    },
                    error: function(data) {
                        alert('false');
                    }
                });
            });

        });
    </script>
@endsection
