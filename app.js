const $ = selector => document.querySelector(selector);
const demo = location.hostname.endsWith('.github.io') || location.protocol === 'file:'
    || new URLSearchParams(location.search).get('demo') === '1';
let loggedIn = false;

// Bootstrap 輪播，每五秒換一張。
const scenery = $('#scenery');
const carousel = new bootstrap.Carousel(scenery);
const dots = document.querySelectorAll('.dot');
const playback = $('#playback');
function playCarousel(playing) {
    if (playing) carousel.cycle();
    else carousel.pause();
    playback.classList.toggle('paused', !playing);
    playback.title = playing ? '暫停輪播' : '播放輪播';
    playback.setAttribute('aria-label', playback.title);
}
scenery.addEventListener('slide.bs.carousel', event => {
    dots[event.from].removeAttribute('aria-current');
    dots[event.to].setAttribute('aria-current', 'true');
});
playback.onclick = () => playCarousel(playback.classList.contains('paused'));
playCarousel(!matchMedia('(prefers-reduced-motion: reduce)').matches);

$('#menu').addEventListener('click', event => {
    if (event.target.matches('a')) bootstrap.Collapse.getInstance($('#menu'))?.hide();
});

// GitHub Pages 無法執行 PHP，教室的 Apache 則使用 PHP 和 MySQL。
async function request(action, data = {}) {
    if (demo) return demoRequest(action, data);
    const account = ['status', 'login', 'logout'].includes(action);
    const response = await fetch(account ? 'php/login.php' : 'php/contacts.php', {
        method: 'POST',
        headers: {'X-Requested-With': 'XMLHttpRequest'},
        body: new URLSearchParams({action, ...data})
    });
    if (response.status === 401 && !account) {
        setLogin(false);
        showLogin();
        throw new Error('請重新登入。');
    }
    const result = await response.json();
    if (result.error) throw new Error(result.error);
    return result;
}

// 視窗和首頁卡片共用證照資料。
function showCertificate(card) {
    $('#thumb').src = card.querySelector('img').src;
    $('#name').textContent = card.querySelector('strong').textContent;
    $('#score').textContent = card.querySelector('time').textContent + ' ｜ ' +
        card.querySelector('.result').textContent;
    $('#description').textContent = card.dataset.description;
    $('#detail-label').textContent = card.dataset.detail === 'prompt' ? '認證明細' : '成績明細';
}
$('#certificate').addEventListener('show.bs.modal', event => {
    const card = event.relatedTarget;
    bootstrap.Tab.getOrCreateInstance($('#' + card.dataset.detail + '-tab')).show();
    showCertificate(card);
    bootstrap.Collapse.getOrCreateInstance($('#analysis'), {toggle: false}).show();
});
$('#certificate').addEventListener('shown.bs.tab', event => {
    const key = event.target.getAttribute('aria-controls');
    showCertificate(document.querySelector('[data-detail="' + key + '"]'));
});

// 首頁、登入和登出
function setLogin(value) {
    loggedIn = value;
    for (const label of document.querySelectorAll('.account span')) {
        label.textContent = loggedIn ? '登出' : '登入';
    }
    if (!loggedIn) {
        $('#list').replaceChildren();
        rows = [];
        $('#search').reset();
        $('#contact-form').reset();
        $('#confirm').textContent = '';
        $('#contacts').hidden = true;
        $('#home').hidden = false;
    }
}

function showLogin() {
    document.querySelector('dialog[open]')?.close();
    $('#login-form').reset();
    $('#login [role=alert]').textContent = '';
    $('#login').showModal();
}

for (const button of document.querySelectorAll('.account')) {
    button.onclick = async () => {
        if (!loggedIn) return showLogin();
        try {
            await request('logout');
            setLogin(false);
            location.hash = 'home';
        } catch {
            alert('登出失敗，請再試一次。');
        }
    };
}

$('#login-form').onsubmit = async event => {
    event.preventDefault();
    const form = event.target;
    const button = form.querySelector('button');
    button.disabled = true;
    try {
        const data = Object.fromEntries(new FormData(form));
        const result = await request('login', data);
        setLogin(result.loggedIn);
        form.reset();
        $('#login').close();
        if (location.hash === '#contacts') showPage();
        else location.hash = 'contacts';
    } catch (error) {
        $('#login [role=alert]').textContent = error.message;
    } finally {
        button.disabled = false;
    }
};

$('#login').onclose = () => {
    if (!loggedIn && location.hash === '#contacts') location.hash = 'home';
};

async function showPage() {
    bootstrap.Modal.getInstance($('#certificate'))?.hide();
    const hash = location.hash || '#home';
    document.querySelector('dialog[open]')?.close();
    for (const link of document.querySelectorAll('#menu .nav-link')) {
        if (link.hash === hash) link.setAttribute('aria-current', 'page');
        else link.removeAttribute('aria-current');
    }
    const openBook = hash === '#contacts';
    if (openBook && !loggedIn) return showLogin();
    $('#home').hidden = openBook;
    $('#contacts').hidden = !openBook;
    if (hash === '#certificates') $('#certificates').scrollIntoView();
    else document.body.scrollTo(0, 0);
    if (openBook) await loadContacts();
}

$('#storage').textContent = demo
    ? '展示版｜資料只存在這個瀏覽器，請使用虛構資料。'
    : '課堂版｜資料存放在 MySQL，請使用虛構資料。';

// 搜尋與分頁，每頁三筆
let rows = [];
let page = 1;
const perPage = 3;
const search = $('#search');

async function loadContacts(message = '') {
    const name = search.elements.name.value.trim();
    const tel = search.elements.tel.value.trim();
    try {
        rows = await request('list', {name, tel});
        renderPage(page);
        $('#message').textContent = message;
    } catch (error) {
        $('#message').textContent = error.message;
    }
}

search.onsubmit = event => {
    event.preventDefault();
    page = 1;
    loadContacts();
};
search.onreset = () => {
    page = 1;
    if (loggedIn) setTimeout(loadContacts, 0);
};

function makeButton(text, action) {
    const button = document.createElement('button');
    button.textContent = text;
    button.onclick = action;
    return button;
}

function renderPage(number) {
    const total = Math.ceil(rows.length / perPage);
    page = Math.max(1, Math.min(number, total));
    const start = (page - 1) * perPage;
    const list = $('#list');
    list.replaceChildren();
    if (!rows.length) {
        const cell = list.insertRow().insertCell();
        cell.colSpan = 4;
        cell.textContent = '找不到聯絡人';
    }
    for (const row of rows.slice(start, start + perPage)) {
        const tr = list.insertRow();
        tr.insertCell().textContent = row.id;
        tr.insertCell().textContent = row.name;
        tr.insertCell().textContent = row.tel;
        const edit = makeButton('編輯', () => editContact(row));
        const remove = makeButton('刪除', () => deleteContact(row));
        remove.className = 'delete';
        tr.insertCell().append(edit, remove);
    }
    $('#count').textContent = '共 ' + rows.length + ' 筆';
    const pages = $('#pages');
    pages.replaceChildren();
    if (page > 1) pages.append(makeButton('上一頁', () => renderPage(page - 1)));
    for (let i = 1; i <= total; i++) {
        const button = makeButton(i, () => renderPage(i));
        if (i === page) button.setAttribute('aria-current', 'page');
        pages.append(button);
    }
    if (page < total) pages.append(makeButton('下一頁', () => renderPage(page + 1)));
}

// 新增、編輯和刪除
for (const cancel of document.querySelectorAll('.cancel')) {
    cancel.onclick = () => cancel.closest('dialog').close();
}

const form = $('#contact-form');
$('#add').onclick = () => editContact({id: '', name: '', tel: ''});

function editContact(row) {
    $('#edit-title').textContent = row.id ? '編輯聯絡人' : '新增聯絡人';
    form.elements.id.value = row.id;
    form.elements.name.value = row.name;
    form.elements.tel.value = row.tel;
    $('#editor [role=alert]').textContent = '';
    $('#editor').showModal();
}

form.onsubmit = async event => {
    event.preventDefault();
    const id = form.elements.id.value;
    const name = form.elements.name.value.trim();
    const tel = form.elements.tel.value.trim();
    const errorText = $('#editor [role=alert]');
    if (!name || !/^(?=.*[0-9])[0-9+() -]+$/.test(tel)) {
        errorText.textContent = '請填寫姓名與有效的電話。';
        return;
    }
    const save = form.querySelector('.primary');
    save.disabled = true;
    try {
        await request(id ? 'edit' : 'add', {id, name, tel});
        $('#editor').close();
        if (!id) {
            page = 1;
            search.elements.name.value = '';
            search.elements.tel.value = '';
        }
        await loadContacts(id ? '已更新聯絡人。' : '已新增聯絡人。');
    } catch (error) {
        errorText.textContent = error.message;
    } finally {
        save.disabled = false;
    }
};

function deleteContact(row) {
    $('#confirm').textContent = '確定要刪除「' + row.name + '」嗎？';
    $('#remove [role=alert]').textContent = '';
    $('#remove').showModal();
    const remove = $('#remove .danger');
    remove.onclick = async () => {
        remove.disabled = true;
        try {
            await request('delete', {id: row.id});
            $('#remove').close();
            await loadContacts('已刪除聯絡人。');
        } catch (error) {
            $('#remove [role=alert]').textContent = error.message;
        } finally {
            remove.disabled = false;
        }
    };
}

window.addEventListener('hashchange', showPage);
request('status').then(result => setLogin(result.loggedIn)).catch(() => setLogin(false)).then(showPage);
