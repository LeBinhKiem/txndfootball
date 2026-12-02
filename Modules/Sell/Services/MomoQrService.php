<?php

namespace Modules\Sell\Services;

class MomoQrService
{
    public const ACCOUNT_NUMBER = '0338390322';
    private const BANK_BIN = '971025';

    public static function reference(int $orderId): string
    {
        return 'TXND' . $orderId;
    }

    public static function payload(int $orderId, int $amount): string
    {
        if ($orderId < 1 || $amount < 1) {
            throw new \InvalidArgumentException('Đơn hàng và số tiền phải lớn hơn 0.');
        }

        $account = self::tlv('00', self::BANK_BIN) . self::tlv('01', self::ACCOUNT_NUMBER);
        $merchant = self::tlv('00', 'A000000727')
            . self::tlv('01', $account)
            . self::tlv('02', 'QRIBFTTA');

        $payload = self::tlv('00', '01')
            . self::tlv('01', '12')
            . self::tlv('38', $merchant)
            . self::tlv('53', '704')
            . self::tlv('54', (string) $amount)
            . self::tlv('58', 'VN')
            . self::tlv('62', self::tlv('08', self::reference($orderId)))
            . '6304';

        return $payload . sprintf('%04X', self::crc16($payload));
    }

    private static function tlv(string $tag, string $value): string
    {
        return $tag . sprintf('%02d', strlen($value)) . $value;
    }

    private static function crc16(string $value): int
    {
        $crc = 0xFFFF;
        for ($i = 0; $i < strlen($value); $i++) {
            $crc ^= ord($value[$i]) << 8;
            for ($bit = 0; $bit < 8; $bit++) {
                $crc = ($crc & 0x8000) ? (($crc << 1) ^ 0x1021) & 0xFFFF : ($crc << 1) & 0xFFFF;
            }
        }

        return $crc;
    }
}
