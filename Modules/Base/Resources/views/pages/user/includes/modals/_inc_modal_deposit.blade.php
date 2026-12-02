<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content  p-3">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Mua xu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body ">
                <h3 class="text-success text-center"><i class="fa-solid fa-circle-check me-1 mt-3 mb-3"></i>{{ site_t('Tạo đơn mua xu thành công') }}</h3>
                <p>{{ site_t('Bạn vui lòng chuyển khoản theo nội dung bên dưới!') }}</p>
                <table class="table table-bordered">
                    <tr>
                        <td>{{ site_t('Mã đơn hàng') }}</td>
                        <td>CK1697459126</td>
                    </tr>
                    <tr>
                        <td>{{ site_t('Họ và tên') }}</td>
                        <td>Phạm Đình Thắng</td>
                    </tr>
                    <tr>
                        <td>{{ site_t('Số tiền nạp') }}</td>
                        <td>{{ site_t('550.000 xu (bao gồm vat)') }}</td>
                    </tr>
                    <tr>
                        <td>{{ site_t('Số xu khuyến mãi') }}</td>
                        <td>CK1697459126</td>
                    </tr>
                    <tr>
                        <td>{{ site_t('Phương thức thanh toán') }}</td>
                        <td>{{ site_t('Ngân hàng Agribank') }}
                            <button class="ms-2 btn btn-outline-primary"><i class="fa-regular fa-copy me-1"></i>Copy
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>STK/SDT</td>
                        <td>
                            0835787380
                            <button class="ms-2 btn btn-outline-primary"><i class="fa-regular fa-copy me-1"></i>Copy
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>{{ site_t('Chủ tài khoản') }}</td>
                        <td>Lê Bình Kiêm</td>
                    </tr>
                    <tr>
                        <td>{{ site_t('Nội dung chuyển khoản') }}</td>
                        <td>CK1697459126 nap tien
                            <button class="ms-2 btn btn-outline-primary"><i class="fa-regular fa-copy me-1"></i>Copy
                            </button>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
