<div class="card-body p-0 tabel-responsive">
    <table class="table tabel-striped"> 
        @isset($header)
            <thead>
                {{ $header }}
            </thead>
        @endisset

        <tbody>
            {{ $slot }}
        </tbody>
    </table>
</div>