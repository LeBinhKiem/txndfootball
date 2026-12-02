<?php

namespace Modules\Products\Http\Controllers;

use App\Http\Controllers\Controller;
use Dinhthang\FileUploader\Services\FileUploaderService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Modules\Accounts\Models\Enums\AdminEnum;
use Modules\Base\Http\Traits\FilterBuilderTrait;
use Modules\Products\Http\Requests\MediaRequest;
use Modules\Products\Services\MediaService;

class MediaController extends Controller
{
    private $mediaService;
    use FilterBuilderTrait;

    public function __construct(MediaService $mediaService)
    {
        $this->mediaService = $mediaService;
    }

    public function index(Request $request)
    {
        $this->setFilter($request, "id", "=");
        $this->setFilter($request, "title", "like");
        $this->setOrder($request, "updated_at", "desc");

        $filters = $this->getFilter();
        $orders  = $this->getOrder();

        $items = $this->mediaService->getAllWith($filters, $orders);

        $viewData = [
            "query" => $request->query(),
            "items" => $items,
        ];

        return view("products::pages.medias.index")->with($viewData);
    }

    public function create()
    {
        $viewData = [];

        return view("products::pages.medias.create")->with($viewData);
    }

    public function edit($id)
    {
        $item = $this->mediaService->findByIDWith($id);

        if (!$item) {
            abort(404);
        }

        $viewData = [
            "item" => $item
        ];

        return view("products::pages.medias.edit")->with($viewData);
    }

    public function store(MediaRequest $request)
    {
        $status = $this->mediaService->insert($this->mediaData($request));

        if ($status) {
            toastr()->success('Đã thêm nội dung thư viện.');
        } else {
            toastr()->error('Không thể thêm nội dung thư viện. Vui lòng thử lại.');
        }

        if ($request->rdo_option == 1) {
            return redirect()->route("get.medias.index");
        }

        return redirect()->back();
    }

    public function update(MediaRequest $request)
    {
        $status = $this->mediaService->updateByID($request->id, $this->mediaData($request));

        if ($status) {
            toastr()->success('Đã cập nhật nội dung thư viện.');
        } else {
            toastr()->error('Không thể cập nhật nội dung thư viện. Vui lòng thử lại.');
        }

        if ($request->rdo_option == 1) {
            return redirect()->route("get.medias.index");
        }

        return redirect()->back();
    }

    private function mediaData(MediaRequest $request): array
    {
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            $path = FileUploaderService::getInstance()
                ->setFolder('system')
                ->uploadOnlyFile($request->file('image'))
                ->getUrlFileUpload()['data'];

            if (!$path) {
                throw ValidationException::withMessages(['image' => 'Không lưu được ảnh video. Vui lòng thử lại.']);
            }

            $data['image'] = $path;
        }

        return $data;
    }

    public function delete(Request $request)
    {
        $adminCurrent   = get_admin();

        if ($adminCurrent->permission != AdminEnum::SUPER_ADMIN) {
            toastr()->warning("Tài khoản của bạn không có quyền xóa");
            return redirect()->back();
        }

        $id     = $request->id;
        $status = $this->mediaService->deleteByID($id);

        if ($status) {
            toastr()->success('Đã xóa nội dung thư viện.');
        } else {
            toastr()->error('Không thể xóa nội dung thư viện. Vui lòng thử lại.');
        }

        return redirect()->back();
    }
}
