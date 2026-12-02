<?php

namespace Modules\Products\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\Base\Http\Services\BaseService;
use Modules\Base\Models\MemberNotification;
use Modules\Products\Models\Media;

abstract class PublishedContentService extends BaseService
{
    protected $contentModel;

    public function insert($array = [])
    {
        return DB::transaction(function () use ($array) {
            $content = new $this->contentModel();
            $content->forceFill($array)->save();
            $this->recordPublication($content->refresh());

            return true;
        }, 3);
    }

    public function updateByID($id, $array = [])
    {
        return DB::transaction(function () use ($id, $array) {
            $content = $this->contentModel::query()->lockForUpdate()->find($id);
            if (!$content) {
                return 0;
            }

            $wasPublic = $this->isPublic($content);
            $content->forceFill($array)->save();
            if (!$wasPublic) {
                $this->recordPublication($content);
            }

            return 1;
        }, 3);
    }

    private function recordPublication(Model $content): void
    {
        if ($this->isPublic($content)) {
            MemberNotification::record($content);
        }
    }

    private function isPublic(Model $content): bool
    {
        return $content instanceof Media || (int) $content->status === 1;
    }
}
