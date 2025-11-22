<div class="card-body">
    <div class="row">
        <div class="col-lg-12">
            <x-form.input type="text" class="form-control" attribute="required"
                name="title" value="{{ isset($data) ? $data->title : old('title') }}"
                label="{{ trans('admin.title') }}" />
        </div>

        <div class="col-lg-12">
            <label>{{ trans('admin.short_description') }}</label>
            <textarea class="form-control" required style="height: 200px;" name="short_description" style="">{{ isset($data) ? $data->short_description : old('short_description') }}</textarea>
        </div>

        <div class="col-lg-12">
            <x-form.textarea type="text" class="form-control" attribute=""
                name="description" value="{!! isset($data) ? $data->description : old('description') !!}"
                label="{{ trans('admin.description') }}"/>
        </div>

        <div class="col-lg-6">
            <x-form.input type="text" class="form-control" attribute="required"
                name="email" value="{{ isset($data) ? $data->email : old('email') }}"
                label="{{ trans('admin.email') }}" />
        </div>

        <div class="col-lg-6">
            <x-form.input type="text" class="form-control" attribute="required"
                name="phone" value="{{ isset($data) ? $data->phone : old('phone') }}"
                label="{{ trans('admin.phone') }}" />
        </div>

        <div class="col-lg-6">
            <x-form.input type="text" class="form-control" attribute=""
                name="whatsapp_phone" value="{{ isset($data) ? $data->whatsapp_phone : old('whatsapp_phone') }}"
                label="{{ trans('admin.whatsapp_phone') }}" />
        </div>


        <div class="col-lg-12">
            <x-form.input type="text" class="form-control" attribute=""
                name="address" value="{{ isset($data) ? $data->address : old('address') }}"
                label="{{ trans('admin.address') }}" />
        </div>

        <div class="col-lg-12">
            <x-form.input type="text" class="form-control" attribute=""
                name="facebook" value="{{ isset($data) ? $data->facebook : old('facebook') }}"
                label="{{ trans('admin.facebook') }}" />
        </div>

        <div class="col-lg-12">
            <x-form.input type="text" class="form-control" attribute=""
                name="x" value="{{ isset($data) ? $data->x : old('x') }}"
                label="x" />
        </div>

        
        <div class="col-lg-12">
            <x-form.input type="telegram" class="form-control" attribute=""
                name="telegram" value="{{ isset($data) ? $data->x : old('telegram') }}"
                label="telegram" />
        </div>

        <div class="col-lg-12">
            <x-form.input type="text" class="form-control" attribute=""
                name="instagram" value="{{ isset($data) ? $data->instagram : old('instagram') }}"
                label="{{ trans('admin.instagram') }}" />
        </div>

        <div class="col-lg-12">
            <x-form.input type="text" class="form-control" attribute=""
                name="youtube" value="{{ isset($data) ? $data->youtube : old('youtube') }}"
                label="youtube" />
        </div>
        <div class="col-lg-12">
            <x-form.input type="text" class="form-control" attribute=""
                name="donation_url" value="{{ isset($data) ? $data->donation_url : old('donation_url') }}"
                label="{{ trans('admin.donation_url') }}" />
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