@extends('layouts.site')
@section('title', getLangs('founders'))
@section('content')
@include('Site.partail.slider')

<section class="institutionalists">
    <div class="gap">
        <div class="container">
            <div class="sec-title text-center">
                <div class="sec-title-inner">
                    <h3>{{getLangs('founders')}}</h3>
                </div>
            </div>
            <div class="team-wrap2 text-center remove-ext3">
                <div class="row">
                    @foreach ($institutionalists as $institutionalist)
                        <div class="col-lg-4">
                            <div class="team-box2">
                                <img src="{{$institutionalist->getImage()}}" style="width: 111px;height: 111px;" alt="team-img2-1.jpg">
                                <div class="team-info2">
                                    <h4>{{$institutionalist->title}}</h4>
                                    <p>{{$institutionalist->description}}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div><!-- Team Wrap -->
        </div>
    </div>
</section>
@endsection
