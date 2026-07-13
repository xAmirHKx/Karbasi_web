@endif

                </div>

            </div>

        </div>

    </div>

    <div class="card shadow-sm border-0 mt-4">

        <div class="card-header">

            جلسات دوره

        </div>

        <div class="card-body">

            @forelse($course->lessons as $lesson)

                <div class="d-flex justify-content-between border rounded p-3 mb-2">

                    <div>

                        <strong>

                            {{ $lesson->sort_order }}

                        </strong>

                        -

                        {{ $lesson->title }}

                    </div>

                    <div>

                        {{ $lesson->duration }}

                        دقیقه

                    </div>

                </div>

            @empty

                <div class="alert alert-warning">

                    جلسه‌ای ثبت نشده است.

                </div>

            @endforelse

        </div>

    </div>

    <div class="card shadow-sm border-0 mt-4">

        <div class="card-header">

            نظرات کاربران

        </div>

        <div class="card-body">

            @forelse($course->comments as $comment)

                @if($comment->is_approved)

                    <div class="border rounded p-3 mb-3">

                        <strong>

                            {{ $comment->user->name }}

                        </strong>

                        <hr>

                        {{ $comment->comment }}

                    </div>

                @endif

            @empty

                <div class="alert alert-secondary">

                    هنوز نظری ثبت نشده است.

                </div>

            @endforelse

        </div>

    </div>

    @auth

    <div class="card shadow-sm border-0 mt-4">

        <div class="card-header">

            ثبت نظر

        </div>

        <div class="card-body">

            <form action="{{ route('courses.comment',$course) }}" method="POST">

                @csrf

                <textarea
                    name="comment"
                    class="form-control mb-3"
                    rows="5"
                    placeholder="نظر خود را بنویسید..."></textarea>

                <button class="btn btn-success w-100">

                    ثبت نظر

                </button>

            </form>

        </div>

    </div>

    @endauth

</div>

</x-app-layout>