const $ = selector => document.querySelector(selector);
const demo = Boolean($('#demo-site'));
const loginForm = $('#login-form');
const submit = loginForm.querySelector('button');
const errorMessage = $('#login [role=alert]');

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
        returnToLogin();
        throw new Error('請重新登入。');
    }
    const result = await response.json();
    if (result.error) throw new Error(result.error);
    return result;
}

function returnToLogin() {
    document.body.hidden = true;
    history.replaceState(null, '', location.pathname);
    location.reload();
}

async function enterSite() {
    if (demo) {
        $('#login').replaceWith($('#demo-site').content.cloneNode(true));
    } else {
        // 課堂版只有在 Session 有效時才能取得網站內容。
        const response = await fetch('php/site.php', {
            method: 'POST',
            headers: {'X-Requested-With': 'XMLHttpRequest'}
        });
        if (!response.ok) throw new Error('無法載入網站，請重新登入。');
        $('#login').outerHTML = await response.text();
    }
    for (const button of document.querySelectorAll('.account')) {
        button.onclick = async () => {
            try {
                await request('logout');
                returnToLogin();
            } catch {
                alert('登出失敗，請再試一次。');
            }
        };
    }
    startSite();
}

loginForm.onsubmit = async event => {
    event.preventDefault();
    submit.disabled = true;
    errorMessage.textContent = '';
    try {
        const data = Object.fromEntries(new FormData(loginForm));
        const result = await request('login', data);
        if (result.loggedIn) await enterSite();
    } catch (error) {
        errorMessage.textContent = error.message;
        loginForm.elements.password.select();
    } finally {
        submit.disabled = false;
    }
};

// 從上一頁的快取返回時，重新確認登入狀態。
window.addEventListener('pageshow', event => {
    if (event.persisted) location.reload();
});
request('status').then(result => {
    if (result.loggedIn) return enterSite();
}).catch(() => {
    errorMessage.textContent = '無法確認登入狀態，請檢查連線。';
}).finally(() => { submit.disabled = false; });
