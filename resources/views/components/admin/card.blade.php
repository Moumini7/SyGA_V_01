<div class="card text-white bg-{{ $bg ?? 'primary' }} shadow rounded h-100">
    <div class="card-body d-flex flex-column justify-content-between">
        <div>
            <h5 class="card-title"><i class="{{ $icon ?? 'fas fa-cube' }} me-2"></i> {{ $title }}</h5>
            <p class="card-text">{{ $text }}</p>
        </div>
        <a href="{{ $route }}" class="btn btn-light mt-2">{{ $btn }}</a>
    </div>
</div>
