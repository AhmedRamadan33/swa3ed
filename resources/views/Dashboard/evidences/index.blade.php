@extends('layouts.admin')

@section('title', trans('admin.evidences'))


@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
            <h1 class="m-0">{{ trans('admin.evidences') }}</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{url('dashboard')}}">{{ trans('admin.Home') }}</a> / {{ trans('admin.evidences') }}</li>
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
            <a href="{{url('dashboard/evidences/create')}}" type="button" class="btn btn-info">{{ trans('admin.Add') }}</a>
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
                  @foreach ($evidences as $evidence)
                      <tr>
                          <td>{{$evidence->id}}</td>
                          <td>{{$evidence->name}}</td>
                          <td>{{$evidence->url}}</td>
                          <td>{{$evidence->order_by}}</td>
                          <td>
                            @if ($evidence->Parent)
                                {{$evidence->Parent->name}}
                            @endif
                          </td>
                          <td>{{$evidence->type}}</td>
                          <td>
                              <div class="btn-group">
                                <button type="button" class="btn btn-success">{{ trans('admin.Actions') }}</button>
                                <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown">
                                </button>
                                <div class="dropdown-menu" role="menu">
                                    <a class="dropdown-item" href="{{url('dashboard/evidences/'. $evidence->id .'/edit')}}">{{ trans('admin.Edit') }}</a>

                                    <a class="dropdown-item" href="#" data-toggle="modal" data-target="#modal-default-{{$evidence->id}}">{{ trans('admin.Delete') }}</a>
                                </div>
                              </div>

                              @include('partials.delete_confirmation', [
                                'url' => url('dashboard/evidences/'. $evidence->id .'/destroy'),
                                'modal_id'  => 'modal-default-' . $evidence->id,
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

