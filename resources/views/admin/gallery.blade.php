<x-admin-layout>

<form method="POST" enctype="multipart/form-data">
@csrf

<input type="file" name="images[]" multiple style="color:white;">

<button style="color:white;">Upload</button>
</form>

@foreach($galleries as $g)
    <img src="{{ asset('storage/'.$g->image) }}" width="100">

    <form method="POST" action="/gallery/{{ $g->id }}" style="color:white;">
        @csrf
        @method('DELETE')
        <button>Delete</button>
    </form>
@endforeach


</x-admin-layout>