<div class="card-body">
    <div class="row">
        <div class="col-lg-12">
            <x-form.input type="text" class="form-control" attribute=""
                name="title" value="{{ isset($data) ? $data->title : old('title') }}"
                label="{{ trans('admin.title') }}" />
        </div>

        <div class="col-lg-12">
            <x-form.input type="text" class="form-control" attribute=""
                name="url" value="{{ isset($data) ? $data->url : old('url') }}"
                label="{{ trans('admin.url') }}" />
        </div>

        <div class="col-lg-12">
            <x-form.textarea type="text" class="form-control" attribute=""
                name="description" value="{!! isset($data) ? $data->description : old('description') !!}"
                label="{{ trans('admin.description') }}"/>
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