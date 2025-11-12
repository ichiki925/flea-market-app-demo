<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DemoAuthController extends Controller
{
    public function demoLogin()
    {
        // デモユーザーを取得または作成
        $demoUser = User::where('email', 'demo@example.com')->first();

        if (!$demoUser) {
            // デモユーザーが存在しない場合は作成
            $demoUser = User::create([
                'name' => 'デモユーザー',
                'email' => 'demo@example.com',
                'password' => bcrypt('demo12345'), // 実際には使用されない
                'email_verified_at' => now(),
            ]);
        }

        // ログイン処理
        Auth::login($demoUser);

        return redirect()->route('index');
    }
}