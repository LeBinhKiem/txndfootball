<?php

namespace Modules\Base\Helpers\Classics;

class PaginateHelper
{
    public static function show($items)
    {
        return ' <div>Hiển thị ' . ($items->firstItem() ?? 0) . ' - ' . ($items->lastItem() ?? 0) . ' / ' . $items->total() . ' bản ghi</div>';
    }

    public static function paginate($items, $quering = '')
    {
        return '<div class="admin-pagination">'
            . self::show($items)
            . $items->appends($quering)->render()
            . '</div>';
    }
}
