<x-main-layout title-page="Edit Kategori">
    <div class="row">
        <form class="card col-lg-6" action="{{ route('kategori.update', $kategori->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body">
                @include('kategori.partials._form', ['update' => true])
            </div>
        </form>
    </div>
</x-main-layout>
