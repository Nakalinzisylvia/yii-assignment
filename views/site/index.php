<?php
$this->title = 'Home';
?>

<div class="text-center py-5">
    <h1 class="display-5 fw-bold mb-3">Yii2 Assignment</h1>
    <p class="lead text-muted mb-5">Three tasks demonstrating Yii2 fundamentals: authentication, database-driven features, and SQL concurrency.</p>

    <div class="row g-4 justify-content-center">
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body text-center p-4">
                    <div class="display-6 mb-3 text-primary"><i class="bi bi-shield-lock"></i></div>
                    <h5 class="card-title">Task 1: Login Screen</h5>
                    <p class="card-text text-muted">Responsive login form with validation, Remember Me, and session management.</p>
                    <a href="/site/login" class="btn btn-primary mt-2"><i class="bi bi-box-arrow-in-right me-1"></i>Go to Login</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body text-center p-4">
                    <div class="display-6 mb-3 text-success"><i class="bi bi-link-45deg"></i></div>
                    <h5 class="card-title">Task 2: URL Shortener</h5>
                    <p class="card-text text-muted">Generate short URLs, redirect visitors, and track how many times each link has been visited.</p>
                    <a href="/url-shortener" class="btn btn-success mt-2"><i class="bi bi-scissors me-1"></i>Shorten URLs</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body text-center p-4">
                    <div class="display-6 mb-3 text-warning"><i class="bi bi-list-task"></i></div>
                    <h5 class="card-title">Task 3: Job Queue</h5>
                    <p class="card-text text-muted">PostgreSQL-backed job queue with priority processing and row-level locking via stored procedures.</p>
                    <a href="/queue" class="btn btn-warning mt-2"><i class="bi bi-gear me-1"></i>View Queue</a>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-5 p-4 bg-light rounded">
        <h6 class="text-muted">Demo Credentials</h6>
        <code>admin / admin123</code> &nbsp;or&nbsp; <code>demo / demo123</code>
    </div>
</div>
