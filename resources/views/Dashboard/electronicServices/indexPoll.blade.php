@extends('layouts.admin')

@section('title', trans('admin.Poll'))


@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
            <h1 class="m-0">{{ trans('admin.Poll') }}</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{url('dashboard')}}">{{ trans('admin.Home') }}</a> / {{ trans('admin.Poll') }}</li>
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
                <th>{{ trans('admin.email') }}</th>
                <th>{{ trans('admin.phone') }}</th>
                <th>{{ trans('admin.program') }}</th>
                <th>{{ trans('admin.activity_name') }}</th>
                <th>{{ trans('admin.attendance_type') }}</th>
                <th>{{ trans('admin.responses') }}</th>
              </tr>
              </thead>
              <tbody>
                  @foreach ($surveys as $survey)
                      <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $survey->full_name }}</td>
                        <td>{{ $survey->email }}</td>
                        <td>{{ $survey->phone }}</td>
                        <td>{{ $survey->program }}</td>
                        <td>{{ $survey->activity_name }}</td>
                        <td>{{ $survey->attendance_type }}</td>
                        <td>
                          <a class="btn btn-info" href="{{url('dashboard/electronic-services/surveys/show/'. $survey->id)}}">{{ trans('admin.Show') }}</a>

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

