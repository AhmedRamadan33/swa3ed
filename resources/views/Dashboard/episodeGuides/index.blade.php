@extends('layouts.admin')

@section('title', trans('admin.episodeGuides'))


@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
            <h1 class="m-0">{{ trans('admin.episodeGuides') }}</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{url('dashboard')}}">{{ trans('admin.Home') }}</a> / {{ trans('admin.episodeGuides') }}</li>
            </ol>
            </div><!-- /.col -->
        </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="card">
          <div class="card-header">
            <a href="{{url('dashboard/episodeGuides/create')}}" type="button" class="btn btn-info">{{ trans('admin.Add') }}</a>
          </div>
          <!-- /.card-header -->
          <div class="card-body">
            <table id="example1" class="table table-bordered table-striped">
              <thead>
              <tr>
                <th>#</th>
                <th>{{ trans('admin.name') }}</th>
                <th>{{ trans('admin.url') }}</th>
                <th>{{ trans('admin.order_by') }}</th>
                <th>{{ trans('admin.parent') }}</th>
                <th>{{ trans('admin.type') }}</th>
                <th>{{ trans('admin.Actions') }}</th>
              </tr>
              </thead>
              <tbody>
                  @foreach ($episodeGuides as $episodeGuide)
                      <tr>
                          <td>{{$episodeGuide->id}}</td>
                          <td>{{$episodeGuide->name}}</td>
                          <td>{{$episodeGuide->url}}</td>
                          <td>{{$episodeGuide->order_by}}</td>
                          <td>
                            @if ($episodeGuide->Parent)
                                {{$episodeGuide->Parent->name}}
                            @endif
                          </td>
                          <td>{{$episodeGuide->type}}</td>
                          <td>
                              <div class="btn-group">
                                <button type="button" class="btn btn-success">{{ trans('admin.Actions') }}</button>
                                <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown">
                                </button>
                                <div class="dropdown-menu" role="menu">
                                    <a class="dropdown-item" href="{{url('dashboard/episodeGuides/'. $episodeGuide->id .'/edit')}}">{{ trans('admin.Edit') }}</a>

                                    <a class="dropdown-item" href="#" data-toggle="modal" data-target="#modal-default-{{$episodeGuide->id}}">{{ trans('admin.Delete') }}</a>
                                </div>
                              </div>

                              @include('partials.delete_confirmation', [
                                'url' => url('dashboard/episodeGuides/'. $episodeGuide->id .'/destroy'),
                                'modal_id'  => 'modal-default-' . $episodeGuide->id,
                              ])
                          </td>
                      </tr>
                  @endforeach
              </tbody>
            </table>
          </div>
          <!-- /.card-body -->
        </div>
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
@endsection

