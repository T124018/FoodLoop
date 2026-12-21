# FoodLoop

食品の期限を管理して、食品ロスを減らすWebアプリ（group3）

## 必要なもの

Git、PHP、Composer、MySQL

## 動かし方（Windows・コマンドプロンプト）

### 最初の1回だけ


1. アプリをコピーする
   
```

git clone https://github.com/T124018/FoodLoop.git
cd FoodLoop
```

2. 準備する

```
composer install
copy .env.example .env
php artisan key:generate
```

3. データベースを作る

```
mysql -u root -p
```

`mysql>` と表示されたら実行する。

```
CREATE DATABASE foodloop;
exit
```

4. `.env` を開いて接続情報を書く（行の先頭の `#` は消す）

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=foodloop
DB_USERNAME=自分のユーザー名
DB_PASSWORD=自分のパスワード
```

5. 表を作る

```
php artisan migrate
```

### 毎回やること

```
git switch main
git pull
php artisan serve
```

ブラウザで http://127.0.0.1:8000 を開く。止めるときは `Ctrl + C`。

部品や表が追加されたときは、`git pull` のあとに次も実行する。

```
composer install
php artisan migrate
```

## 開発ルール

- `main` に直接pushしない
- 作業ごとに `feature/〇〇` ブランチを作る
- ほかの人が確認してからマージする
- `.env` やパスワードはpushしない
