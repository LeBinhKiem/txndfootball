<?php

namespace Modules\Products\Services;

use Modules\Products\Models\Media;

class MediaService extends PublishedContentService
{
    protected $modelName = "medias";
    protected $contentModel = Media::class;


    public function getAllWith($filters = [], $orders = [], $relaytionShip = [])
    {
        $items = Media::with($relaytionShip);
        $items = $this->scopeFilterAndSort($items, $filters, $orders);
        $items = $items->paginate(20);

        return $items;
    }
    public function findByIDWith($id, $relaytionShip = [])
    {
        $item = Media::with($relaytionShip)
            ->where("id", $id)
            ->first();

        return $item;
    }
}
