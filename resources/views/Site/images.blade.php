@extends('layouts.site')
@section('title', $data->name)
@section('content')
@include('Site.partail.slider')


<section>
    <div class="gap">
        <div class="container">
            <div class="sec-title text-center">
                <div class="sec-title-inner">
                    <h3>{{$data->name}}</h3>
                </div>
            </div>
            <div class="team-wrap2 text-center remove-ext3">
                <div class="row">
                    @foreach ($data->Files()->orderBy('order_by', 'asc')->where('type', 'image')->get() as $file)
                        <div class="col-lg-4">
                            <div class="team-box2">
                                <img src="{{$file->getFile()}}" style="width: 111px;height: 111px;" alt="team-img2-1.jpg">
                                <div class="team-info2">
                                    <h4>{{$file->title}}</h4>
                                    <p>{{$file->description}}</p>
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
