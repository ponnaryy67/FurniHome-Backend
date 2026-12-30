<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>FurniHome Admin</title>
<style>
:root{--bg:#FAF7F2;--surface:#fff;--soft:#F0E6D8;--border:#E5D9C8;--text:#2E2A26;--muted:#6D635A;--accent:#5F8574;--dark:#35574A;--head:#35574A;--pale:#E3EDE7;--danger:#B84A39}
body.dark{--bg:#121212;--surface:#1C1C1C;--soft:#161616;--border:#2E2E2E;--text:#F1EFEA;--muted:#A9A29A;--accent:#6C9683;--dark:#47695A;--head:#F1EFEA;--pale:#243029}
*{box-sizing:border-box}
body{margin:0;display:flex;min-height:100vh;font-family:'Segoe UI',system-ui,sans-serif;background:var(--bg);color:var(--text)}
svg{width:20px;height:20px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;flex-shrink:0}
aside{width:252px;flex-shrink:0;background:var(--soft);border-right:1px solid var(--border);padding:26px 14px;display:flex;flex-direction:column;gap:4px;position:sticky;top:0;height:100vh;overflow-y:auto}
.brand{display:flex;align-items:center;justify-content:center;gap:10px;margin-bottom:18px;padding-bottom:16px;border-bottom:1px solid var(--border);font:700 21px Georgia,serif;color:var(--head)}
.mark{display:grid;place-items:center;width:38px;height:38px;border-radius:12px;color:#fff;background:linear-gradient(135deg,var(--accent),var(--dark))}
aside a,aside button{display:flex;align-items:center;gap:12px;width:100%;padding:11px 14px;border:0;border-radius:12px;background:none;color:var(--text);font:inherit;font-size:14.5px;text-align:left;text-decoration:none;cursor:pointer}
aside a:hover,aside button:hover{background:var(--pale)}
aside a.on{background:linear-gradient(135deg,var(--accent),var(--dark));color:#fff;font-weight:600}
aside form{margin-top:auto;border-top:1px solid var(--border);padding-top:12px}
main{flex:1;min-width:0;padding:28px 34px}
.top{display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:16px;margin-bottom:22px}
.top input{width:100%;max-width:380px;flex:1;padding:12px 18px;border:1px solid var(--border);border-radius:999px;background:var(--surface);color:var(--text);font:inherit}
.actions{display:flex;align-items:center;gap:10px}
#theme{display:grid;place-items:center;width:42px;height:42px;border-radius:50%;border:1px solid var(--border);background:var(--surface);color:var(--head);cursor:pointer}
.profile{display:flex;align-items:center;gap:10px;padding:4px 14px 4px 4px;border-radius:999px;border:1px solid var(--border);background:var(--surface);font-weight:600;font-size:14px}
.avatar{display:grid;place-items:center;width:36px;height:36px;border-radius:50%;color:#fff;background:linear-gradient(135deg,var(--accent),var(--dark))}
h1{margin:0 0 22px;font:700 32px Georgia,serif;color:var(--head)}
h2{font-size:19px;color:var(--head);margin:0 0 12px}
.card{background:var(--surface);border:1px solid var(--border);border-radius:18px;padding:20px;margin-bottom:18px;overflow-x:auto}
.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:16px}
.stats .card b{display:block;font-size:28px;color:var(--head)}
table{width:100%;border-collapse:collapse}
th,td{padding:12px;text-align:left;border-bottom:1px solid var(--border)}
th{background:var(--soft);color:var(--muted);font-size:14px}
.row{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:10px}
.row input{flex:1;min-width:180px;padding:10px 14px;border:1px solid var(--border);border-radius:12px;background:var(--surface);color:var(--text);font:inherit}
.btn{border:0;border-radius:999px;padding:10px 22px;font:inherit;font-weight:600;cursor:pointer;color:#fff;background:linear-gradient(135deg,var(--accent),var(--dark))}
.btn.danger{background:var(--danger)}
.alert{background:var(--pale)}
:focus-visible{outline:2px solid var(--accent);outline-offset:2px}
/* same hover and fonts as the customer dashboard */
body{font-family:'Segoe UI',system-ui,-apple-system,sans-serif;transition:background .2s,color .2s}
aside a,aside button{transition:background .18s,color .18s,transform .15s}
aside a:hover,aside button:hover{background:rgba(95,133,116,.13);transform:translateX(2px)}
aside a.on:hover{background:linear-gradient(135deg,var(--accent),var(--dark))}
.card{box-shadow:0 8px 24px rgba(53,87,74,.06)}
.stats .card{color:var(--muted);font-size:13px;transition:transform .2s,box-shadow .2s,border-color .2s}
.stats .card:hover{transform:translateY(-3px);border-color:var(--accent);box-shadow:0 16px 34px rgba(53,87,74,.13)}
.stats .card b{font-size:26px;line-height:1.15}
th{font-size:12.5px;font-weight:700;text-transform:uppercase;letter-spacing:.5px}
#theme{transition:border-color .18s,transform .18s,background .18s}
#theme:hover{border-color:var(--accent);background:var(--pale);transform:translateY(-1px)}
#theme .sun,body.dark #theme .moon{display:none}
body.dark #theme .sun{display:block}
a.card{display:flex;align-items:center;gap:14px;text-decoration:none}
.icon{display:grid;place-items:center;flex-shrink:0;width:48px;height:48px;border-radius:14px;background:var(--pale);color:var(--head)}
.stats .card:hover .icon{background:var(--accent);color:#fff}
.badge{display:inline-block;padding:4px 11px;border-radius:999px;font-size:12.5px;font-weight:600}
.badge.warn{background:rgba(180,126,28,.16);color:#9A6712}
.badge.info{background:rgba(46,94,122,.15);color:#2E5E7A}
.badge.ok{background:var(--pale);color:var(--head)}
.badge.bad{background:rgba(184,74,57,.14);color:var(--danger)}
body.dark .badge.warn{color:#E3B35B}
body.dark .badge.info{color:#7BB2D4}
/* light beige highlight on table rows */
tbody tr{transition:background .18s,box-shadow .18s}
tbody tr:has(td){cursor:pointer}
tbody tr:has(td):hover{background:#FCF9F5;box-shadow:0 6px 16px rgba(120,95,65,.07)}
tbody tr.picked,tbody tr.picked:hover{background:#FAF6F0;box-shadow:0 6px 16px rgba(120,95,65,.11)}
body.dark tbody tr:has(td):hover{background:#242220}
body.dark tbody tr.picked{background:#2C2925}
@media(max-width:760px){
  body{display:block}
  aside{position:static;width:auto;height:auto}
  main{padding:20px 16px}
}
</style>
</head>
<body>
@php
    $menu = [
        'overview'   => ['Dashboard', 'M3 11l9-8 9 8M5 10v11h14V10'],
        'categories' => ['Categories', 'M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z'],
        'products'   => ['Products', 'M4 13v5h16v-5zM6 13V8h12v5M5 18v2M19 18v2'],
        'orders'     => ['Orders', 'M5 8h14v13H5zM9 8V6a3 3 0 016 0v2'],
        'customers'  => ['Customers', 'M12 11a4 4 0 100-8 4 4 0 000 8zM4 21c1-8 15-8 16 0'],
        'reviews'    => ['Reviews', 'M12 3l3 6 6 1-4.5 4 1 7-5.5-3-5.5 3 1-7L3 10l6-1z'],
    ];
@endphp

<aside>
    <div class="brand">
        <span class="mark"><svg viewBox="0 0 24 24"><path d="M4 13v5h16v-5M6 13V9a2 2 0 012-2h8a2 2 0 012 2v4M5 18v2M19 18v2"/></svg></span>
        FurniHome
    </div>
    @foreach($menu as $key => [$label, $icon])
        <a href="{{ url('admin/' . $key) }}" class="{{ request()->is('admin/' . $key . '*') ? 'on' : '' }}">
            <svg viewBox="0 0 24 24"><path d="{{ $icon }}"/></svg>
            {{ $label }}
        </a>
    @endforeach
    <form method="post" action="{{ route('logout') }}">
        @csrf
        <button><svg viewBox="0 0 24 24"><path d="M10 4H4v16h6M9 12h11M16 8l4 4-4 4"/></svg> Logout</button>
    </form>
</aside>

<main>
    <div class="top">
        <input id="filter" type="search" placeholder="Search this page..." aria-label="Search this page">
        <div class="actions">
            <button type="button" id="theme" aria-label="Light or dark mode">
                <svg class="moon" viewBox="0 0 24 24"><path d="M21 13A9 9 0 1111 3a7 7 0 0010 10z"/></svg>
                <svg class="sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2M5 5l1.5 1.5M17.5 17.5L19 19M5 19l1.5-1.5M17.5 6.5L19 5"/></svg>
            </button>
            <div class="profile">
                <span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                {{ auth()->user()->name }}
            </div>
        </div>
    </div>

    @yield('content')
</main>

<script>
document.body.classList.toggle('dark', localStorage.getItem('theme') === 'dark');
document.getElementById('theme').onclick = () => {
    const dark = document.body.classList.toggle('dark');
    localStorage.setItem('theme', dark ? 'dark' : 'light');
};

// hide table rows and category rows that do not match
document.getElementById('filter').oninput = (e) => {
    const q = e.target.value.trim().toLowerCase();
    document.querySelectorAll('main table tr, main .card > div.row').forEach((row) => {
        if (row.querySelector('th')) return;
        const typed = [...row.querySelectorAll('input:not([type=hidden]):not([type=file])')].map((i) => i.value);
        const text = (row.textContent + ' ' + typed.join(' ')).toLowerCase();
        row.style.display = text.includes(q) ? '' : 'none';
    });
};
// stat cards: add an icon and a link
const stats = {
    'Total sales': ['orders', 'M3 6h18v13H3zM3 10h18M16 15h2'],
    'Orders': ['orders', @json($menu['orders'][1])],
    'Customers': ['customers', @json($menu['customers'][1])],
    'Products': ['products', @json($menu['products'][1])],
    'Categories': ['categories', @json($menu['categories'][1])],
};
document.querySelectorAll('.stats .card').forEach((card) => {
    const value = card.querySelector('b');
    const label = card.textContent.replace(value.textContent, '').trim();
    if (!stats[label]) return;
    const [page, icon] = stats[label];
    const link = document.createElement('a');
    link.className = 'card';
    link.href = @json(url('admin')) + '/' + page;
    link.innerHTML = `<span class="icon"><svg viewBox="0 0 24 24"><path d="${icon}"/></svg></span><div>${card.innerHTML}</div>`;
    card.replaceWith(link);
});

// coloured order status and out of stock labels
const colours = { pending: 'warn', processing: 'info', delivered: 'ok', completed: 'ok', cancelled: 'bad' };
const badge = (cell, type, text) => {
    const span = document.createElement('span');
    span.className = 'badge ' + type;
    span.textContent = text;
    cell.replaceChildren(span);
};
document.querySelectorAll('main table').forEach((table) => {
    const heads = [...table.querySelectorAll('th')].map((th) => th.textContent.trim().toLowerCase());
    table.querySelectorAll('tr').forEach((row) => {
        const cells = row.querySelectorAll('td');
        cells.forEach((cell, i) => {
            const text = cell.textContent.trim();
            if (heads[i] === 'status' && colours[text.toLowerCase()]) {
                badge(cell, colours[text.toLowerCase()], text.charAt(0).toUpperCase() + text.slice(1));
            }
            if (heads[i] === 'stock' && text === '0') badge(cell, 'bad', 'Out of stock');
        });
    });
});

// click a row to keep it highlighted, click again to remove
document.querySelector('main').addEventListener('click', (e) => {
    const row = e.target.closest('tr');
    if (!row || !row.querySelector('td')) return;
    const picked = row.classList.contains('picked');
    document.querySelectorAll('tr.picked').forEach((r) => r.classList.remove('picked'));
    row.classList.toggle('picked', !picked);
});
</script>
</body>
</html>



