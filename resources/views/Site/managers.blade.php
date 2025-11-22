@extends('layouts.site')
@section('title', getLangs('managers'))
@section('content')
@include('Site.partail.slider')

<section>
    <div class="gap">
        <div class="container">
            <div class="sec-title text-center">
                <div class="sec-title-inner">
                    <h3>{{getLangs('managers')}}</h3>
                </div>
            </div>
            <div class="team-wrap2 text-center remove-ext3">
                <div class="row">
                    @foreach ($managers as $manager)
                        <div class="col-lg-4">
                            <div class="team-box2">
                                <img src="{{$manager->getImage()}}" style="width: 111px;height: 111px;" alt="team-img2-1.jpg">
                                <div class="team-info2">
                                    <h5>{{$manager->job_title}}</h5>
                                    <h4>{{$manager->name}}</h4>
                                    <p>{{$manager->description}}</p>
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
