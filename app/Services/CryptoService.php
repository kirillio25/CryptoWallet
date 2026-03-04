<?php

namespace App\Services;

use Elliptic\EC;
use InvalidArgumentException;

class CryptoService
{
   private $ec;

    public function __construct() {
        $this->ec = new EC('secp256k1');
    }

    /**
     * Генерация пары ключей (приватный и публичный)
     * @return array ['private' => hex-строка приватного ключа, 'public' => hex-строка публичного ключа]
     */
    public function generateKeys() {
        $keyPair = $this->ec->genKeyPair();

        return [
            'private' => $keyPair->getPrivate('hex'),
            'public' => $keyPair->getPublic(true, 'hex') // Сжатый формат публичного ключа
        ];
    }

    /**
     * Создаёт публичный ключ (compressed hex) из приватного ключа hex
     *
     * @param string $privateKeyHex
     * @return string compressed public key hex
     * @throws InvalidArgumentException
     */
    public function getPublicFromPrivate(string $privateKeyHex): string
    {
        try {
            $keyPair = $this->ec->keyFromPrivate($privateKeyHex);
            return $keyPair->getPublic(true, 'hex');
        } catch (\Throwable $e) {
            throw new InvalidArgumentException('Неверный формат приватного ключа', 0, $e);
        }
    }

    /**
     * Подпись сообщения приватным ключом
     * @param string $message Сообщение для подписи (строка)
     * @param string $privateKey Приватный ключ в hex-формате
     * @return string Подпись в hex-формате (DER-encoded)
     */
    public function sign(string $message, string $privateKey) {
        try {
            $key = $this->ec->keyFromPrivate($privateKey);
        } catch (\Throwable $e) {
            throw new InvalidArgumentException('Неверный формат приватного ключа', 0, $e);
        }

        $hash = hash('sha256', $message);
        $signature = $key->sign($hash);

        return $signature->toDER('hex');
    }

    /**
     * Проверка подписи
     * @param string $message Оригинальное сообщение
     * @param string $signature Подпись в hex-формате
     * @param string $publicKey Публичный ключ в hex-формате
     * @return bool True, если подпись верна; false иначе
     */
    public function verify(string $message, string $signature, string $publicKey) {
        try {
            $key = $this->ec->keyFromPublic($publicKey, 'hex');
        } catch (\Throwable $e) {
            throw new InvalidArgumentException('Неверный формат публичного ключа', 0, $e);
        }

        $hash = hash('sha256', $message);
        return $key->verify($hash, $signature);
    }

}

// Пример использования
// $crypto = new CryptoService();

// $keys = $crypto->generateKeys();
// echo "Приватный ключ: " . $keys['private'] . PHP_EOL;
// echo "Публичный ключ: " . $keys['public'] . PHP_EOL;

// $message = "Hello, blockchain!";
// $signature = $crypto->sign($message, $keys['private']);
// echo "Подпись: " . $signature . PHP_EOL;

// $verified = $crypto->verify($message, $signature, $keys['public']);
// echo "Проверка: " . ($verified ? "Верно" : "Неверно") . PHP_EOL;