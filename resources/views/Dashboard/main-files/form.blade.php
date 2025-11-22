<div class="card-body">
    <div class="row">
        <div class="col-lg-6">
            <x-form.input type="text" class="form-control" attribute="required"
                name="title" value="{{ isset($data) ? $data->title : old('title') }}"
                label="{{ trans('admin.title') }}" />
        </div>
        <div class="col-lg-6">
            <label>{{ trans('admin.file') }}</label>
            <input type="file" name="file" class="form-control">
        </div>
    </div>
</div>