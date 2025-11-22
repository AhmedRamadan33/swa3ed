@extends('layouts.site')
@section('title', $new->title)
@section('content')
@include('Site.partail.slider')

<section>
    <div class="gap top-spac60">
        <div class="fixed-bg"></div>
        <div class="container">
            <div class="sec-title text-center">
                <div class="sec-title-inner">
                    <h3>{{$new->title}}</h3>
                </div>
            </div>
            <div class="serv-wrap">
                <div class="row">
                    <div class="col-lg-12" dir="rtl" class="text">
                        <div style="text-align: center">
                            <img src="{{$new->getImage()}}" style="width: 80%;margin-bottom: 40px;">
                        </div>

                        <div>
                            {!! $new->description!!}
                        </div>

                        <br>
                        <br>
                        <div style="text-align: center;">
                            @include('Site.partail.share')
                        </div>
                    </div>
                </div>
            </div><!-- Serv Wrap -->
        </div>
    </div>
</section>
@endsection
