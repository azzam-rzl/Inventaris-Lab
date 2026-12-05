<div class="app-actions">
    <a href="{{ $editUrl }}" class="btn btn-sm btn-outline-primary">Edit</a>

    <form action="{{ $deleteUrl }}" method="POST" onsubmit="return confirm('Hapus data ini?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
    </form>
</div>
