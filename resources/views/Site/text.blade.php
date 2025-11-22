@extends('layouts.site')
@section('title', $data->name)
@section('content')
    {{-- @include('Site.partail.slider') --}}

    <section class="text-page">
        <div class="gap top-spac60">
            <div class="fixed-bg"></div>
            <div class="container">
                <div class="sec-title text-center">
                    <div class="sec-title-inner">
                        <h3>{{ $data->name }}</h3>
                    </div>
                </div>
                <div class="serv-wrap">
                    <div class="row">

                        {{-- عرض رسالة النجاح --}}
                        @if (session('success'))
                            <div id="success-alert" class="alert alert-success text-end">
                                {{ session('success') }}
                            </div>
                        @endif


                        {{-- عرض رسالة خطأ عامة --}}
                        @if ($errors->any())
                            <div class="alert alert-danger text-end">
                                يوجد أخطاء في البيانات المدخلة. الرجاء مراجعتها.
                            </div>
                        @endif


                        @if ($data->id == 4)
                            <div class="col-12">
                                <form action="{{ route('job.apply') }}" method="POST" enctype="multipart/form-data"
                                    class="p-4 border rounded shadow-sm bg-light" dir="rtl">
                                    @csrf

                                    {{-- حقل الاسم الكامل --}}
                                    <div class="mb-3 text-right">
                                        <label for="full_name" class="form-label">الاسم كامل</label>
                                        <input type="text" class="form-control text-right" id="full_name"
                                            name="full_name" value="{{ old('full_name') }}" required>
                                        @error('full_name')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- حقل المؤهل العلمي --}}
                                    <div class="mb-3 text-right">
                                        <label for="education" class="form-label">المؤهل العلمي</label>
                                        <input type="text" class="form-control text-right" id="education"
                                            name="education" value="{{ old('education') }}" required>
                                        @error('education')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- حقل العمر --}}
                                    <div class="mb-3 text-right">
                                        <label for="age" class="form-label">العمر</label>
                                        <input type="number" class="form-control text-right" id="age" name="age"
                                            value="{{ old('age') }}" required>
                                        @error('age')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- حقل سنوات الخبرة --}}
                                    <div class="mb-3 text-right">
                                        <label for="experience" class="form-label">سنوات الخبرة</label>
                                        <input type="number" class="form-control text-right" id="experience"
                                            name="experience" value="{{ old('experience') }}" required>
                                        @error('experience')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- حقل السيرة الذاتية --}}
                                    <div class="mb-3 text-right">
                                        <label for="cv" class="form-label">السيرة الذاتية (PDF فقط)</label>
                                        <input class="form-control" type="file" id="cv" name="cv"
                                            accept=".pdf" required>
                                        @error('cv')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- زر إرسال الطلب --}}
                                    <div class="text-right">
                                        <button type="submit" class="btn btn-primary">إرسال الطلب</button>
                                    </div>


                                </form>

                            </div>
                        @endif

                        @if ($data->id == 19)
                            <div class="col-12">

                                <h3 class="mb-4 text-center">استطلاع رأي المستفيدين وتقييمهم للأنشطة</h3>
                                <h5 class="text-center mb-4">ضمن برامج جمعية التنمية الأهلية بالخالدية بمحافظة الأفلاج</h5>


                                <form action="{{ route('survey.store') }}" method="POST"
                                    class="p-4 border rounded shadow-sm bg-light" dir="rtl">
                                    @csrf

                                    <div class="row">
                                        <div class="col-4 mb-3 text-right">
                                            <label for="full_name" class="form-label">الاسم كامل</label>
                                            <input type="text" class="form-control text-right" name="full_name"
                                                value="{{ old('full_name') }}" required>
                                            @error('full_name')
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-4 mb-3 text-right">
                                            <label for="email" class="form-label"> البريد الالكترونى </label>
                                            <input type="text" class="form-control text-right" name="email"
                                                value="{{ old('email') }}" required>
                                            @error('email')
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-4 mb-3 text-right">
                                            <label for="phone" class="form-label"> رقم الجوال </label>
                                            <input type="text" class="form-control text-right" name="phone"
                                                value="{{ old('phone') }}" required>
                                            @error('phone')
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- البرنامج المشارك فيه --}}
                                    <div class="mb-3 text-right">
                                        <label for="program" class="form-label">ما هو البرنامج الذي شاركت فيه؟</label>
                                        <select class="form-control" id="program" name="program" required>
                                            <option selected disabled>اختر البرنامج</option>
                                            <option>برنامج الأستثمار الأسري</option>
                                            <option>مركز النشاط الإجتماعي ومركز تنمية المرأة</option>
                                            <option>نادي الطفل "أشبال المستقبل"</option>
                                            <option>الملتقى الرمضاني للجميع</option>
                                            <option>الديوانية الإجتماعية للسيدات "إكرام"</option>
                                            <option>متطوعون في خدمة الحي</option>
                                        </select>
                                        @error('program')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- اسم النشاط أو الدورة --}}
                                    <div class="mb-3 text-right">
                                        <label for="activity_name" class="form-label">ما اسم النشاط أو الدورة التي تم
                                            الحضور
                                            فيها؟</label>
                                        <input type="text" class="form-control" id="activity_name"
                                            name="activity_name" value="{{ old('activity_name') }}" required>
                                        @error('activity_name')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- صفة الحضور --}}
                                    <div class="mb-3 text-right">
                                        <label for="attendance_type" class="form-label">تم حضورك لهذا النشاط أو الدورة
                                            بصفتك؟</label>
                                        <select class="form-control" id="attendance_type" name="attendance_type"
                                            required>
                                            <option selected disabled>اختر الصفة</option>
                                            <option>متطوع / متطوعة</option>
                                            <option>مشارك / مشاركة</option>
                                            <option>مدرب / مدربة</option>
                                            <option>متدرب / متدربة</option>
                                            <option>الأطفال</option>
                                        </select>
                                        @error('attendance_type')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- الأسئلة التقييمية --}}
                                    @php
                                        $questions = [
                                            'ما مدى استفادتك من هذا النشاط أو الدورة؟' => [
                                                'ممتاز',
                                                'جيدة',
                                                'متوسطة',
                                                'ضعيفة',
                                            ],
                                            'ما مدى الإلمام بجميع المحاور و الأهداف المطروحة؟' => [
                                                'ممتاز',
                                                'جيدة',
                                                'متوسطة',
                                                'ضعيفة',
                                            ],
                                            'هل وقت الحضور كان مناسب لك؟' => ['نعم', 'لا', 'ربما'],
                                            'كم تقييمك لجودة البرامج المقامة بالجمعية؟' => [
                                                'ممتاز',
                                                'جيدة',
                                                'متوسطة',
                                                'ضعيفة',
                                            ],
                                            'كيف كانت تجربتك في الأنشطة و الدورات التي نظمتها الجمعية؟' => [
                                                'ممتاز',
                                                'جيدة',
                                                'متوسطة',
                                                'ضعيفة',
                                            ],
                                            'هل كانت المعلومات المقدمة من الجمعية حول البرامج واضحة وسهلة الفهم؟' => [
                                                'نعم',
                                                'لا',
                                                'ربما',
                                            ],
                                            'إلى أي مدى تشعر بأن البرامج المقدمة من الجمعية تلبي اهتماماتك واحتياجاتك؟' => [
                                                'ممتاز',
                                                'جيدة',
                                                'متوسطة',
                                                'ضعيفة',
                                            ],
                                            'كيف تقيم سهولة الوصول إلى الخدمات و الأنشطة في الجمعية؟' => [
                                                'ممتاز',
                                                'جيدة',
                                                'متوسطة',
                                                'ضعيفة',
                                            ],
                                            'هل ترى أن الأنشطة التي تقدمها الجمعية تسهم في تطوير مهاراتك الاجتماعية أو الثقافية أو الاستثمارية؟' => [
                                                'نعم',
                                                'لا',
                                                'ربما',
                                            ],
                                            'هل ترى أن مكان الأنشطة بالجمعية مهيأ جيداً؟' => ['نعم', 'لا', 'ربما'],
                                        ];
                                    @endphp

                                    @foreach ($questions as $question => $options)
                                        <div class="mb-3 text-right">
                                            <label class="form-label">{{ $question }}</label>
                                            <select class="form-control" name="responses[{{ $question }}]" required>
                                                <option selected disabled>اختر الإجابة</option>
                                                @foreach ($options as $option)
                                                    <option {{ old("responses.$question") == $option ? 'selected' : '' }}>
                                                        {{ $option }}
                                                    </option>
                                                @endforeach

                                            </select>
                                            @error("responses.$question")
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                            @enderror

                                        </div>
                                    @endforeach

                                    <div class="text-right mt-4">
                                        <button type="submit" class="btn btn-primary">إرسال التقييم</button>
                                    </div>
                                </form>
                            </div>

                        @endif

                        <div class="col-lg-12" dir="rtl" class="text">
                            {!! $data->text!!}
                        </div>

                            {{-- <div class="col-lg-12" dir="rtl" class="text">
                                <div class="team-wrap2 text-center remove-ext3">
                                    <div class="row">
                                        @foreach ($files as $file)
                                            <div class="col-lg-4">
                                                <div class="team-box2">
                                                    <img src="{{ asset('uploads/files/' . $file->src) }}"
                                                        style="width: 111px;height: 111px;" alt="team-img2-1.jpg">
                                                    <div class="team-info2">
                                                        <h4> {{ $file->title }} </h4>
                                                        <p>{{ $file->description }}</p>
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                        @endforeach

                                        @if ($parentFiles)

                                            @foreach ($parentFiles as $parentFile)
                                                <div class="col-lg-4">
                                                    <div class="team-box2">
                                                        <div class="data-html">
                                                            {!! $parentFile->text !!}
                                                        </div>
                                                        @if ($parentFile->url)
                                                            <a href="{{ $parentFile->url }}"
                                                                target="_blank">{{ $parentFile->url }}</a>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach
                                        @endif

                                    </div>
                                </div>
                            </div> --}}
                            
                    </div>
                </div><!-- Serv Wrap -->
            </div>
        </div>
    </section>
@endsection

<script>
    setTimeout(function() {
        let alert = document.getElementById('success-alert');
        if (alert) {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500); // إزالة العنصر بعد الاختفاء
        }
    }, 5000); // 5000 ملي ثانية = 5 ثواني
</script>
