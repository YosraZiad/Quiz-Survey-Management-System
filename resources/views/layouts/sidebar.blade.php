<!-- resources/views/layouts/sidebar.blade.php -->
<div class="bg-light border-end vh-100" style="width: 220px;">
    <div class="sidebar-sticky p-3">
        <h4 class="mb-4">Menu</h4>
        <ul class="nav flex-column">
            <li class="nav-item mb-2">
                <a class="nav-link d-flex align-items-center" href="{{ url('/') }}">
                    <span class="me-2">🏠</span> Home
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link d-flex align-items-center" href="{{ route('quizzes-surveys.index') }}">
                    <span class="me-2">📊</span> Quizzes & Surveys
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link d-flex align-items-center" href="{{ route('questions.index') }}">
                    <span class="me-2">❓</span> Questions
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link d-flex align-items-center" href="{{ route('answers.index') }}">
                    <span class="me-2">📝</span> Answers
                </a>
            </li>
            <!-- أضف روابط أخرى هنا حسب الحاجة -->
        </ul>
    </div>
</div>
