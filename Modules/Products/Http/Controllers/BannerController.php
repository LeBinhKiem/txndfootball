<?php

namespace Modules\Products\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Modules\Products\Models\Banner;
use RuntimeException;
use Throwable;

class BannerController extends Controller
{
    public function index()
    {
        return view('products::pages.banners.index', [
            'banners' => Banner::inDisplayOrder()->paginate(15),
        ]);
    }

    public function create()
    {
        return view('products::pages.banners.form', ['banner' => new Banner()]);
    }

    public function store(Request $request)
    {
        $this->saveBanner($request);

        toastr()->success('Đã thêm banner.');
        return redirect()->route('get.banners.index');
    }

    public function edit(Banner $banner)
    {
        return view('products::pages.banners.form', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $this->saveBanner($request, $banner);

        toastr()->success('Đã cập nhật banner.');
        return redirect()->route('get.banners.index');
    }

    public function destroy(Banner $banner)
    {
        $imagePath = DB::transaction(function () use ($banner) {
            $current = Banner::query()->lockForUpdate()->findOrFail($banner->id);
            $current->delete();

            return $current->image_path;
        });

        $this->removeImage($imagePath);

        toastr()->success('Đã xóa banner.');
        return redirect()->route('get.banners.index');
    }

    private function saveBanner(Request $request, ?Banner $banner = null): void
    {
        $data = $request->validate([
            'alt_text' => ['required', 'string', 'max:200'],
            'alt_text_en' => ['nullable', 'string', 'max:200'],
            'sort_order' => ['required', 'integer', 'between:0,9999'],
            'is_visible' => ['required', 'boolean'],
            'image' => [$banner ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'alt_text.required' => 'Vui lòng nhập mô tả ảnh tiếng Việt.',
            'alt_text.string' => 'Mô tả ảnh tiếng Việt phải là văn bản.',
            'alt_text.max' => 'Mô tả ảnh tiếng Việt tối đa 200 ký tự.',
            'alt_text_en.string' => 'Mô tả ảnh tiếng Anh phải là văn bản.',
            'alt_text_en.max' => 'Mô tả ảnh tiếng Anh tối đa 200 ký tự.',
            'sort_order.*' => 'Thứ tự hiển thị phải là số nguyên từ 0 đến 9999.',
            'is_visible.*' => 'Vui lòng chọn trạng thái hiển thị.',
            'image.required' => 'Vui lòng chọn ảnh banner.',
            'image.image' => 'Ảnh banner phải là tệp hình ảnh hợp lệ.',
            'image.mimes' => 'Vui lòng chọn ảnh dạng JPG, PNG hoặc WebP.',
            'image.max' => 'Ảnh banner không được vượt quá 5 MB.',
            'image.uploaded' => 'Không tải được ảnh lên. Vui lòng thử lại với ảnh dưới 5 MB.',
        ]);

        $image = $data['image'] ?? null;
        unset($data['image']);
        $newPath = $image ? $image->store('banners', 'public') : null;

        if ($image && !$newPath) {
            throw ValidationException::withMessages(['image' => 'Không lưu được ảnh banner. Vui lòng thử lại.']);
        }

        try {
            $previousPath = DB::transaction(function () use ($banner, $data, $newPath) {
                $current = $banner ? Banner::query()->lockForUpdate()->findOrFail($banner->id) : new Banner();
                $previousPath = $current->image_path;
                $current->fill($data);

                if ($newPath) {
                    $current->image_path = $newPath;
                }

                $current->save();

                return $previousPath;
            });
        } catch (Throwable $exception) {
            $this->removeImage($newPath);
            throw $exception;
        }

        if ($newPath) {
            $this->removeImage($previousPath);
        }
    }

    private function removeImage(?string $path): void
    {
        if (!$path || !preg_match('~\Abanners/[a-zA-Z0-9]+\.(?:jpe?g|png|webp)\z~', $path)) {
            return;
        }

        try {
            $disk = Storage::disk('public');
            if (!$disk->delete($path) && $disk->exists($path)) {
                report(new RuntimeException('Could not remove banner image: ' . $path));
            }
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
