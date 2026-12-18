# 胡博皓的個人網站

嶺東科技大學資訊管理系 · B38B009 · 網站規劃與建置期末作品

![網站首頁](home.png)

首頁有個人介紹及四張證照，點選證照可以看詳細資料。按「登入」或「通訊錄管理」都可以進入登入畫面。

**課堂測試帳號** `B38B009`　**密碼** `1234`

## 在教室用 XAMPP 執行

1. 把專案解壓縮到 `C:\xampp\htdocs\B38B009`，確定裡面直接看到 `index.html`、`php`、`assets` 等檔案。
2. 在 XAMPP 控制台啟動 Apache 和 MySQL。建議使用 PHP 8，需啟用 mysqli 和 mysqlnd。
3. 開啟 [phpMyAdmin](http://localhost/phpmyadmin/)，從「匯入」選擇 `database.sql` 並執行。它會建立 `b38_final` 資料庫、`students` 及 `contact` 資料表，加入一個測試帳號與四筆虛構聯絡人。
4. 預設使用 localhost、root、空密碼。如果教室的 MySQL 有設密碼，請在 `php` 資料夾自行建立 `config.php`，填入下方設定。這個檔案只留在本機，不要上傳或繳交。
5. 用瀏覽器開啟 [http://localhost/B38B009/](http://localhost/B38B009/)。登入後確認通訊錄上方顯示「課堂版」。這時會使用 PHP Session 和 MySQL。

```php
<?php
$host = 'localhost';
$user = 'root';
$password = '填入本機的 MySQL 密碼';
```

## 操作測試

- 未登入時點「通訊錄管理」，先試一次錯誤密碼，再使用測試帳號登入。
- 聯絡人每頁三筆，可以切換頁碼。新增一筆姓名與電話，重新整理後確認仍在。
- 姓名與電話都可以單獨搜尋或一起搜尋。點「清除」可回到完整名單。
- 編輯聯絡人的電話，再按「刪除」並確認。按「登出」後要重新登入才能進入通訊錄。

## 兩種執行方式

- **課堂版**使用 `php/login.php` 檢查帳密與登入狀態，`php/contacts.php` 負責查詢、新增、修改和刪除。連線設定在 `php/common.php`。
- **展示版**供 GitHub Pages 使用。直接開啟 HTML 或在網址加上 `?demo=1` 也會使用 `demo.js`。登入狀態保存在該分頁，通訊錄保存在該瀏覽器的 localStorage，不會與 MySQL 同步。部分瀏覽器限制本機檔案儲存，可改用本機伺服器。
- 兩版共用 `index.html`、`style.css` 和 `app.js`。學期作業的測試帳密是公開的，請只使用虛構資料。展示版沒有伺服器端權限驗證。

## 發布到 GitHub Pages

在儲存庫的 Settings → Pages，選擇 Deploy from a branch，選取 `main` 和 `/ (root)` 並按 Save。完成部署後可從 Pages 的 Visit site 開啟展示版。
