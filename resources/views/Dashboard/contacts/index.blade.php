@extends('layouts.admin')

@section('title', trans('admin.contacts'))


@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
            <h1 class="m-0">{{ trans('admin.contacts') }}</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{url('dashboard')}}">{{ trans('admin.Home') }}</a> / {{ trans('admin.contacts') }}</li>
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
          <!-- /.card-header -->
          <div class="card-body">
            <table id="example1" class="table table-bordered table-striped">
              <thead>
              <tr>
                <th>#</th>
                <th>{{ trans('admin.name') }}</th>
                <th>{{ trans('admin.phone') }}</th>
                <th>{{ trans('admin.email') }}</th>
                <th>{{ trans('admin.subject') }}</th>
                <th>{{ trans('admin.message') }}</th>
                <th>{{ trans('admin.Actions') }}</th>
              </tr>
              </thead>
              <tbody>
                  @foreach ($contacts as $contact)
                      <tr>
                          <td>{{$contact->id}}</td>
                          <td>{{$contact->name}}</td>
                          <td>{{$contact->phone}}</td>
                          <td>{{$contact->email}}</td>
                          <td>{{$contact->subject}}</td>
                          <td>{{$contact->message}}</td>
                          <td>
                              <div class="btn-group">
                                <button type="button" class="btn btn-success">{{ trans('admin.Actions') }}</button>
                                <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown">
                                </button>
                                <div class="dropdown-menu" role="menu">
                                    <a class="dropdown-item" href="{{url('dashboard/contacts/'. $contact->id .'/edit')}}">{{ trans('admin.Edit') }}</a>

                                    <a class="dropdown-item" href="#" data-toggle="modal" data-target="#modal-default-{{$contact->id}}">{{ trans('admin.Delete') }}</a>
                                </div>
                              </div>

                              @include('partials.delete_confirmation', [
                                'url' => url('dashboard/contacts/'. $contact->id .'/destroy'),
                                'modal_id'  => 'modal-default-' . $contact->id,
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

