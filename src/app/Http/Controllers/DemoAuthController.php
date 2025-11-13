<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Comment;
use App\Models\Like;
use App\Models\ChatMessage;
use App\Models\Item;

class DemoAuthController extends Controller
{
    public function demoLogin()
    {
        $demoUser = User::where('email', 'demo@example.com')->first();

        if (!$demoUser) {
            return redirect()->route('login')->withErrors(['error' => 'デモユーザーが見つかりません']);
        }

        // デモユーザーが手動で追加したデータだけ削除
        Comment::where('user_id', $demoUser->id)->delete();
        Like::where('user_id', $demoUser->id)->delete();

        // チャットメッセージを全削除（初期データも含む）
        $demoItemIds = Item::where('user_id', $demoUser->id)->pluck('id');
        ChatMessage::whereIn('item_id', $demoItemIds)->delete();

        // ★プロフィール情報もリセット★
        $demoUser->update([
            'name' => 'デモユーザー',
        ]);

        $demoUser->profile->update([
            'img_url' => 'img/default-profile.png',
            'postcode' => '000-0000',
            'address' => 'サンプル県サンプル市テスト町1-1-1',
            'building' => 'デモビル101号室',
        ]);


        // ログイン処理
        Auth::login($demoUser);

        return redirect()->route('index');
    }
}