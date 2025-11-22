<div class="card-body">
    <div class="row">
        <div class="col-lg-6">
            <label>{{ trans('admin.type') }}</label>
            <select name="type" class="form-control">
                <option value="text"  @isset($data) @if ($data->type == "text") selected @endif @endisset>{{ trans('admin.text') }}</option>
                <option value="file"  @isset($data) @if ($data->type == "file") selected @endif @endisset>{{ trans('admin.file') }}</option>
                <option value="url"  @isset($data) @if ($data->type == "url") selected @endif @endisset>{{ trans('admin.url') }}</option>
                <option value="image"  @isset($data) @if ($data->type == "image") selected @endif @endisset>{{ trans('admin.image') }}</option>
            </select>
        </div>

        <div class="col-lg-6">
            <x-form.input type="text" class="form-control" attribute="required"
                name="name" value="{{ isset($data) ? $data->name : old('name') }}"
                label="{{ trans('admin.name') }}" />
        </div>
        
        <div class="col-lg-12">
            <x-form.input type="text" class="form-control" attribute=""
                name="url" value="{{ isset($data) ? $data->url : old('url') }}"
                label="{{ trans('admin.url') }}" />
        </div>
        
        <div class="col-lg-6">
            <x-form.input type="number" class="form-control" attribute="required"
                name="order_by" value="{{ isset($data) ? $data->order_by : old('order_by') }}"
                label="{{ trans('admin.order_by') }}" />
        </div>
        
        <div class="col-lg-6">
            <x-form.select class="form-control select2" id="" firstDisabled="false"
            :collection="$episodeGuides" select="{{ isset($data) ? $data->parent_id : old('parent_id') }}" index="id"
            name="parent_id" label="{{trans('admin.parent')}}"/>
        </div>

        <div class="col-lg-12">
            <x-form.textarea type="text" class="form-control" attribute=""
                name="text" value="{!! isset($data) ? $data->text : old('text') !!}"
                label="{{ trans('admin.text') }}"/>
        </div>
    </div>
</div>