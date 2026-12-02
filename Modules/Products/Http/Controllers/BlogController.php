<?php

namespace Modules\Products\Http\Controllers;

use App\Http\Controllers\Controller;
use Dinhthang\FileUploader\Services\FileUploaderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\Accounts\Models\Enums\AdminEnum;
use Modules\Base\Http\Traits\FilterBuilderTrait;
use Modules\Base\Models\Comment;
use Modules\Products\Http\Requests\BlogRequest;
use Modules\Products\Models\BLogs;
use Modules\Products\Services\BlogArticlePresentation;
use Modules\Products\Services\BlogService;

class BlogController extends Controller
{
    private $blogServ;
    use FilterBuilderTrait;

    public function __construct(BlogService $blogService)
    {
        $this->blogServ = $blogService;
    }

    public function index(Request $request)
    {
        $this->setFilter($request, "id", "=");
        $this->setFilter($request, "admin_id", "=");
        $this->setFilter($request, "status", "=");
        $this->setFilter($request, "blog_category_id", "=");
        $this->setFilter($request, "title", "like");
        $this->setOrder($request, "updated_at");

        $filters = $this->getFilter();
        $orders = $this->getOrder();

        $dataView = $this->blogServ->getDataIndex($filters, $orders);
        $dataView["query"] = $request->query();

        return view("products::pages.blogs.index")->with($dataView);
    }

    public function create()
    {
        $viewData = $this->blogServ->getDataForm();;
        return view("products::pages.blogs.create")->with($viewData);
    }

    public function edit($id)
    {
        $viewData           = $this->blogServ->getDataForm();;
        $item               = $this->blogServ->findByIdWith($id);
        $viewData["item"]   = $item;
        $adminBlog          = $item->admin;
        $adminCurrent       = get_admin();

        if ($adminBlog->id != $adminCurrent->id && $adminCurrent->permission != AdminEnum::SUPER_ADMIN) {
            toastr()->warning("Bạn không có quyền sửa bài viết của người khác");
            return redirect()->route("get.blog.index");
        }

        return view("products::pages.blogs.edit")->with($viewData);
    }

    public function store(BlogRequest $request)
    {
        $data = $request->except("_token", "rdo_option");
        $data["admin_id"] = get_admin_id();

        if ($request->has("logo")) {
            $data["logo"] = FileUploaderService::getInstance()
                ->uploadOnlyFile($request->logo)
                ->getUrlFileUpload()["data"];
        }

        if (!empty($request->tag)) {
            $data["tag"] = $this->__renderTag($request->tag);
        }

        $data["slug"] = Str::slug($data["title"]);

        $reponse = $this->blogServ->insert($data);

        if ($reponse) {
            toastr()->success('Đã thêm bài viết.');
        } else {
            toastr()->error('Không thể thêm bài viết. Vui lòng thử lại.');
        }

        if ($request->rdo_option == 1) {
            return redirect()->route("get.blog.index");
        }

        return redirect()->back();
    }

    public function update(BlogRequest $request)
    {
        $data = $request->except("_token", "rdo_option", "id");
        $id = $request->id;
        $data["admin_id"] = get_admin_id();

        if ($request->has("logo")) {
            $data["logo"] = FileUploaderService::getInstance()
                ->uploadOnlyFile($request->logo)
                ->getUrlFileUpload()["data"];
        }

        if (!empty($request->tag)) {
            $data["tag"] = $this->__renderTag($request->tag);
        }
        $data["slug"] = Str::slug($data["title"]);

        $reponse = $this->blogServ->updateByID($id, $data);

        if ($reponse) {
            toastr()->success('Đã cập nhật bài viết.');
        } else {
            toastr()->error('Không thể cập nhật bài viết. Vui lòng thử lại.');
        }

        if ($request->rdo_option == 1) {
            return redirect()->route("get.blog.index");
        }

        return redirect()->back();
    }

    private function __renderTag($tag) {
        $tags = json_decode($tag, true);
        $tagString = "";
        foreach ($tags as $tag) {
            $tagString .= $tag["value"] . "|";
        }

        return rtrim($tagString, "|");
    }

    public function delete(Request $request)
    {
        $id             = $request->id;
        $item           = $this->blogServ->findByIdWith($id);
        $adminBlog      = $item->admin;
        $adminCurrent   = get_admin();

        if ($adminBlog->id != $adminCurrent->id && $adminCurrent->permission != AdminEnum::SUPER_ADMIN) {
            toastr()->warning("Bạn không có quyền xóa bài viết của người khác");
            return redirect()->route("get.blog.index");
        }

        $status = $this->blogServ->deleteByID($id);

        if ($status) {
            toastr()->success('Đã xóa bài viết.');
        } else {
            toastr()->error('Không thể xóa bài viết. Vui lòng thử lại.');
        }

        return redirect()->back();
    }

    public function search(Request $request)
    {
        $this->setFilter($request, "tag", "like", "");
        $this->setFilter($request, "blog_category_id", "=");
        $this->setFilter([], "status", "=", 1);
        $this->setOrder($request, "created_at");

        $filters = $this->getFilter();
        $orders  = $this->getOrder();
        $query = $request->query();
        $items = $this->blogServ->getAllWith($filters, $orders, ["admin", "blogCategory"]);
        $blogCategories = $this->blogServ->getBlogCategoríes();
        $viewData = [
            "items" => $items,
            "blogCategories" => $blogCategories,
            "query" => $query,
        ];

        return view("products::pages.blogs.search")->with($viewData);
    }
    public function detail(Request $request, $slug)
    {
        $item = BLogs::published()->with(['admin', 'blogCategory'])->where('slug', $slug)->firstOrFail();

        return $this->renderArticle($request, $item, false);
    }

    public function preview(Request $request, $id)
    {
        abort_if(get_admin()->status == AdminEnum::STATUS_UN_ACTIVE, 403);
        $item = BLogs::published()->with(['admin', 'blogCategory'])->findOrFail($id);

        return $this->renderArticle($request, $item, true);
    }

    private function renderArticle(Request $request, BLogs $item, bool $adminView)
    {
        $articleComments = Comment::where('blog_id', $item->id);
        $targetId = filter_var($request->query('comment'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $target = $targetId ? (clone $articleComments)->find($targetId) : null;
        $comments = (clone $articleComments)->whereNull('thread_id')
            ->with(['user:id,name,full_name,logo', 'adminAuthor:id,name,logo',
                'replies.user:id,name,full_name,logo', 'replies.adminAuthor:id,name,logo'])
            ->orderByDesc('id')->paginate(Comment::THREADS_PER_PAGE, ['*'], 'page', $target ? $target->threadPage() : null)
            ->fragment('comments');

        if ($comments->currentPage() > $comments->lastPage()) {
            return redirect(Comment::discussionUrl($item, $adminView));
        }

        $commentCount = (clone $articleComments)->visible()->count();
        $visibleIds = $comments->getCollection()->flatMap(static fn ($thread) => $thread->replies->concat([$thread]))
            ->filter(static fn ($comment) => !$comment->deleted_at)->pluck('id')->all();
        $reactionCounts = $visibleIds ? Comment::reactionCounts($visibleIds) : collect();
        $memberId = $adminView ? null : get_user_id();
        $memberReactions = $visibleIds && $memberId ? DB::table('comment_reactions')
            ->whereIntegerInRaw('comment_id', $visibleIds)->where('user_id', $memberId)->pluck('reaction', 'comment_id') : collect();
        $viewData = compact('item', 'comments', 'commentCount', 'target', 'reactionCounts', 'memberReactions', 'adminView');
        if ($request->header('X-Article-Comments') === '1') {
            return response()->view('base::layouts.includes.inc_comment', $viewData, 200, [
                'Cache-Control' => 'no-store, private',
                'Vary' => 'X-Article-Comments',
            ]);
        }

        $viewData += BlogArticlePresentation::describe($item);
        if ($adminView) {
            $viewData['previewBody'] = BlogArticlePresentation::previewBody($viewData['body'], $viewData['canonicalUrl']);
            return response()->view('products::pages.blogs.preview', $viewData, 200, [
                'Cache-Control' => 'no-store, private',
                'Vary' => 'X-Article-Comments',
            ]);
        }

        $viewData['related'] = BLogs::published()
            ->where('id', '!=', $item->id)
            ->orderByRaw('CASE WHEN blog_category_id = ? THEN 0 ELSE 1 END', [$item->blog_category_id])
            ->latest('created_at')->orderByDesc('id')
            ->limit(3)->get(['title', 'slug', 'logo', 'created_at']);

        return response()->view('products::pages.blogs.blog_detail', $viewData, 200, ['Vary' => 'X-Article-Comments']);
    }
}
