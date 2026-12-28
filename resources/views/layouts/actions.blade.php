<div class="d-flex justify-content-center gap-1">
    <a href="{{ $editUrl }}" class="btn btn-warning btn-sm" title="Edit data">
        <i class="bi bi-pencil-square" aria-hidden="true"></i> Edit
    </a>
    @if($deleteUrl)
        <form action="{{ $deleteUrl }}" method="POST" class="m-0"
              data-confirm="{{ $confirm }}" onsubmit="return confirm(this.dataset.confirm)">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm" title="Hapus data">
                <i class="bi bi-trash" aria-hidden="true"></i> Hapus
            </button>
        </form>
    @endif
</div>
