<form action="{{ $action }}" method="POST" data-confirm="{{ $confirm ?? 'Delete this item?' }}">
    @csrf
    @method('DELETE')
    <button class="btn btn-sm btn-danger" title="Delete"><i class="fal fa-trash-alt"></i></button>
</form>
