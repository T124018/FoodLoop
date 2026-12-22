# FoodLoop

食品の期限を管理して、食品ロスを減らすWebアプリ

## 使用技術

Laravel / MySQL

## 必要なもの

- XAMPP（PHPとMySQLが入る）
- Composer

## 動かし方（Windows）

### 最初の1回だけ

1. GitHubの緑色の **`<> Code`** → **Download ZIP** でダウンロードし、展開する

2. XAMPP Control Panelを開き、**MySQLのStart**を押す

3. コマンドプロンプトを開き、展開したフォルダに移動する

```
cd C:\Users\自分のユーザー名\foodloop
```

4. 準備する

```
composer install
copy .env.example .env
php artisan key:generate
```

5. データベースを作る

```
C:\xampp\mysql\bin\mysql.exe -u root
```

`MariaDB [(none)]>` などと表示されたら、次を実行する。

```
CREATE DATABASE foodloop;
exit
```

（phpMyAdminの画面から `foodloop` を作ってもよい）

6. `.env` ファイルを開いて接続情報を書く（行の先頭の `#` は消す）

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=foodloop
DB_USERNAME=root
DB_PASSWORD=
```


7. データベースの中に表を作る

```
php artisan migrate
```

### 実行
```
php artisan serve
```

ブラウザで http://127.0.0.1:8000 を開く。止めるときは `Ctrl + C`。

## ファイルのアップロード方法

- **担当ファイルだけを編集する**（1つのファイルを編集するのは1人だけ）
- **ファイルは、パソコンと同じフォルダの場所にアップロード**する
- ファイルを置きたいフォルダまでをクリックして移動してから、Add file → Upload files で直接ファイルをドロップ
- **`.env`、`vendor` はアップロードしない**
- Commit message に、何をしたかを書きたかったら書く
- **下の緑のボタン`Commit chages` ** を押したらアップロード完了
- アップロードしたら、discordのアップロード報告に、アップロードしたファイルのパスを報告。　\\例：app/Http/Controllers/Controller.php
      ファイルのパスは、Copy pathでコピーできます。

### 他の人が部品や表を追加したときは、次も実行する。

```
composer install
php artisan migrate
```

### 毎回やること

1. XAMPPでMySQLをStartする
2. 最新のファイルを自分の環境にダウンロード
3. 動かす

```
php artisan serve
```
## ファイルの置き場所

| ファイル | 置く場所 |
|---|---|
| 表の設計 | `database/migrations/` |
| テストデータ | `database/seeders/` |
| モデル | `app/Models/` |
| コントローラー | `app/Http/Controllers/` |
| 入力チェック | `app/Http/Requests/` |
| 共通レイアウト | `resources/views/layouts/` |
| 食品の画面 | `resources/views/foods/` |
| URLの設定 | `routes/web.php` |

## 機能

- [ ] 食品登録
- [ ] 期限が近い順の一覧
- [ ] 詳細表示
- [ ] 編集・削除
- [ ] 消費済み・廃棄済みへの変更

## 名前の決まり（画面とサーバー処理で共通）

この名前がずれると動かなくなるので、変更するときは必ずチャットで連絡する。

### 画面に渡される変数

| 画面ファイル | 渡される変数 | 中身 |
|---|---|---|
| `foods/index.blade.php` | `$foods` | 在庫ありの食品の一覧（期限が近い順） |
| `foods/show.blade.php` | `$food` | 食品1件 |
| `foods/edit.blade.php` | `$food` | 編集する食品1件 |
| `foods/create.blade.php` | なし | 登録画面 |

### 食品（`$food`）の項目名

| 項目名 | 意味 | 値の例 |
|---|---|---|
| `name` | 食品名 | 牛乳 |
| `quantity` | 数量 | 1 |
| `unit`  | 単位 | 個 |
| `expiry_date` | 期限 | 2026-12-25 |
| `expiry_type` | 期限の種類 | `best_before`（賞味期限） / `use_by` (消費期限) |
| `status` | 状態 | `in_stock`(在庫あり) / `consumed`(消費済み) / `discarded`(破棄済み) |

画面では `{{ $food->name }}` のように書く。

### 選択肢の値と表示

| 項目 | 値（送る） | 表示 |
|---|---|---|
| `expiry_type` | `best_before` | 賞味期限 |
| `expiry_type` | `use_by` | 消費期限 |
| `status` | `in_stock` | 在庫あり |
| `status` | `consumed` | 消費済み |
| `status` | `discarded` | 廃棄済み |

### フォームの項目名

登録・編集のフォームでは、入力欄の `name` を次のようにする。

| 入力欄 | `name` の値 |
|---|---|
| 食品名 | `name` |
| 数量 | `quantity` |
| 単位 | `unit` |
| 期限 | `expiry_date` |
| 期限の種類 | `expiry_type` |

### URLの名前とフォームの送り方

| 操作 | 書き方 | 送り方 |
|---|---|---|
| 一覧へのリンク | `route('foods.index')` | GET |
| 登録画面へのリンク | `route('foods.create')` | GET |
| 登録する | `route('foods.store')` | `POST` |
| 詳細へのリンク | `route('foods.show', $food)` | GET |
| 編集画面へのリンク | `route('foods.edit', $food)` | GET |
| 更新する | `route('foods.update', $food)` | `@method('PUT')` |
| 削除する | `route('foods.destroy', $food)` | `@method('DELETE')` |
| 状態を変える | `route('foods.status', $food)` | `@method('PATCH')`、`status` を送る |

フォームには、必ず `@csrf` を入れる。





<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
