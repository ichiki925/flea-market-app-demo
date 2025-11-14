# フリマアプリ

個人間で商品を売買できるフリマアプリケーション。出品・購入・チャット・レビュー機能を実装しています。

## デモサイト

> **準備中**
> デプロイ後、こちらにURLを記載します。

## テストアカウント

| ユーザー名 | メールアドレス | パスワード |
|---|---|---|
| テストユーザー1 | test1@example.com | password1 |
| テストユーザー2 | test2@example.com | password2 |
| 未出品ユーザー | noitems@example.com | password3 |

## 使用技術

- **バックエンド**: PHP 7.4.9 / Laravel 8.x
- **データベース**: MySQL 8.0
- **認証**: Laravel Fortify（メール認証）
- **画像保存**: Laravel Storage
- **メール送信**: MailHog（開発環境）
- **決済**: Stripe API
- **Webサーバー**: Nginx
- **インフラ**: Docker / Docker Compose

## 主な機能

### デモ版で体験可能
- 商品閲覧・検索
- 商品詳細表示
- お気に入り登録
- コメント投稿
- チャット機能（テキストメッセージのみ）

### デモ版では無効化
- 商品出品
- Stripe決済
- 評価機能
- 画像アップロード（チャット・プロフィール）

※実装コードは本リポジトリで確認できます

### 自動リセット機能
デモログインするたびに、以下がリセットされます：
- チャットメッセージ
- コメント
- お気に入り

毎回クリーンな状態で体験できます。

## ER図

![ER図](diagram.png)

---

## 開発者向け情報

### 環境構築

#### 1. リポジトリのクローン
```bash
git clone git@github.com:ichiki925/flea-market-app-demo.git
cd flea-market-app-demo
```

#### 2. Dockerのビルドと起動
```bash
docker-compose up -d --build
```

> **M1/M2/M3 Macの場合**
> `no matching manifest for linux/arm64/v8` エラーが出る場合は、`docker-compose.yml` の `mysql` セクションに以下を追加してください：
> ```yaml
> mysql:
>   platform: linux/x86_64  # この行を追加
>   image: mysql:8.0
> ```

#### 3. Laravel環境構築

コンテナに入る：
```bash
docker-compose exec php bash
```

パッケージのインストール：
```bash
composer install
```

環境変数ファイルの作成：
```bash
cp .env.example .env
```

`.env` ファイルに以下を設定：
```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel_db
DB_USERNAME=laravel_user
DB_PASSWORD=laravel_pass

MAIL_MAILER=smtp
MAIL_HOST=mailhog
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS=no-reply@example.com
MAIL_FROM_NAME="フリマアプリデモ"
```

アプリケーションキーの生成：
```bash
php artisan key:generate
```

マイグレーションとシーディングの実行：
```bash
php artisan migrate
php artisan db:seed
```

ストレージリンクの作成：
```bash
php artisan storage:link
```

#### 4. アクセス

- アプリケーション: http://localhost/
- phpMyAdmin: http://localhost:8080/
- MailHog: http://localhost:8025/

### テストの実行

テスト用データベースの作成：
```bash
docker-compose exec mysql bash
mysql -u root -p
CREATE DATABASE demo_test;
exit
exit
```

テストの実行：
```bash
docker-compose exec php bash
php artisan migrate:fresh --env=testing
./vendor/bin/phpunit
```

### 技術的な補足

#### メール認証
開発環境では **MailHog** を使用しています。`docker-compose.yml` に定義されています。

```yaml
mailhog:
  image: mailhog/mailhog
  container_name: mailhog
  platform: linux/amd64
  ports:
    - "1025:1025"
    - "8025:8025"
```

#### Stripe決済
デモサイトでは決済機能を無効化しています。実装コードは本リポジトリで確認できます。

#### 画像ストレージ
商品画像は `storage/app/public/img` に保存されます。初期画像を配置する場合：

```bash
mkdir -p ./src/storage/app/public/img
mv ./src/public/img/copy_storage_img/*.jpg ./src/storage/app/public/img
php artisan storage:link
```

---

## 機能詳細

### ユーザー機能
- 会員登録・ログイン（メール認証）
- 商品の出品（画像・カテゴリー・コンディション）
- 商品の検索・閲覧
- いいね機能（マイリスト）
- コメント機能
- 商品購入（住所入力・支払い方法選択）
- 取引チャット（画像送信・編集・削除）
- プロフィール編集（画像・住所）
- マイページ（出品商品・購入商品・取引中）
- レビュー機能（5段階評価）

### 決済機能
- Stripe連携（カード決済）
- コンビニ決済対応

### こだわりポイント
- 日本語対応のバリデーション（ひらがな・カタカナ・漢字）
- レスポンシブ対応（スマホ・タブレット）
- デモログイン・自動リセット機能
- PHPUnitによるテスト実装（58テスト）

---

## ライセンス

このプロジェクトはポートフォリオ用途で作成されました。