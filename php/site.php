<?php
require __DIR__ . '/common.php';
if (!isset($_SESSION['username'])) {
    reply(['error' => '請先登入。'], 401);
}
header('Content-Type: text/html; charset=utf-8');
?>
<svg style="display:none" aria-hidden="true">
  <symbol id="icon-login" viewBox="0 0 24 24"><path d="M14 4h5a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-5M3 12h12m-5-5 5 5-5 5"/></symbol>
  <symbol id="icon-book" viewBox="0 0 24 24"><rect x="5" y="3" width="16" height="18" rx="2"/><path d="M3 7h4m-4 5h4m-4 5h4m2.5 0a4 4 0 0 1 7 0"/><circle cx="13" cy="10" r="2.2"/></symbol>
  <symbol id="icon-cap" viewBox="0 0 24 24"><path d="m1 9 11-5 11 5-11 5zM5 11v5q7 6 14 0v-5M22 10v6"/></symbol>
  <symbol id="icon-arrow" viewBox="0 0 24 24"><path d="M4 12h15m-6-6 6 6-6 6"/></symbol>
</svg>

<header>
    <nav class="navbar navbar-expand-md container" aria-label="主選單">
        <a href="#home" class="navbar-brand brand"><img src="assets/rabbit.svg" alt="">B38B009</a>
        <button class="btn btn-light small account"><svg><use href="#icon-login"/></svg><span>登出</span></button>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                aria-controls="menu" aria-expanded="false" aria-label="切換選單">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <div class="navbar-nav ms-auto">
                <a href="#home" class="nav-link">首頁</a>
                <a href="#certificates" class="nav-link">我的證照</a>
                <a href="#contacts" class="nav-link">通訊錄管理</a>
            </div>
        </div>
    </nav>
</header>

<main id="home">
    <section class="hero carousel slide carousel-fade" id="scenery" data-bs-interval="5000" data-bs-pause="false" aria-label="首頁背景">
        <div class="carousel-inner">
            <div class="carousel-item scene meadow active"><img src="assets/rabbit-rog.gif" alt="" fetchpriority="high"></div>
            <div class="carousel-item scene beach"><img src="assets/beach.webp" alt=""></div>
            <div class="carousel-item scene lake"><img src="assets/lake.webp" alt=""></div>
        </div>
        <div class="container">
            <p class="school"><svg><use href="#icon-cap"/></svg>嶺東科技大學 <i></i> 資訊管理系</p>
            <h1>嗨，我是<span>胡博皓</span><img src="assets/stars.svg" alt=""></h1>
            <div class="actions">
                <button class="btn btn-primary primary account"><svg><use href="#icon-login"/></svg><span>登出</span></button>
                <a class="btn btn-light" href="#contacts"><svg><use href="#icon-book"/></svg>通訊錄管理</a>
            </div>
        </div>
        <div class="scene-controls" role="group" aria-label="輪播控制">
            <button class="dot" data-bs-target="#scenery" data-bs-slide-to="0" aria-label="草地打字" aria-current="true"></button>
            <button class="dot" data-bs-target="#scenery" data-bs-slide-to="1" aria-label="海邊拍照"></button>
            <button class="dot" data-bs-target="#scenery" data-bs-slide-to="2" aria-label="湖畔觀星"></button>
            <button id="playback" aria-label="暫停輪播"></button>
        </div>
    </section>

    <section class="container" id="certificates">
        <h2><img src="assets/trophy.svg" alt="">我的證照</h2>
        <div class="cards">
            <button class="card" data-bs-toggle="modal" data-bs-target="#certificate" data-detail="ps"
                    data-description="Visual Design using Adobe Photoshop 2024 (v 25.x)">
                <span class="card-img-top picture blue"><img src="assets/photoshop.svg" alt=""></span>
                <strong class="card-title">Adobe Photoshop</strong>
                <time datetime="2025-06-10">2025.06.10</time>
                <span class="result">914 分 <svg><use href="#icon-arrow"/></svg></span>
            </button>
            <button class="card" data-bs-toggle="modal" data-bs-target="#certificate" data-detail="web"
                    data-description="IT Specialist ｜ HTML and CSS">
                <span class="card-img-top picture orange"><img src="assets/web.svg" alt=""></span>
                <strong class="card-title">HTML and CSS</strong>
                <time datetime="2025-12-17">2025.12.17</time>
                <span class="result">806 分 <svg><use href="#icon-arrow"/></svg></span>
            </button>
            <button class="card" data-bs-toggle="modal" data-bs-target="#certificate" data-detail="prompt"
                    data-description="Artificial Intelligence Application Certification">
                <span class="card-img-top picture purple"><img src="assets/robot.svg" alt=""></span>
                <strong class="card-title">AI 提示工程師</strong>
                <time datetime="2025-12-17">2025.12.17</time>
                <span class="result">專家級 <svg><use href="#icon-arrow"/></svg></span>
            </button>
            <button class="card" data-bs-toggle="modal" data-bs-target="#certificate" data-detail="tqc"
                    data-description="實用級，共 50 題，答對 50 題。">
                <span class="card-img-top picture green"><img src="assets/bulb.svg" alt=""></span>
                <strong class="card-title">TQC 生成式 AI 應用與技術</strong>
                <time datetime="2025-12-20">2025.12.20</time>
                <span class="result">100 分 <svg><use href="#icon-arrow"/></svg></span>
            </button>
        </div>
    </section>
</main>

<!-- 由成績報告整理的各科成績 -->
<div class="modal" id="certificate" tabindex="-1" aria-labelledby="subject" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="subject">我的證照</h2>
                <button class="btn-close close" data-bs-dismiss="modal" aria-label="關閉"></button>
            </div>
            <div class="modal-body">
                <div class="nav nav-tabs nav-fill" role="tablist" aria-label="證照項目">
                    <button class="nav-link active" id="ps-tab" data-bs-toggle="tab" data-bs-target="#ps" role="tab" aria-controls="ps" aria-selected="true">Ps</button>
                    <button class="nav-link" id="web-tab" data-bs-toggle="tab" data-bs-target="#web" role="tab" aria-controls="web" aria-selected="false">HTML</button>
                    <button class="nav-link" id="prompt-tab" data-bs-toggle="tab" data-bs-target="#prompt" role="tab" aria-controls="prompt" aria-selected="false">AI</button>
                    <button class="nav-link" id="tqc-tab" data-bs-toggle="tab" data-bs-target="#tqc" role="tab" aria-controls="tqc" aria-selected="false">TQC</button>
                </div>
                <div class="d-flex align-items-center gap-3 my-3">
                    <img id="thumb" class="img-thumbnail" alt="" width="70">
                    <div><strong id="name"></strong><p id="score"></p></div>
                </div>
                <div class="accordion" id="details">
                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#summary" aria-expanded="false" aria-controls="summary">證照資料</button>
                        </h3>
                        <div id="summary" class="accordion-collapse collapse" data-bs-parent="#details">
                            <div class="accordion-body" id="description"></div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button" id="detail-label" data-bs-toggle="collapse" data-bs-target="#analysis" aria-expanded="true" aria-controls="analysis">成績明細</button>
                        </h3>
                        <div id="analysis" class="accordion-collapse collapse show" data-bs-parent="#details">
                            <div class="accordion-body tab-content">
                                <div class="tab-pane active" id="ps" role="tabpanel" aria-labelledby="ps-tab">
                                    <dl>
                                        <dt>設計產業工作須知</dt><dd>100%</dd>
                                        <dt>專案設定與介面</dt><dd>83%</dd>
                                        <dt>將文件分門別類</dt><dd>100%</dd>
                                        <dt>建立與修改視覺元素</dt><dd>80%</dd>
                                        <dt>發佈數位媒體</dt><dd>67%</dd>
                                    </dl>
                                </div>
                                <div class="tab-pane" id="web" role="tabpanel" aria-labelledby="web-tab">
                                    <dl>
                                        <dt>HTML 基本概念</dt><dd>93%</dd>
                                        <dt>CSS 基本概念</dt><dd>86%</dd>
                                        <dt>使用 HTML 的文件結構</dt><dd>83%</dd>
                                        <dt>使用 HTML 的多媒體展示</dt><dd>60%</dd>
                                        <dt>使用 CSS 設計網頁樣式</dt><dd>53%</dd>
                                        <dt>可存取性、可讀性和測試</dt><dd>75%</dd>
                                    </dl>
                                </div>
                                <div class="tab-pane" id="prompt" role="tabpanel" aria-labelledby="prompt-tab">
                                    <dl>
                                        <dt>認證項目</dt><dd>AI Prompt Engineer</dd>
                                        <dt>認證級別</dt><dd>Expert</dd>
                                        <dt>有效期限</dt><dd>2031.12.17</dd>
                                    </dl>
                                </div>
                                <div class="tab-pane" id="tqc" role="tabpanel" aria-labelledby="tqc-tab">
                                    <dl>
                                        <dt>AI 發展歷程與生態系</dt><dd>17 / 17</dd>
                                        <dt>AI 應用領域與產業發展</dt><dd>17 / 17</dd>
                                        <dt>生成式 AI</dt><dd>16 / 16</dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<main id="contacts" class="container" hidden>
    <div class="contact-row">
        <h1><svg><use href="#icon-book"/></svg>通訊錄管理</h1>
        <button class="btn btn-primary primary" id="add">＋ 新增聯絡人</button>
    </div>
    <p class="hint" id="storage"></p>
    <form id="search">
        <input class="form-control" name="name" aria-label="搜尋姓名" placeholder="姓名" maxlength="20">
        <input class="form-control" name="tel" aria-label="搜尋電話" placeholder="電話" maxlength="20">
        <button class="btn btn-light small">搜尋</button>
        <button type="reset">清除</button>
    </form>
    <p id="message" role="status"></p>
    <table>
        <thead><tr><th>編號</th><th>姓名</th><th>電話</th><th>操作</th></tr></thead>
        <tbody id="list"></tbody>
    </table>
    <div class="contact-row">
        <span id="count"></span>
        <div id="pages" aria-label="分頁"></div>
    </div>
    <a class="back" href="#home">← 回首頁</a>
</main>

<dialog id="editor" aria-labelledby="edit-title">
    <form method="dialog"><button class="close" aria-label="關閉">×</button></form>
    <h2 id="edit-title"></h2>
    <form id="contact-form" method="post">
        <input type="hidden" name="id">
        <label class="form-label">姓名<input class="form-control" name="name" maxlength="20" required autofocus></label>
        <label class="form-label">電話<input class="form-control" name="tel" type="tel" maxlength="20" required placeholder="例如 0912-345678"></label>
        <p role="alert"></p>
        <button class="btn btn-primary primary">儲存</button>
        <button type="button" class="cancel">取消</button>
    </form>
</dialog>
<dialog id="remove" aria-labelledby="remove-title">
    <h2 id="remove-title">刪除聯絡人</h2>
    <p id="confirm"></p>
    <p role="alert"></p>
    <button class="btn btn-danger danger">確定刪除</button>
    <button class="cancel" autofocus>取消</button>
</dialog>
<footer>© 2026 B38B009 胡博皓</footer>
