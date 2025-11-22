<div class="card-body">
    <div class="row">
        <div class="col-lg-12">
            <x-form.input type="text" class="form-control" attribute="required"
                name="title" value="{{ isset($data) ? $data->title : old('title') }}"
                label="{{ trans('admin.title') }}" />
        </div>

        <div class="col-lg-12">
            <label>{{ trans('admin.description') }}</label>
            <textarea class="form-control" required style="height: 200px;" name="description" style="">{{ isset($data) ? $data->description : old('description') }}</textarea>
        </div>

        <div class="col-lg-12">
            <label>{{ trans('admin.video') }}</label>
            <textarea class="form-control" required style="height: 200px;" name="video" style="">{{ isset($data) ? $data->video : old('video') }}</textarea>
        </div>
    </div>
</div>