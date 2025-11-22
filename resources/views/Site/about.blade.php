@extends('layouts.site')
@section('title', getLangs('about3'))
@section('content')
{{-- @include('Site.partail.slider') --}}

<section class="about-page">
    <div class="gap top-spac60">
        <div class="fixed-bg"></div>
        <div class="container">
            <div class="sec-title text-center">
                <div class="sec-title-inner">
                    <h3>{{getLangs('about3')}}</h3>
                </div>
            </div>
            <div class="serv-wrap">
                <div class="row">
                    <div class="col-lg-12" dir="rtl" class="text" style="text-align: right;">
                        {!! $data->description!!}
                    </div>
                </div>
            </div><!-- Serv Wrap -->
        </div>
    </div>
</section>
@endsection
