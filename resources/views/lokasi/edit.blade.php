<x-main-layout title-page="Edit Lokasi">
    <div class="row">
        <form class="card col-lg-6" action="{{ route('lokasi.update', $lokasi->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body">
                @include('lokasi.partials._form', ['update' => true])
            </div>
        </form>
    </div>
</x-main-layout>
