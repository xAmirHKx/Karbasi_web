Amirhossein, [7/3/2026 7:01 AM]
<x-app-layout>

<div class="container py-4">

    <div class="row justify-content-center">

        <div class="col-lg-7">

            <div class="card shadow-sm border-0">

                <div class="card-header">

                    <h4 class="mb-0">
                        ویرایش جلسه
                    </h4>

                </div>

                <div class="card-body">

                    @if ($errors->any())

                        <div class="alert alert-danger">

                            <ul class="mb-0">

                                @foreach ($errors->all() as $error)

                                    <li>{{ $error }}</li>

                                @endforeach

                            </ul>

                        </div>

                    @endif

                    <form action="{{ route('lessons.update',$lesson) }}" method="POST">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">

                            <label class="form-label">
                                دوره
                            </label>

                            <select name="course_id" class="form-select">

                                @foreach($courses as $course)

                                    <option
                                        value="{{ $course->id }}"
                                        {{ $lesson->course_id == $course->id ? 'selected' : '' }}>

                                        {{ $course->title }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                عنوان جلسه
                            </label>

                            <input
                                type="text"
                                name="title"
                                class="form-control"
                                value="{{ old('title',$lesson->title) }}">

                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    ترتیب جلسه
                                </label>

                                <input
                                    type="number"
                                    name="order"
                                    class="form-control"
                                    value="{{ old('order',$lesson->order) }}">

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    مدت (دقیقه)
                                </label>

                                <input
                                    type="number"
                                    name="duration"
                                    class="form-control"
                                    value="{{ old('duration',$lesson->duration) }}">

                            </div>

                        </div>

                        <div class="mb-4">

                            <label class="form-label">
                                لینک ویدیو
                            </label>

                            <input
                                type="text"
                                name="video_url"
                                class="form-control"
                                value="{{ old('video_url',$lesson->video_url) }}">

                        </div>

                        <div class="row">

                            <div class="col-md-6">

                                <button
                                    type="submit"
                                    class="btn btn-success w-100">

                                    ذخیره تغییرات

Amirhossein, [7/3/2026 7:01 AM]
</button>

                            </div>

                            <div class="col-md-6">

                                <a href="{{ route('lessons.index') }}"
                                   class="btn btn-secondary w-100">

                                    انصراف

                                </a>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</x-app-layout>