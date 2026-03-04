<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\CryptoService;
use InvalidArgumentException;

class CryptoServiceTest extends TestCase
{
    private CryptoService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new CryptoService();
    }

    /** @test */
    public function test_it_generates_valid_key_pair()
    {
       $keys = $this->service->generateKeys();

        $this->assertIsString($keys['private']);
        $this->assertIsString($keys['public']);

        // Длина приватного ключа — 64 hex символа (256 бит)
        $this->assertEquals(64, strlen($keys['private']));
        $this->assertMatchesRegularExpression('/^[0-9a-f]{64}$/i', $keys['private']);

        // Сжатый публичный ключ — 130 или 66 hex символов (04 + 64 или 02/03 + 64)
        $this->assertTrue(
            strlen($keys['public']) === 130 || strlen($keys['public']) === 66,
            'Public key должен быть либо несжатым (130), либо сжатым (66) hex'
        );
        $this->assertMatchesRegularExpression('/^[0-9a-f]{66,130}$/i', $keys['public']);
    }

    /** @test */
    public function test_sign_and_verify_round_trip_works(): void
    {
        $keys = $this->service->generateKeys();

        $message = 'Тестовое сообщение для подписи ' . random_bytes(8);

        $signature = $this->service->sign($message, $keys['private']);

        $this->assertIsString($signature);
        $this->assertGreaterThan(100, strlen($signature));

        $isValid = $this->service->verify($message, $signature, $keys['public']);

        $this->assertTrue($isValid, 'Подпись должна быть валидной для оригинального сообщения');
    }

    /** @test */
    public function test_verify_fails_with_wrong_message(): void
    {
        $keys = $this->service->generateKeys();
        $message = 'Оригинальное сообщение';
        $wrongMessage = 'Другое сообщение';

        $signature = $this->service->sign($message, $keys['private']);

        $isValid = $this->service->verify($wrongMessage, $signature, $keys['public']);

        $this->assertFalse($isValid, 'Подпись не должна проходить проверку для изменённого сообщения');
    }

    /** @test */
    public function test_verify_fails_with_wrong_public_key(): void
    {
        $keys1 = $this->service->generateKeys();
        $keys2 = $this->service->generateKeys(); // другой ключ

        $message = 'Важное сообщение';
        $signature = $this->service->sign($message, $keys1['private']);

        $isValid = $this->service->verify($message, $signature, $keys2['public']);

        $this->assertFalse($isValid, 'Подпись не должна проходить проверку с чужим публичным ключом');
    }

    /** @test */
    public function test_it_throws_on_invalid_private_key_format_when_signing(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->service->sign('test', 'это не hex ключ');
    }

    /** @test */
    public function test_it_throws_on_invalid_public_key_format_when_verifying(): void
    {
        $keys = $this->service->generateKeys();
        $signature = $this->service->sign('test', $keys['private']);

        $this->expectException(InvalidArgumentException::class); 

        $this->service->verify('test', $signature, 'неправильный_публичный_ключ');
    }
}