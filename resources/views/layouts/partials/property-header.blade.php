<div id="page-header" style="background:#22283c @if($header_file) url('{{ asset('investment/header/'.$header_file) }}') no-repeat top center;background-size:cover @endif">
    <div class="container">
        <div class="row">
            <div class="col-12 d-flex align-items-end justify-content-center">
                <div class="page-header-content">
                    <div>
                        <h1>{{ $title }}</h1>
                        @include('layouts.partials.breadcrumbs', ['items' => $items, 'title' => $title])
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
