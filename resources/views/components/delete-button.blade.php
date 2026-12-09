@props(['action', 'message' => 'Yakin ingin menghapus data ini?'])

<form action="{{ $action }}" method="POST" class="d-inline" onsubmit="return confirm('{{ $message }}')">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
        <i class="bi bi-trash"></i>
    </button>
</form>