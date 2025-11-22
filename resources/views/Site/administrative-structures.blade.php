@extends('layouts.site')
@section('title', getLangs('administrative'))
@section('content')
{{-- @include('Site.partail.slider') --}}


<section class="administrative-structure">
    <div class="gap top-spac60">
        <div class="fixed-bg"></div>
        <div class="container">
            <div class="sec-title text-center">
                <div class="sec-title-inner">
                    <h3>{{getLangs('administrative')}}</h3>
                </div>
            </div>
            <div class="serv-wrap">
                <div class="row" style="text-align: center;">
                    @foreach ($administrativeStructures as $item)
                        <div class="col-lg-12" style="margin-bottom: 70px;">
                            <img src="{{$item->getImage()}}" style="width: 800px;">
                        </div>
                    @endforeach
                </div>
            </div><!-- Serv Wrap -->
        </div>
    </div>
</section>
@endsection
