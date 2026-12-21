# FoodLoop

## 動かし方
1. `git clone <リポジトリのURL>`
2. `cd <フォルダ名>`
3. `composer install`
4. `cp .env.example .env`
5. `php artisan key:generate`
6. MySQLにデータベースを作り、`.env` に接続情報を書く
7. `php artisan migrate`
8. `php artisan serve`

## 開発ルール
- `main` に直接pushしない
- 作業ごとに `feature/〇〇` ブランチを作る
- ほかの人が確認してからマージする
- `.env` やパスワードはpushしない

## 機能
- [ ] 食品登録
- [ ] 期限が近い順の一覧
- [ ] 詳細表示
- [ ] 編集・削除
- [ ] 消費済み・廃棄済みへの変更
