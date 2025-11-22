@extends('layouts.admin')

@section('title', trans('admin.administrativeStructures'))


@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
            <h1 class="m-0">{{ trans('admin.administrativeStructures') }}</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{url('dashboard')}}">{{ trans('admin.Home') }}</a> / {{ trans('admin.administrativeStructures') }}</li>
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
            <a href="{{url('dashboard/about/administrativeStructures/create')}}" type="button" class="btn btn-info">{{ trans('admin.Add') }}</a>
          </div>
          <!-- /.card-header -->
          <div class="card-body">
            <table id="example1" class="table table-bordered table-striped">
              <thead>
              <tr>
                <th>#</th>
                <th>{{ trans('admin.image') }}</th>
                <th>{{ trans('admin.title') }}</th>
                <th>{{ trans('admin.order_by') }}</th>
                <th>{{ trans('admin.Actions') }}</th>
              </tr>
              </thead>
              <tbody>
                  @foreach ($administrativeStructures as $administrativeStructure)
                      <tr>
                          <td>{{$administrativeStructure->id}}</td>
                          <td><img src="{{$administrativeStructure->getImage()}}" style="width: 50px"></td>
                          <td>{{$administrativeStructure->title}}</td>
                          <td>{{$administrativeStructure->order_by}}</td>
                          <td>
                              <div class="btn-group">
                                <button type="button" class="btn btn-success">{{ trans('admin.Actions') }}</button>
                                <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown">
                                </button>
                                <div class="dropdown-menu" role="menu">
                                    <a class="dropdown-item" href="{{url('dashboard/about/administrativeStructures/'. $administrativeStructure->id .'/edit')}}">{{ trans('admin.Edit') }}</a>

                                    <a class="dropdown-item" href="#" data-toggle="modal" data-target="#modal-default-{{$administrativeStructure->id}}">{{ trans('admin.Delete') }}</a>
                                </div>
                              </div>

                              @include('partials.delete_confirmation', [
                                'url' => url('dashboard/about/administrativeStructures/'. $administrativeStructure->id .'/destroy'),
                                'modal_id'  => 'modal-default-' . $administrativeStructure->id,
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

