<?php

namespace App\Services;

use Elliptic\EC;
use Illuminate\Support\Str;
use InvalidArgumentException;

class WalletService
{
    private CryptoService $crypto;

    public function __construct(CryptoService $crypto)
    {
        $this->crypto = $crypto;
    }

    /**
     * Генерация "HD-кошелька" для pet-проекта
     * Мнемоника упрощённая + derivation на основе приватного ключа
     */
    public function generateWallet(int $wordCount = 12): array
    {
        if (!in_array($wordCount, [12, 24])) {
            throw new InvalidArgumentException('Только 12 или 24 слова');
        }

        // Упрощённая мнемоника
        $words = [];
        for ($i = 0; $i < $wordCount; $i++) {
            $words[] = Str::random(7);
        }
        $mnemonic = implode(' ', $words);

        // Seed — упрощённо
        $seed = hash('sha256', $mnemonic . 'pet-project-salt');

        // Мастер-приватный
        $masterPriv = hash('sha256', $seed);

        // Упрощённый derivation (последовательный хэш)
        $currentPriv = $masterPriv;
        $path = "m/44'/0'/0'/0/0";
        $segments = explode('/', trim($path, 'm/'));

        foreach ($segments as $segment) {
            $hardened = str_ends_with($segment, "'");
            $idx = (int) str_replace("'", '', $segment);

            // Здесь можно улучшить: добавить chain code, но пока оставим просто
            $data = $currentPriv . ($hardened ? 'hard' : '') . $idx;
            $currentPriv = hash('sha256', $data);
        }

        $privateKey = $currentPriv; // 64 hex символа — подходит для secp256k1

        // Получаем публичный ключ из derived приватного
        $publicKey = $this->crypto->getPublicFromPrivate($privateKey);

        // Адрес — упрощённый (можно потом сделать похожим на BTC)
        $address = 'sim-' . substr($publicKey, -20);

        return [
            'mnemonic'     => $mnemonic,
            'path'         => $path,
            'private_key'  => $privateKey,
            'public_key'   => $publicKey,
            'address'      => $address,
        ];

        // mnemonic — строка из 12 или 24 случайных слов (у тебя это просто Str::random, не BIP39).
        // path — фиксированный путь m/44'/0'/0'/0/0.
        // private_key — 64-символьная hex-строка (sha256 от seed и псевдо-derivation).
        // public_key — публичный ключ, полученный из private_key через CryptoService.
        // address — строка вида sim-xxxxxxxxxxxxxxxxxxxx, где это последние 20 символов публичного ключа.
    }
}