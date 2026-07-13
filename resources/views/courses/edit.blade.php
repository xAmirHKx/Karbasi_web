Amirhossein, [7/3/2026 3:24 AM]
<x-app-layout>

<div class="container py-4">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow-sm border-0">

                <div class="card-header">

                    <h4 class="mb-0">
                        ویرایش دوره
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

                    <form action="{{ route('courses.update',$course) }}" method="POST">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">

                            <label class="form-label">

                                عنوان دوره

                            </label>

                            <input
                                type="text"
                                name="title"
                                value="{{ old('title',$course->title) }}"
                                class="form-control">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                دسته بندی

                            </label>

                            <select
                                name="category_id"
                                class="form-select">

                                @foreach($categories as $category)

                                    <option
                                        value="{{ $category->id }}"
                                        {{ $course->category_id==$category->id ? 'selected' : '' }}>

                                        {{ $category->name }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                مدرس

                            </label>

                            <input
                                type="text"
                                name="instructor"
                                value="{{ old('instructor',$course->instructor) }}"
                                class="form-control">

                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">

                                    مدت

                                </label>

                                <input
                                    type="number"
                                    name="duration"
                                    value="{{ old('duration',$course->duration) }}"
                                    class="form-control">

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">

                                    سطح

                                </label>

                                <input
                                    type="text"
                                    name="level"
                                    value="{{ old('level',$course->level) }}"
                                    class="form-control">

                            </div>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                قیمت

                            </label>

Amirhossein, [7/3/2026 3:24 AM]
<input
                                type="number"
                                name="price"
                                value="{{ old('price',$course->price) }}"
                                class="form-control">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                توضیح کوتاه

                            </label>

                            <input
                                type="text"
                                name="short_description"
                                value="{{ old('short_description',$course->short_description) }}"
                                class="form-control">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                توضیحات

                            </label>

                            <textarea
                                name="description"
                                rows="5"
                                class="form-control">{{ old('description',$course->description) }}</textarea>

                        </div>

                        <div class="mb-4">

                            <label class="form-label">

                                تصویر

                            </label>

                            <input
                                type="text"
                                name="thumbnail"
                                value="{{ old('thumbnail',$course->thumbnail) }}"
                                class="form-control">

                        </div>

                        <div class="row">

                            <div class="col-md-6">

                                <button class="btn btn-success w-100">

                                    ذخیره تغییرات

                                </button>

                            </div>

                            <div class="col-md-6">

                                <a href="{{ route('courses.index') }}"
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