// GitHub Pages 和直接開啟 HTML 用的展示資料。只供練習，請勿存放個資。
function demoRequest(action, data) {
    const key = 'b38b009.contacts';
    const loginKey = 'b38b009.login';
    if (action === 'login') {
        if (data.username.toUpperCase() !== 'B38B009' || data.password !== '1234') {
            throw new Error('帳號或密碼錯誤，請重新輸入。');
        }
        sessionStorage.setItem(loginKey, 'yes');
    }
    if (action === 'logout') sessionStorage.removeItem(loginKey);
    const loggedIn = sessionStorage.getItem(loginKey) === 'yes';
    if (['login', 'logout', 'status'].includes(action)) return {loggedIn};
    if (!loggedIn) throw new Error('請先登入。');

    let rows = JSON.parse(localStorage.getItem(key)) || [
        {id: 4, name: '小明', tel: '0000-000004'},
        {id: 3, name: '小花', tel: '0000-000003'},
        {id: 2, name: '小熊', tel: '0000-000002'},
        {id: 1, name: '小兔', tel: '0000-000001'}
    ];
    const {name, tel} = data;
    const id = Number(data.id);
    switch (action) {
        case 'list':
            return rows.filter(row => row.name.toLowerCase().includes(name.toLowerCase()) && row.tel.includes(tel));
        case 'add':
            rows.unshift({id: rows.length ? rows[0].id + 1 : 1, name, tel});
            break;
        case 'edit':
            rows = rows.map(row => row.id === id ? {id, name, tel} : row);
            break;
        case 'delete':
            rows = rows.filter(row => row.id !== id);
            break;
    }
    localStorage.setItem(key, JSON.stringify(rows));
    return {ok: true};
}
