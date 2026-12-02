<div class="modal fade" id="lock-{{ $item->id }}" tabindex="-1" aria-labelledby="lock-title-{{ $item->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" action="{{ route('post.user.lock') }}" method="post">
            @csrf
            <div class="modal-header">
                <h2 class="modal-title" id="lock-title-{{ $item->id }}">Khóa tài khoản</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>
            <div class="modal-body">
                <div class="mb-1">Tài khoản: <b>{{ $item->name }}</b></div>
                <input type="hidden" name="id" value="{{ $item->id }}">
                <div class="form-group mt-2">
                    <label class="form-label" for="lock-reason-{{ $item->id }}">Lý do khóa</label>
                    <textarea required id="lock-reason-{{ $item->id }}" name="reason" class="form-control" rows="4"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn btn-danger">Khóa tài khoản</button>
            </div>
        </form>
    </div>
</div>
