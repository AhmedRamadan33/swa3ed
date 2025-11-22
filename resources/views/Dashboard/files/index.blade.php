@extends('layouts.admin')

@section('title', trans('admin.files'))


@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
            <h1 class="m-0">{{ trans('admin.files') }}</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{url('dashboard')}}">{{ trans('admin.Home') }}</a> / {{ trans('admin.files') }}</li>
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
            <a href="{{url('dashboard/' .$url .'/files/create')}}" type="button" class="btn btn-info">{{ trans('admin.Add') }}</a>
          </div>
          <!-- /.card-header -->
          <div class="card-body">
            <table id="example1" class="table table-bordered table-striped">
              <thead>
              <tr>
                <th>#</th>
                <th>تابع ل</th>
                <th>{{ trans('admin.title') }}</th>
                <th>{{ trans('admin.type') }}</th>
                <th>{{ trans('admin.order_by') }}</th>
                <th>{{ trans('admin.Actions') }}</th>
              </tr>
              </thead>
              <tbody>
                  @foreach ($files as $file)
                      <tr>
                          <td>{{$file->id}}</td>
                          <td>{{$file->getName()}}</td>
                          <td>{{$file->title}}</td>
                          <td>{{ trans('admin.' . $file->type) }}</td>
                          <td>{{$file->order_by}}</td>
                          <td>
                              <div class="btn-group">
                                <button type="button" class="btn btn-success">{{ trans('admin.Actions') }}</button>
                                <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown">
                                </button>
                                <div class="dropdown-menu" role="menu">
                                    <a class="dropdown-item" href="{{url('dashboard/'.$url.'/files/'. $file->id .'/edit')}}">{{ trans('admin.Edit') }}</a>

                                    <a class="dropdown-item" href="#" data-toggle="modal" data-target="#modal-default-{{$file->id}}">{{ trans('admin.Delete') }}</a>
                                </div>
                              </div>

                              @include('partials.delete_confirmation', [
                                'url' => url('dashboard/'.$url.'/files/'. $file->id .'/destroy'),
                                'modal_id'  => 'modal-default-' . $file->id,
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

