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

3. MYSQLに入る（ログインする）コマンド

```
mysql -u root 
```

`mysql>` と表示されたら実行する。

```
CREATE DATABASE foodloop;
exit
```

4. `.env` を開く

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=FoodLoop
```

5. 実行する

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

## 変更をGitHubに送る方法

1. 作業ブランチを作って移動する（2回目からは `-c` を付けない）

```
git switch -c feature/〇〇
```

2. ファイルを編集して、保存する

3. 変更を送る

```
git status
git add .
git commit -m "変更内容の説明を書ければ"
git push -u origin feature/〇〇
```

4. GitHubで **Compare & pull request** を押して、プルリクエストを作る

5. ほかの人に確認してもらい、`main` にマージする

> **注意**
> - `feature/〇〇` は自分の作業名に変える（例：`feature/food-show`）
> - `git status` で、`main` ではなく作業ブランチにいることを確認する
> - `.env` が送る対象に入っていないことを確認する
> - GitHubの画面からのドラッグ＆ドロップは使わない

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
