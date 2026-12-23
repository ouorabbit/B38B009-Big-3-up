# 胡博皓的個人網站

嶺東科技大學資訊管理系 · B38B009 · 網站規劃與建置期末作品

![登入入口](home.png)

網站先顯示登入表單。登入後可瀏覽首頁、證照和通訊錄，按「登出」會回到登入畫面。

首頁依序播放草地打字 GIF、海邊拍照和湖畔觀星，每五秒換一張。用下方圓點可以選圖，右側按鈕可以暫停或繼續輪播。裝置開啟「減少動態效果」時，按播放鍵才會開始輪播。

點選卡片後，用視窗上方的標籤切換證照，再展開「證照資料」或「成績明細」。

**課堂測試帳號** `B38B009`　**密碼** `1234`

網站使用 Bootstrap 5.3.8，樣式表和程式放在 `assets/bootstrap`，離線也能使用。

## 在教室用 XAMPP 執行

1. 把專案解壓縮到 `C:\xampp\htdocs\B38B009`，確定裡面直接看到 `index.html`、`php`、`assets` 等檔案。
2. 在 XAMPP 控制台啟動 Apache 和 MySQL。建議使用 PHP 8，需啟用 mysqli 和 mysqlnd。
3. 開啟 [phpMyAdmin](http://localhost/phpmyadmin/)，從「匯入」選擇 `database.sql` 並執行。它會建立 `b38_final` 資料庫、`students` 及 `contact` 資料表，加入一個測試帳號與四筆虛構聯絡人。
4. 預設使用 localhost、root、空密碼。如果教室的 MySQL 有設密碼，請在 `php` 資料夾自行建立 `config.php`，填入下方設定。這個檔案只留在本機，不要上傳或繳交。
5. 用瀏覽器開啟 [http://localhost/B38B009/](http://localhost/B38B009/)。登入後按「通訊錄管理」，確認通訊錄上方顯示「課堂版」。這時會使用 PHP Session 和 MySQL。

```php
<?php
$host = 'localhost';
$user = 'root';
$password = '填入本機的 MySQL 密碼';
```

## 操作測試

- 未登入時直接開啟 `#contacts`，確認仍顯示登入表單。先試一次錯誤密碼，再使用測試帳號登入。
- 聯絡人每頁三筆，可以切換頁碼。新增一筆姓名與電話，重新整理後確認仍在。
- 姓名與電話都可以單獨搜尋或一起搜尋。點「清除」可回到完整名單。
- 編輯聯絡人的電話，再按「刪除」並確認。按「登出」後要重新登入才能進入通訊錄。

## 兩種執行方式

- **課堂版**使用 `php/login.php` 檢查帳密與登入狀態，`php/site.php` 驗證 Session 後才提供內頁，`php/contacts.php` 負責查詢、新增、修改和刪除。連線設定在 `php/common.php`。
- **展示版**供 GitHub Pages 使用。使用 `docs/index.html` 和 `docs/demo.js` 模擬登入。登入狀態保存在該分頁，通訊錄保存在該瀏覽器的 localStorage，不會與 MySQL 同步。部分瀏覽器限制本機檔案儲存，可改用本機伺服器。
- 兩版共用 `login.js`、`style.css` 和 `app.js`。學期作業的測試帳密是公開的，請只使用虛構資料。展示版沒有伺服器端權限驗證。

## 發布到 GitHub Pages

[開啟線上展示版](https://ouorabbit.github.io/B38B009-Big-3-up/)

儲存庫的 Settings → Pages 使用 Deploy from a branch，來源為 `main` 的 `/docs`。根目錄保留給 XAMPP 課堂版。

根目錄的登入頁搭配 `php/site.php` 使用，展示版則將內頁放在 `docs/index.html` 的 template 中。修改時請同步更新兩份內頁與共用檔案。請勿把 PHP 或資料庫設定複製到 docs。
