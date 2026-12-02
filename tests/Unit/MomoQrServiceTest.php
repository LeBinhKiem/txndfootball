<?php

namespace Tests\Unit;

use InvalidArgumentException;
use Modules\Sell\Services\MomoQrService;
use PHPUnit\Framework\TestCase;

class MomoQrServiceTest extends TestCase
{
    public function test_payload_contains_momo_recipient_order_amount_and_valid_crc(): void
    {
        $this->assertSame(
            '00020101021238540010A00000072701240006971025011003383903220208QRIBFTTA'
                . '530370454062590005802VN62110807TXND1236304809F',
            MomoQrService::payload(123, 259000)
        );
    }

    public function test_payload_rejects_an_empty_amount(): void
    {
        $this->expectException(InvalidArgumentException::class);
        MomoQrService::payload(123, 0);
    }
}
