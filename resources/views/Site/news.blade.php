@extends('layouts.site')
@section('title', "الاخبار")
@section('content')
@include('Site.partail.slider')

<section>
    <div class="gap">
        <div class="container">
            <div class="evnt-pry-wrap">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="sec-title">
                            <div class="sec-title-inner">
                                <h3>أحداث الأخبار</h3>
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
                        </div><!-- Events Wrap -->
                    </div>
                </div>
            </div><!-- Events & Prayer Wrap -->
        </div>
    </div>
</section>
