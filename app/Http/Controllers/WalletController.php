<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

use App\Services\CryptoService;
use App\Services\WalletService; // или CryptoService, если ты его используешь
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    protected $walletService;

    public function __construct(WalletService $walletService)
    {
        $this->walletService = $walletService;
    }

    public function show(Request $request)
    {
        $user = $request->user();

        // dd(1);
        // Пример данных для кошелька
        $wallet = [
            'balance' => $user->wallet_balance ?? 0,
            'address' => $user->wallet_address ?? null,
        ];

        // Данныные об кошельке

        return Inertia::render('Wallet/Show', [
            'user' => $user,
            'wallet' => $wallet,
        ]);
    }

    public function createWallet(Request $request)
    {
        $user = Auth::user();

        // Проверяем, нет ли уже кошелька
        if ($user->wallet_address) {
            return redirect()->route('wallet.show')
                ->with('error', 'У вас уже есть кошелёк');
        }


        // В миграции users или отдельной таблице wallets
        // Schema::table('users', function (Blueprint $table) {
        //     $table->string('wallet_address')->nullable();
        //     $table->decimal('wallet_balance', 18, 8)->default(0);
        // });
        
        // Генерируем кошелёк
        $walletData = $this->walletService->generateWallet(12); // или 24

        // Сохраняем ТОЛЬКО публичные данные в БД
        $user->update([
            'wallet_address' => $walletData['address'],
            'wallet_balance' => 0, // или дай тестовые 100 единиц
        ]);

        // Показываем пользователю критически важные данные ОДИН РАЗ
        return Inertia::render('Wallet/Created', [
            'mnemonic'    => $walletData['mnemonic'],
            'private_key' => $walletData['private_key'], // только для демо!
            'public_key'  => $walletData['public_key'],
            'address'     => $walletData['address'],
            'warning'     => 'Сохраните мнемонику и приватный ключ! Они больше не будут показаны.'
        ]);
    }

    public function sendTransaction(Request $request)
    {

    }

    public function getTransaction(Request $request)
    {

    }
}