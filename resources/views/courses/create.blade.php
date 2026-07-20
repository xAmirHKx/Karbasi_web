    @extends('layouts.app')

    @section('content')

        <div class="container py-4">

            <div class="card shadow">

                <div class="card-header bg-primary text-white">

                    <h4 class="mb-0">افزودن دوره جدید</h4>

                </div>

                <div class="card-body">

                    @if ($errors->any())

                    <div class="alert alert-danger">

                        <ul class="mb-0">

                            @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                    @endif

                    <form action="{{ route('courses.store') }}" method="POST">

                        @csrf

                        <div class="mb-3">

                            <label class="form-label">عنوان دوره</label>

                            <input type="text" name="title" class="form-control" value="{{ old('title') }}">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">دسته‌بندی</label>

                            <select name="category_id" class="form-select">

                                <option value="">انتخاب کنید</option>

                                @foreach($categories as $category)

                                <option value="{{ $category->id }}">

                                    {{ $category->name }}

                                </option>

                                @endforeach

                            </select>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">توضیح کوتاه</label>

                            <textarea name="short_description" rows="2"
                                class="form-control">{{ old('short_description') }}</textarea>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">توضیحات کامل</label>

                            <textarea name="description" rows="5" class="form-control">{{ old('description') }}</textarea>

                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">مدرس</label>

                                <input type="text" name="instructor" class="form-control" value="{{ old('instructor') }}">

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">سطح</label>

                                <select name="level" class="form-select">

                                    <option value="beginner">مقدماتی</option>

                                    <option value="intermediate">متوسط</option>

                                    <option value="advanced">پیشرفته</option>

                                </select>

                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-4 mb-3">

                                <label class="form-label">قیمت</label>

                                <input type="number" name="price" class="form-control" value="{{ old('price') }}">

                            </div>

                            <div class="col-md-4 mb-3">

                                <label class="form-label">قیمت با تخفیف</label>

                                <input type="number" name="discount_price" class="form-control"
                                    value="{{ old('discount_price') }}">

                            </div>

                            <div class="col-md-4 mb-3">

                                <label class="form-label">مدت دوره (دقیقه)</label>

                                <input type="number" name="duration" class="form-control" value="{{ old('duration') }}">

                            </div>

                        </div>

                        <div class="form-check mb-4">

                            <input class="form-check-input" type="checkbox" name="is_published" id="published">

                            <label class="form-check-label" for="published">

                                انتشار دوره

                            </label>

                        </div>

                        <button class="btn btn-success">

                            ذخیره دوره

                        </button>

                        <a href="{{ route('courses.index') }}" class="btn btn-secondary">

                            انصراف

                        </a>

                    </form>

                </div>

            </div>

        </div>

    @endsection