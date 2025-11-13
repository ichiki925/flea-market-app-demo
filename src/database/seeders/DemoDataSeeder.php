<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Item;

class DemoDataSeeder extends Seeder
{
    public function run()
    {
        $now = now();

        // 1. デモユーザーを取得または作成
        $demoUser = User::firstOrCreate(
            ['email' => 'demo@example.com'],
            [
                'name' => 'デモユーザー',
                'email_verified_at' => $now,
                'password' => Hash::make('demo1234'),
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        // プロフィールを作成または更新
        $demoUser->profile()->updateOrCreate(
            ['user_id' => $demoUser->id],
            [
                'img_url' => 'img/default-profile.png',
                'postcode' => '000-0000',
                'address' => 'サンプル県サンプル市テスト町1-1-1',
                'building' => 'デモビル101号室',
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        // 2. 既存のユーザーを取得（UserSeederで作成されたユーザー）
        $buyers = [
            User::where('email', 'test1@example.com')->first(),
            User::where('email', 'test2@example.com')->first(),
        ];

        // 既存ユーザーのプロフィールを架空の住所に更新
        $buyers[0]->profile->update([
            'postcode' => '111-1111',
            'address' => 'ダミー県ダミー市サンプル1-2-3',
            'building' => 'サンプルマンション202',
        ]);

        $buyers[1]->profile->update([
            'postcode' => '222-2222',
            'address' => 'テスト県テスト市デモ町4-5-6',
            'building' => null,
        ]);

        // 3. 既存の商品を取得（ItemSeederで作成された10個の商品）
        $existingItems = Item::orderBy('id')->get();

        // 商品1 → デモユーザーの販売中商品（available）
        $availableItems = $existingItems->slice(0, 1);
        foreach ($availableItems as $item) {
            $item->update([
                'user_id' => $demoUser->id,
                'status' => 'available',
            ]);
        }

        // 商品2 → デモユーザーの取引中商品（trading）
        $tradingItems = $existingItems->slice(1, 1);
        foreach ($tradingItems as $item) {
            $item->update([
                'user_id' => $demoUser->id,
                'status' => 'trading',
            ]);

            // sold_itemsテーブルに追加（取引開始時に作成される）
            DB::table('sold_items')->updateOrInsert(
                ['item_id' => $item->id],
                [
                    'user_id' => $demoUser->id,
                    'buyer_id' => $buyers[0]->id,
                    'sending_postcode' => $demoUser->profile->postcode,
                    'sending_address' => $demoUser->profile->address,
                    'sending_building' => $demoUser->profile->building,
                    'payment_method' => 'card',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        // 商品3 → デモユーザーの売却済み商品（sold）
        $soldItems = $existingItems->slice(2, 1);
        foreach ($soldItems as $item) {
            $item->update([
                'user_id' => $demoUser->id,
                'status' => 'sold',
            ]);

            $buyer = $buyers[0];

            // sold_itemsテーブルに追加
            DB::table('sold_items')->updateOrInsert(
                ['item_id' => $item->id],
                [
                    'user_id' => $demoUser->id,
                    'buyer_id' => $buyer->id,
                    'sending_postcode' => $demoUser->profile->postcode,
                    'sending_address' => $demoUser->profile->address,
                    'sending_building' => $demoUser->profile->building,
                    'payment_method' => 'card',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

            // レビューを追加
            DB::table('reviews')->updateOrInsert(
                [
                    'item_id' => $item->id,
                    'reviewee_id' => $demoUser->id
                ],
                [
                    'reviewer_id' => $buyer->id,
                    'rating' => 5,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        // 4. チャット履歴（取引中の商品用）
        foreach ($tradingItems as $index => $item) {
            $buyer = $buyers[0];

            // 既存のチャットメッセージを削除してから追加
            DB::table('chat_messages')->where('item_id', $item->id)->delete();

            // チャットメッセージ
            $messages = [
                ['user_id' => $buyer->id, 'message' => 'こんにちは！この商品はまだ購入可能でしょうか？'],
                ['user_id' => $demoUser->id, 'message' => 'はい、まだ購入可能です！'],
                ['user_id' => $buyer->id, 'message' => '状態について詳しく教えていただけますか？'],
                ['user_id' => $demoUser->id, 'message' => '使用回数は少なく、目立った傷はありません。'],
                ['user_id' => $buyer->id, 'message' => 'ありがとうございます。購入させていただきます！'],
            ];

            foreach ($messages as $msgIndex => $msg) {
                DB::table('chat_messages')->insert([
                    'item_id' => $item->id,
                    'user_id' => $msg['user_id'],
                    'message' => $msg['message'],
                    'image_path' => null,
                    'read_at' => $msgIndex < 4 ? $now : null,
                    'created_at' => $now->copy()->addMinutes($msgIndex * 5),
                    'updated_at' => $now->copy()->addMinutes($msgIndex * 5),
                ]);
            }
        }

        // 5. いいね（他のユーザーがデモユーザーの販売中商品にいいね）
        foreach ($availableItems as $item) {
            DB::table('likes')->updateOrInsert(
                [
                    'item_id' => $item->id,
                    'user_id' => $buyers[0]->id
                ],
                [
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        // 6. コメント
        // 既存のコメントを削除してから追加
        foreach ($availableItems as $item) {
            DB::table('comments')->where('item_id', $item->id)
                ->where('user_id', $buyers[0]->id)
                ->delete();
            
            DB::table('comments')->insert([
                'item_id' => $item->id,
                'user_id' => $buyers[0]->id,
                'comment' => '素敵な商品ですね！購入を検討しています。',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        echo "✅ デモデータの作成が完了しました！\n";
        echo "📧 デモユーザー: demo@example.com / パスワード: demo1234\n";
        echo "📦 出品商品: {$availableItems->count()}個（販売中）\n";
        echo "🔄 取引中: {$tradingItems->count()}個\n";
    }
}