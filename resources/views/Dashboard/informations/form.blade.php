<div class="card-body">
    <div class="row">
        <div class="col-lg-12">
            <x-form.input type="text" class="form-control" attribute="required"
                name="title" value="{{ isset($data) ? $data->title : old('title') }}"
                label="{{ trans('admin.title') }}" />
        </div>

        <div class="col-lg-12">
            <x-form.textarea type="text" class="form-control" attribute=""
                name="description" value="{!! isset($data) ? $data->description : old('description') !!}"
                label="{{ trans('admin.description') }}"/>
        </div>

        <div class="col-lg-6">
            <x-form.input type="text" class="form-control" attribute="required"
                name="statistic_name1" value="{{ isset($data) ? $data->statistic_name1 : old('statistic_name1') }}"
                label="{{ trans('admin.statistic_name') . 1 }}" />
        </div>

        <div class="col-lg-6">
            <x-form.input type="text" class="form-control" attribute="required"
                name="statistic1" value="{{ isset($data) ? $data->statistic1 : old('statistic1') }}"
                label="{{ trans('admin.statistic1_2021') }}" />
        </div>
        <div class="col-lg-6">
            <x-form.input type="text" class="form-control" attribute="required"
                name="statistic1_2022" value="{{ isset($data) ? $data->statistic1_2022 : old('statistic1_2022') }}"
                label="{{ trans('admin.statistic1_2022') }}" />
        </div>

        <div class="col-lg-6">
            <x-form.input type="text" class="form-control" attribute="required"
                name="statistic1_2023" value="{{ isset($data) ? $data->statistic1_2023 : old('statistic1_2023') }}"
                label="{{ trans('admin.statistic1_2023')}}" />
        </div>
        <div class="col-lg-6">
            <x-form.input type="text" class="form-control" attribute="required"
                name="statistic1_2024" value="{{ isset($data) ? $data->statistic1_2024 : old('statistic1_2024') }}"
                label="{{ trans('admin.statistic1_2024')}}" />
        </div>

        <div class="col-lg-6">
            <x-form.input type="text" class="form-control" attribute="required"
                name="statistic_name2" value="{{ isset($data) ? $data->statistic_name2 : old('statistic_name2') }}"
                label="{{ trans('admin.statistic_name') . 2 }}" />
        </div>
        <div class="col-lg-6">
            <x-form.input type="text" class="form-control" attribute="required"
                name="statistic2_2022" value="{{ isset($data) ? $data->statistic2_2022 : old('statistic2_2022') }}"
                label="{{ trans('admin.statistic2_2022') }}" />
        </div>

        <div class="col-lg-6">
            <x-form.input type="text" class="form-control" attribute="required"
                name="statistic2_2023" value="{{ isset($data) ? $data->statistic2_2023 : old('statistic2_2023') }}"
                label="{{ trans('admin.statistic2_2023')}}" />
        </div>
        <div class="col-lg-6">
            <x-form.input type="text" class="form-control" attribute="required"
                name="statistic2_2024" value="{{ isset($data) ? $data->statistic2_2024 : old('statistic2_2024') }}"
                label="{{ trans('admin.statistic2_2024')}}" />
        </div>
        <div class="col-lg-6">
            <x-form.input type="text" class="form-control" attribute="required"
                name="statistic2" value="{{ isset($data) ? $data->statistic2 : old('statistic2') }}"
                label="{{ trans('admin.statistic2_2021') }}" />
        </div>
        <div class="col-lg-6">
            <x-form.input type="text" class="form-control" attribute="required"
                name="statistic3_2022" value="{{ isset($data) ? $data->statistic3_2022 : old('statistic3_2022') }}"
                label="{{ trans('admin.statistic3_2022') }}" />
        </div>

        <div class="col-lg-6">
            <x-form.input type="text" class="form-control" attribute="required"
                name="statistic3_2023" value="{{ isset($data) ? $data->statistic3_2023 : old('statistic3_2023') }}"
                label="{{ trans('admin.statistic3_2023')}}" />
        </div>
        <div class="col-lg-6">
            <x-form.input type="text" class="form-control" attribute="required"
                name="statistic3_2024" value="{{ isset($data) ? $data->statistic3_2024 : old('statistic3_2024') }}"
                label="{{ trans('admin.statistic3_2024')}}" />
        </div>
        <div class="col-lg-6">
            <x-form.input type="text" class="form-control" attribute="required"
                name="statistic_name3" value="{{ isset($data) ? $data->statistic_name3 : old('statistic_name3') }}"
                label="{{ trans('admin.statistic3_2021') }}" />
        </div>

        <div class="col-lg-6">
            <x-form.input type="text" class="form-control" attribute="required"
                name="statistic3" value="{{ isset($data) ? $data->statistic3 : old('statistic3') }}"
                label="{{ trans('admin.statistic') . 3 }}" />
        </div>

        <div class="col-lg-6">
            <x-form.input type="text" class="form-control" attribute="required"
                name="statistic_name4" value="{{ isset($data) ? $data->statistic_name4 : old('statistic_nstatistic_name4ame1') }}"
                label="{{ trans('admin.statistic_name') . 4 }}" />
        </div>

        <div class="col-lg-6">
            <x-form.input type="text" class="form-control" attribute="required"
                name="statistic4" value="{{ isset($data) ? $data->statistic4 : old('statistic4') }}"
                label="{{ trans('admin.statistic') . 4 }}" />
        </div>

        <div class="col-lg-6">
            <x-form.input type="text" class="form-control" attribute="required"
                name="statistic_name5" value="{{ isset($data) ? $data->statistic_name5 : old('statistic_name5') }}"
                label="{{ trans('admin.statistic_name') . 5 }}" />
        </div>

        <div class="col-lg-6">
            <x-form.input type="text" class="form-control" attribute="required"
                name="statistic5" value="{{ isset($data) ? $data->statistic5 : old('statistic5') }}"
                label="{{ trans('admin.statistic') . 5 }}" />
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