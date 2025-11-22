<div class="card-body">
    <div class="row">
        <div class="col-lg-6">
            <x-form.input type="text" class="form-control" attribute="required"
                name="title" value="{{ isset($data) ? $data->title : old('title') }}"
                label="{{ trans('admin.title') }}" />
        </div>

        <div class="col-lg-6">
            <x-form.input type="number" class="form-control" attribute="required"
                name="order_by" value="{{ isset($data) ? $data->order_by : old('order_by') }}"
                label="{{ trans('admin.order_by') }}" />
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