<div class="card-body">
    <div class="row">
        <div class="col-lg-6">
            <x-form.select class="form-control select2" id=""
            :collection="$items" select="{{ isset($data) ? $data->fileable_id : old('fileable_id') }}" index="id"
            name="fileable_id" label="العناصر"/>
        </div>

        <div class="col-lg-6">
            <label>{{ trans('admin.type') }}</label>
            <select name="type" class="form-control">
                <option value="file"  @isset($data) @if ($data->type == "file") selected @endif @endisset>{{ trans('admin.file') }}</option>
                <option value="image"  @isset($data) @if ($data->type == "image") selected @endif @endisset>{{ trans('admin.image') }}</option>
            </select>
        </div>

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
            <label>{{ trans('admin.description') }}</label>
            <textarea class="form-control" style="height: 200px;" name="description" style="">{{ isset($data) ? $data->description : old('description') }}</textarea>
        </div>

        <div class="col-lg-12">
            <label>{{ trans('admin.file') }}</label>
            <input type="file" name="file" class="form-control">
        </div>
    </div>
</div>