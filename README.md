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

6. `.env` を開いて接続情報を書く（行の先頭の `#` は消す）

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=foodloop
DB_USERNAME=root
DB_PASSWORD=
```

パスワードを設定している人は、自分のパスワードを書く。

7. 表を作る

```
php artisan migrate
```

### 毎回やること

1. XAMPPでMySQLをStartする
2. 最新版をダウンロードして展開し直す（古いファイルで上書きしないため）
3. 動かす

```
php artisan serve
```

ブラウザで http://127.0.0.1:8000 を開く。止めるときは `Ctrl + C`。

他の人が部品や表を追加したときは、次も実行する。

```
composer install
php artisan migrate
```

## 開発ルール

- **担当ファイルだけを編集する**（1つのファイルを編集するのは1人だけ）
- `routes/web.php` は統合担当だけが編集する。追加したいURLはチャットで伝える
- アップロードの前に、元のファイルを別の場所にコピーしておく
- アップロードの前に、最新版をダウンロードして、古いファイルで上書きしていないか確認する
- ファイルは、パソコンと同じフォルダの場所にアップロードする
- `.env`、`vendor`、`node_modules` はアップロードしない
- アップロードの説明文（Commit message）に、何をしたかを書く
- アップロードしたら、チャットで報告する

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
