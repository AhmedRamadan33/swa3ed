<div class="card-body">
    <div class="row">
        <div class="col-lg-6">
            <x-form.input type="text" class="form-control" attribute="required"
                name="name" value="{{ isset($data) ? $data->name : old('name') }}"
                label="{{ trans('admin.name') }}" />
        </div>
        
        <div class="col-lg-6">
            <x-form.input type="text" class="form-control" attribute="required"
                name="job_title" value="{{ isset($data) ? $data->job_title : old('job_title') }}"
                label="{{ trans('admin.job_title') }}" />
        </div>

        <div class="col-lg-12">
            <div class="text-center">
                <img class="profile-user-img img-fluid img-circle profile-image preview"
                    src="{{ isset($data) ? $data->getImage() : url('uploads/images/default.jpg') }}"
                    alt="User profile picture" id="page-img" style="width: 200px;">
                <br>
                <br>
                <input type="file" name="image" id="file" style="margin: 20px 0px;display: none;">
            </div>  
        </div>
    </div>
</div>