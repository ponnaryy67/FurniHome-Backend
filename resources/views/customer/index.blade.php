<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>FurniHome</title>

<style>
:root{
  --bg:#FAF7F2;--surface:#FFFFFF;--surface-soft:#F0E6D8;--hero-a:#EFE4D4;--hero-b:#E5D5C0;
  --border:#E5D9C8;--text:#2E2A26;--muted:#6D635A;--accent:#5F8574;--accent-dark:#35574A;
  --accent-soft:#E3EDE7;--danger:#B84A39;--danger-soft:rgba(184,74,57,.12);
  --warn:#9A6712;--warn-soft:rgba(180,126,28,.14);--info:#2E5E7A;--info-soft:rgba(46,94,122,.13);
  --shadow:0 8px 24px rgba(53,87,74,.06);--shadow-hover:0 16px 34px rgba(53,87,74,.13)
}
body.dark{
  --bg:#121212;--surface:#1C1C1C;--surface-soft:#161616;--hero-a:#1F2824;--hero-b:#181B19;
  --border:#2E2E2E;--text:#F1EFEA;--muted:#A9A29A;--accent:#6C9683;--accent-dark:#47695A;
  --accent-soft:rgba(108,150,131,.16);--danger:#E07A6B;--danger-soft:rgba(224,122,107,.16);
  --warn:#E3B35B;--warn-soft:rgba(227,179,91,.16);--info:#7BB2D4;--info-soft:rgba(123,178,212,.16);
  --shadow:0 10px 28px rgba(0,0,0,.38);--shadow-hover:0 18px 38px rgba(0,0,0,.55)
}
*{box-sizing:border-box}
body{margin:0;display:flex;min-height:100vh;font-family:'Segoe UI',system-ui,-apple-system,sans-serif;background:var(--bg);color:var(--text);transition:background .2s,color .2s}

aside{width:252px;flex-shrink:0;background:var(--surface-soft);border-right:1px solid var(--border);padding:26px 14px;display:flex;flex-direction:column;gap:4px;position:sticky;top:0;height:100vh}
.brand{display:flex;align-items:center;justify-content:center;gap:10px;margin:0 0 18px;padding-bottom:16px;border-bottom:1px solid var(--border)}
.brand-mark{width:38px;height:38px;border-radius:12px;display:grid;place-items:center;background:linear-gradient(135deg,var(--accent),var(--accent-dark));color:#fff;overflow:hidden;flex-shrink:0;box-shadow:0 6px 14px rgba(53,87,74,.2)}
.brand-mark img{width:100%;height:100%;object-fit:cover;display:block}
.brand-mark svg{width:22px;height:22px;stroke:#fff}
aside h2{margin:0;font-family:Georgia,serif;font-size:21px;color:var(--accent-dark);letter-spacing:.2px}
body.dark aside h2{color:var(--text)}
aside a,aside button{display:flex;gap:12px;align-items:center;width:100%;padding:11px 14px;border:0;border-radius:12px;background:none;color:var(--text);font:inherit;font-size:14.5px;text-decoration:none;cursor:pointer;transition:background .18s,color .18s,transform .15s}
aside a:hover,aside button:hover{background:rgba(95,133,116,.13);transform:translateX(2px)}
aside a.on{background:linear-gradient(135deg,var(--accent),var(--accent-dark));color:#fff;font-weight:600;box-shadow:0 6px 16px rgba(53,87,74,.22)}
aside form{margin-top:auto;padding-top:12px;border-top:1px solid var(--border)}
svg{width:20px;height:20px;fill:none;stroke:currentColor;stroke-width:1.8;flex-shrink:0}

main{flex:1;min-width:0;padding:28px 34px;overflow-x:auto}
h1,h2{color:var(--accent-dark);margin:0}
body.dark h1,body.dark h2{color:var(--text)}
input,textarea,select{padding:11px 15px;background:var(--surface);color:var(--text);border:1px solid var(--border);border-radius:12px;font:inherit;margin:4px 0;outline:none;transition:border-color .18s,box-shadow .18s}
input:focus,textarea:focus,select:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(95,133,116,.18)}

.btn{background:linear-gradient(135deg,var(--accent),var(--accent-dark));color:#fff;border:0;border-radius:999px;padding:10px 20px;font:inherit;font-size:14px;font-weight:600;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;justify-content:center;gap:8px;transition:filter .18s,transform .18s,box-shadow .18s}
.btn:hover{filter:brightness(1.06);transform:translateY(-1px);box-shadow:0 8px 18px rgba(53,87,74,.2)}
.btn:disabled{background:#9E9A94;cursor:not-allowed;transform:none;box-shadow:none;filter:none}
.btn-ghost{background:var(--surface);color:var(--text);border:1px solid var(--border)}
.btn-ghost:hover{background:var(--accent-soft);border-color:var(--accent)}
.btn-fav.active{background:var(--danger-soft);color:var(--danger);border-color:rgba(184,74,57,.35)}

.top{display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:16px;margin-bottom:22px}
.top-left{display:flex;align-items:center;gap:12px;flex:1;min-width:220px}
.search{position:relative;flex:1;max-width:380px}
.search input{width:100%;border-radius:999px;margin:0;padding-left:18px}
.search-results{
  position:absolute;top:calc(100% + 8px);left:0;right:0;z-index:50;
  background:var(--surface);border:1px solid var(--border);border-radius:16px;
  box-shadow:var(--shadow-hover);overflow:hidden;display:none
}
.search-results.open{display:block}
.search-item{
  display:flex;align-items:center;gap:12px;padding:10px 14px;
  text-decoration:none;color:var(--text);border-bottom:1px solid var(--border);
  transition:background .15s
}
.search-item:last-child{border-bottom:0}
.search-item:hover{background:var(--accent-soft)}
.search-item img{
  width:42px;height:42px;border-radius:10px;object-fit:cover;
  background:var(--surface-soft);flex-shrink:0
}
.search-item-meta{min-width:0;flex:1}
.search-item-name{font-weight:600;font-size:14px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.search-item-sub{font-size:12px;color:var(--muted)}
.search-empty{padding:14px;font-size:13.5px;color:var(--muted);text-align:center}

.actions{display:flex;align-items:center;gap:10px}
#theme,.round,.menu-btn{position:relative;display:grid;place-items:center;flex-shrink:0;width:42px;height:42px;padding:0;border-radius:50%;border:1px solid var(--border);background:var(--surface);color:var(--accent-dark);cursor:pointer;text-decoration:none;transition:border-color .18s,transform .18s,background .18s}
.menu-btn{display:none}
body.dark #theme,body.dark .round,body.dark .menu-btn{color:var(--text)}
#theme:hover,.round:hover,.menu-btn:hover{border-color:var(--accent);background:var(--accent-soft);transform:translateY(-1px)}
#theme .sun,.dark #theme .moon{display:none}
.dark #theme .sun{display:block}
.badge{position:absolute;top:-4px;right:-4px;min-width:18px;height:18px;padding:0 5px;border-radius:999px;background:var(--accent-dark);color:#fff;font-size:11px;font-weight:700;display:grid;place-items:center;border:2px solid var(--bg)}

.profile{display:flex;align-items:center;gap:10px;padding:4px 12px 4px 4px;border-radius:999px;background:var(--surface);border:1px solid var(--border);color:inherit;text-decoration:none;font-weight:600;font-size:14px;transition:border-color .18s}
.profile:hover{border-color:var(--accent)}
.profile span.avatar{display:grid;place-items:center;flex-shrink:0;width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--accent-dark));color:#fff;font-weight:700}
.profile span.name{background:none;width:auto;height:auto;border-radius:0;color:inherit}

.hero{display:grid;grid-template-columns:1.35fr .85fr;align-items:center;gap:28px;margin:0 0 22px;padding:32px 36px;border-radius:22px;border:1px solid var(--border);background:radial-gradient(circle at 90% 15%,rgba(95,133,116,.18),transparent 45%),linear-gradient(135deg,var(--surface) 0%,var(--hero-a) 100%);box-shadow:var(--shadow)}
.hero-tag{display:inline-flex;align-items:center;gap:6px;padding:5px 12px;border-radius:999px;background:var(--accent-soft);color:var(--accent-dark);font-size:11.5px;font-weight:700;letter-spacing:.5px;text-transform:uppercase}
body.dark .hero-tag{color:var(--accent)}
.hero h1{font:700 36px/1.15 Georgia,serif;margin:12px 0 8px}
.hero p{margin:0 0 20px;color:var(--muted);font-size:15px;max-width:460px}
.hero-actions{display:flex;flex-wrap:wrap;gap:10px}

.hero-visual{
    position:relative;border-radius:20px;overflow:hidden;border:1px solid var(--border);
    background:linear-gradient(135deg,#E9DFD0,#C8D5C9);min-height:240px;height:240px;
    box-shadow:0 12px 28px rgba(46,42,38,.12);
}
.hero-visual img{width:100%;height:100%;position:absolute;inset:0;object-fit:cover;display:block;transition:transform .5s ease}
.hero-visual:hover img{transform:scale(1.04)}
.hero-visual::after{
    content:"";position:absolute;inset:0;
    background:linear-gradient(to top,rgba(25,35,29,.55) 0%,rgba(25,35,29,.12) 35%,transparent 70%);
    pointer-events:none;
}
.hero-visual .hero-heading{
    position:absolute;top:18px;left:18px;z-index:2;padding:7px 12px;border-radius:999px;
    background:rgba(255,255,255,.88);color:#35574A;font-size:10px;font-weight:700;letter-spacing:1px;
}
.hero-meta{
    position:absolute;z-index:3;left:14px;right:14px;bottom:14px;display:flex;justify-content:space-between;align-items:center;
    padding:13px 16px;border-radius:13px;background:rgba(255,255,255,.91);backdrop-filter:blur(10px);
    color:#2E2A26;font-size:13px;box-shadow:0 5px 18px rgba(0,0,0,.08);
}
.hero-meta span{color:#6D635A}
.hero-meta strong{color:#35574A}
.hero-visual .hero-fallback{display:none}
.hero-visual.no-image{background:radial-gradient(circle at 75% 25%,rgba(255,255,255,.65),transparent 35%),linear-gradient(135deg,#E5EDE5,#D8C7AE)}
.hero-visual.no-image .hero-heading{display:none}
.hero-visual.no-image .hero-fallback{position:absolute;inset:0;display:flex;flex-direction:column;justify-content:center;align-items:center;gap:6px;padding:18px 20px 72px;color:#35574A;text-align:center}
.hero-fallback .fallback-icon{font-size:44px;line-height:1}
.hero-fallback strong{font-family:Georgia,serif;font-size:20px}
.hero-fallback small{font-size:12px;color:#6D635A}
body.dark .hero-meta{background:rgba(28,28,28,.91);color:var(--text)}
body.dark .hero-meta span{color:var(--muted)}
body.dark .hero-meta strong{color:var(--accent)}

.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:18px;margin-bottom:22px}
.card{background:var(--surface);border:1px solid var(--border);border-radius:18px;padding:20px;margin-bottom:16px;box-shadow:var(--shadow)}
.product-card{display:flex;flex-direction:column;margin-bottom:0;transition:transform .2s,box-shadow .2s,border-color .2s}
.product-card:hover{transform:translateY(-4px);border-color:var(--accent);box-shadow:var(--shadow-hover)}
.product-card .img-wrap{position:relative;overflow:hidden;border-radius:14px;background:var(--surface-soft);margin-bottom:14px}
.product-card img{width:100%;height:176px;object-fit:cover;display:block;transition:transform .3s}
.product-card:hover img{transform:scale(1.04)}
.product-title{font-weight:600;font-size:15.5px;margin:0 0 6px}
.product-meta{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:14px}
.price{font-size:18px;font-weight:700;color:var(--accent-dark)}
body.dark .price{color:var(--accent)}
.stock-pill{font-size:12px;font-weight:600;padding:3px 9px;border-radius:999px;background:var(--accent-soft);color:var(--accent-dark)}
.stock-pill.out{background:var(--danger-soft);color:var(--danger)}
.product-actions{display:flex;gap:8px;margin-top:auto}
.product-actions .btn{flex:1}
.card b{font-size:26px;line-height:1.15;display:block;color:var(--accent-dark)}
body.dark .card b{color:var(--text)}
.card small.label{color:var(--muted);font-size:13px}

.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:22px}
.stat{display:flex;align-items:center;gap:14px;margin:0;color:inherit;text-decoration:none;transition:transform .2s,box-shadow .2s,border-color .2s}
.stat:hover{transform:translateY(-3px);border-color:var(--accent);box-shadow:var(--shadow-hover)}
.icon{display:grid;place-items:center;flex-shrink:0;width:48px;height:48px;border-radius:14px;background:var(--accent-soft);color:var(--accent-dark);transition:background .2s,color .2s}
body.dark .icon{color:var(--accent)}
.stat:hover .icon{background:var(--accent);color:#fff}

.section-head{display:flex;justify-content:space-between;align-items:center;margin:6px 0 12px}
.section-head h2{font-size:19px}
.section-head a{color:var(--accent-dark);font-size:14px;font-weight:600;text-decoration:none}
body.dark .section-head a{color:var(--accent)}

.table-card{padding:6px 18px}
table{width:100%;border-collapse:collapse}
th{color:var(--muted);font-size:12.5px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;background:var(--surface-soft)}
th:first-child{border-radius:10px 0 0 10px}
th:last-child{border-radius:0 10px 10px 0}
td,th{text-align:left;padding:14px 14px;border-bottom:1px solid var(--border);vertical-align:middle}
th:last-child,td:last-child{text-align:right;white-space:nowrap}
tbody tr{transition:background .15s}
tbody tr:hover{background:rgba(95,133,116,.06)}
tr:last-child td{border-bottom:0}

.status{display:inline-flex;align-items:center;padding:4px 11px;border-radius:999px;font-size:12.5px;font-weight:600;background:var(--info-soft);color:var(--info)}
.status.pending,.status.processing{background:var(--warn-soft);color:var(--warn)}
.status.completed,.status.delivered,.status.paid{background:var(--accent-soft);color:var(--accent-dark)}
.status.cancelled,.status.failed{background:var(--danger-soft);color:var(--danger)}

.form-card{max-width:560px;display:flex;flex-direction:column;gap:12px}
.reviews-list{display:flex;flex-direction:column;gap:12px;margin-top:14px}
.review-card{position:relative;margin-bottom:0;padding-right:52px}
.review-head{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.review-del-btn{
  position:absolute;top:14px;right:14px;
  width:32px;height:32px;border-radius:50%;
  border:1px solid var(--border);background:var(--surface);
  color:var(--muted);font-size:18px;line-height:1;
  display:grid;place-items:center;cursor:pointer;
  transition:background .15s,color .15s,border-color .15s,transform .15s
}
.review-del-btn:hover{
  background:var(--danger-soft);color:var(--danger);
  border-color:rgba(184,74,57,.35);transform:scale(1.06)
}

.alert{padding:13px 18px;border-radius:14px;font-weight:500;border:1px solid var(--border);background:var(--accent-soft);color:var(--accent-dark)}
.alert.err{background:var(--danger-soft);color:var(--danger);border-color:rgba(184,74,57,.3)}

.backdrop{display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);backdrop-filter:blur(2px);z-index:30}
.backdrop.open{display:block}

@media(max-width:1100px){
    .stats{grid-template-columns:repeat(2,1fr)}
}
@media(max-width:900px){
    aside{position:fixed;left:-264px;top:0;bottom:0;height:100vh;z-index:40;transition:left .22s}
    aside.open{left:0}
    .menu-btn{display:grid}
    main{padding:20px 18px}
    .hero{grid-template-columns:1fr;padding:26px 22px}
    .hero h1{font-size:30px}
}
@media(max-width:560px){
    .stats{grid-template-columns:1fr}
    .profile .name{display:none}
}
</style>
</head>

<body>

@php
$menu = [
    'dashboard' => ['Dashboard', 'M3 11l9-8 9 8M5 10v11h14V10'],
    'orders' => ['My Orders', 'M5 8h14v13H5zM9 8V6a3 3 0 016 0v2'],
    'wishlist' => ['My Wishlist', 'M12 20S3 14 3 8.500a4.500 4.500 0 019-1 4.500 4.500 0 019 1C21 14 12 20 12 20z'],
    'profile' => ['My Profile', 'M12 11a4 4 0 100-8 4 4 0 000 8zM4 21c1-8 15-8 16 0'],
    'address' => ['Shipping Address', 'M12 21s-7-7-7-12a7 7 0 0114 0c0 5-7 12-7 12zM12 11a2 2 0 100-4 2 2 0 000 4z'],
    'reviews' => ['My Reviews', 'M12 3l3 6 6 1-4.500 4 1 7-5.500-3-5.500 3 1-7L3 10l6-1z'],
    'settings' => ['Settings', 'M4 7h16M4 17h16M9 4v6M15 14v6'],
];

$totalSpent = $orders->where('status', '!=', 'cancelled')->sum('total');

$resolveLocalPath = function ($path) {
    $trim = trim((string) ($path ?? ''));
    if ($trim === '') {
        return null;
    }
    if (\Illuminate\Support\Str::startsWith($trim, ['http://', 'https://'])) {
        return $trim;
    }
    $clean = ltrim(preg_replace('#^(storage/|public/)#', '', $trim), '/');
    if (is_file(public_path('storage/' . $clean))) {
        return asset('storage/' . $clean) . '?v=' . @filemtime(public_path('storage/' . $clean));
    }
    if (is_file(public_path($clean))) {
        return asset($clean) . '?v=' . @filemtime(public_path($clean));
    }
    return null;
};

$resolveProductSrc = function ($img, $categoryName = null, $categoryImg = null, $productId = 0) use ($resolveLocalPath) {
    if ($url = $resolveLocalPath($img)) {
        return $url;
    }
    if ($url = $resolveLocalPath($categoryImg)) {
        return $url;
    }
    $slug = \Illuminate\Support\Str::slug($categoryName ?: 'furniture');
    $seed = (int) $productId > 0 ? ($slug . '-' . (int) $productId) : ($slug ?: 'furniture');
    return 'https://picsum.photos/seed/' . $seed . '/800/600';
};
@endphp

<div class="backdrop" id="backdrop"></div>

<aside id="sidebar">
    <div class="brand">
        <span class="brand-mark" aria-hidden="true">
            <img src="{{ asset('images/logo.png') }}"
                 alt="FurniHome Logo"
                 onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
            <svg viewBox="0 0 24 24" style="display:none">
                <path d="M4 13v5h16v-5M6 13V9a2 2 0 012-2h8a2 2 0 012 2v4M5 18v2M19 18v2"/>
            </svg>
        </span>
        <h2>FurniHome</h2>
    </div>

    @foreach($menu as $key => [$label, $icon])
        <a class="{{ $page === $key ? 'on' : '' }}"
           href="{{ route('customer.dashboard', ['page' => $key]) }}">
            <svg viewBox="0 0 24 24"><path d="{{ $icon }}"/></svg>
            {{ $label }}
        </a>
    @endforeach

    <form method="post" action="{{ route('logout') }}">
        @csrf
        <button>
            <svg viewBox="0 0 24 24"><path d="M10 4H4v16h6M9 12h11M16 8l4 4-4 4"/></svg>
            Logout
        </button>
    </form>
</aside>

<main>
    <div class="top">
        <div class="top-left">
            <button type="button" class="menu-btn" id="menuBtn" aria-label="Toggle navigation" title="Menu">
                <svg viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>

            <form class="search" method="get" action="{{ route('customer.dashboard') }}" autocomplete="off">
                <input type="hidden" name="page" value="shop">
                <input id="searchInput"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search for furniture..."
                       aria-label="Search for furniture">
                <div class="search-results" id="searchResults" role="listbox"></div>
            </form>
        </div>

        <div class="actions">
            <button type="button" id="theme" aria-label="Toggle light or dark mode" title="Light or dark mode">
                <svg class="moon" viewBox="0 0 24 24"><path d="M21 13A9 9 0 1111 3a7 7 0 0010 10z"/></svg>
                <svg class="sun" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="4"/>
                    <path d="M12 2v2M12 20v2M2 12h2M20 12h2M5 5l1.500 1.500M17.500 17.500L19 19M5 19l1.500-1.500M17.500 6.500L19 5"/>
                </svg>
            </button>

            <a class="round" href="?page=wishlist" aria-label="My Wishlist" title="My Wishlist">
                <svg viewBox="0 0 24 24"><path d="{{ $menu['wishlist'][1] }}"/></svg>
                @if($saved->count() > 0)
                    <span class="badge">{{ $saved->count() }}</span>
                @endif
            </a>

            <a class="profile" href="?page=profile" title="My Profile">
                <span class="avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                <span class="name">{{ $user->name }}</span>
            </a>
        </div>
    </div>

    @if(session('ok'))
        <p class="card alert">{{ session('ok') }}</p>
    @endif

    @if($errors->any())
        <p class="card alert err">{{ $errors->first() }}</p>
    @endif

    @if($page === 'dashboard')
        <div class="hero">
            <div class="hero-copy">
                <span class="hero-tag">Customer Portal</span>
                <h1>Welcome back, {{ $user->name }}</h1>
                <p>Discover thoughtfully crafted furniture and track your recent orders in one place.</p>
                <div class="hero-actions">
                    <a class="btn" href="?page=shop">Start Shopping →</a>
                    <a class="btn btn-ghost" href="?page=orders">View Orders</a>
                </div>
            </div>

            <div class="hero-visual">
                <img src="{{ asset('images/hero.jpg') }}"
                     alt="Beautiful modern living room"
                     onerror="this.style.display='none'; this.parentElement.classList.add('no-image');">
                <span class="hero-heading">CURATED FOR YOUR HOME</span>
                <div class="hero-fallback">
                    <span class="fallback-icon">⌂</span>
                    <strong>Make Yourself at Home</strong>
                    <small>Beautiful furniture for beautiful living.</small>
                </div>
                <div class="hero-meta">
                    <span>Active Account</span>
                    <strong>{{ $orders->where('status', '!=', 'cancelled')->count() }} Orders</strong>
                </div>
            </div>
        </div>

        <div class="stats">
            @foreach([
                ['orders', $menu['orders'][1], $orders->count(), 'Total Orders'],
                ['wishlist', $menu['wishlist'][1], $saved->count(), 'Wishlist Items'],
                ['reviews', $menu['reviews'][1], $reviews->count(), 'My Reviews'],
                ['orders', 'M3 6h18v13H3zM3 10h18M16 15h2', '$'.number_format($totalSpent, 2), 'Total Spent'],
            ] as [$link, $icon, $value, $label])
                <a class="card stat" href="?page={{ $link }}">
                    <span class="icon"><svg viewBox="0 0 24 24"><path d="{{ $icon }}"/></svg></span>
                    <div>
                        <b>{{ $value }}</b>
                        <small class="label">{{ $label }}</small>
                    </div>
                </a>
            @endforeach
        </div>
    @else
        <div class="section-head">
            <h2>{{ $menu[$page][0] ?? 'Shop' }}</h2>
        </div>
    @endif

    @if(in_array($page, ['dashboard', 'orders']))
        <div class="card table-card">
            <table>
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Item</th>
                        <th>Status</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($page === 'dashboard' ? $orders->take(3) : $orders as $o)
                    @php $st = strtolower($o->status); @endphp
                    <tr>
                        <td>
                            <strong>#{{ $o->id }}</strong><br>
                            <small class="label">{{ $o->created_at->format('M j, Y') }}</small>
                        </td>
                        <td>{{ $o->items->pluck('product.name')->join(', ') }}</td>
                        <td><span class="status {{ $st }}">{{ ucfirst($o->status) }}</span></td>
                        <td><strong>${{ number_format($o->total, 2) }}</strong></td>
                    </tr>
                @empty
                    <tr><td colspan="4">No orders yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    @endif

    @if($page === 'shop')
        <div class="grid">
            @forelse($products as $p)
                @php
                    $catName = optional($p->category)->name;
                    $catImg = optional($p->category)->image;
                    $src = $p->image_url ?? $resolveProductSrc($p->image ?? '', $catName, $catImg, (int) $p->id);
                    $fallbackSrc = $resolveProductSrc(null, $catName, $catImg, (int) $p->id);
                    $isFav = $saved->contains($p->id);
                @endphp

                <div class="card product-card">
                    <div class="img-wrap">
                        <img src="{{ $src }}"
                             alt="{{ $p->name }}"
                             onerror="if(!this.dataset.tried){this.dataset.tried='1';this.src='{{ $fallbackSrc }}';}">
                    </div>

                    <p class="product-title">{{ $p->name }}</p>

                    <div class="product-meta">
                        <span class="price">${{ number_format($p->price, 2) }}</span>
                        <span class="stock-pill {{ $p->stock < 1 ? 'out' : '' }}">
                            {{ $p->stock < 1 ? 'Out of stock' : $p->stock . ' in stock' }}
                        </span>
                    </div>

                    <form class="product-actions" method="post">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $p->id }}">
                        <button class="btn" formaction="{{ route('customer.save', 'order') }}" @disabled($p->stock < 1)>Buy now</button>
                        <button class="btn btn-ghost btn-fav {{ $isFav ? 'active' : '' }}"
                                formaction="{{ route('customer.save', 'wishlist') }}"
                                aria-label="Toggle wishlist">
                            {{ $isFav ? '♥' : '♡' }}
                        </button>
                    </form>
                </div>
            @empty
                <p class="card">Nothing here yet.</p>
            @endforelse
        </div>
    @elseif($page === 'wishlist')
        @php
            $wishlistRows = isset($wishlistItems)
                ? collect($wishlistItems)
                : $products->whereIn('id', $saved)->map(fn ($p) => (object) [
                    'wishlist_id' => null,
                    'product_id' => $p->id,
                    'name' => $p->name,
                    'price' => $p->price,
                    'stock' => $p->stock,
                    'image' => $p->image,
                    'image_url' => $p->image_url ?? null,
                    'category_name' => optional($p->category)->name,
                    'category_image' => optional($p->category)->image,
                ]);
        @endphp

        <p class="card" style="margin-bottom:14px">
            Saved items: <strong>{{ $wishlistRows->count() }}</strong>
        </p>

        <div class="grid">
            @forelse($wishlistRows as $item)
                @php
                    $productId = (int) ($item->product_id ?? $item->id);
                    $catName = $item->category_name ?? null;
                    $catImg = $item->category_image ?? null;
                    $src = $item->image_url ?? $resolveProductSrc($item->image ?? '', $catName, $catImg, $productId);
                    $fallbackSrc = $resolveProductSrc(null, $catName, $catImg, $productId);
                    $stock = (int) ($item->stock ?? 0);
                @endphp

                <div class="card product-card">
                    <div class="img-wrap">
                        <img src="{{ $src }}"
                             alt="{{ $item->name }}"
                             onerror="if(!this.dataset.tried){this.dataset.tried='1';this.src='{{ $fallbackSrc }}';}">
                    </div>

                    <p class="product-title">{{ $item->name }}</p>
                    <small class="label" style="display:block;margin-bottom:8px">
                        Product #{{ $productId }}
                        @if(!empty($item->wishlist_id))
                            · Wishlist #{{ $item->wishlist_id }}
                        @endif
                    </small>

                    <div class="product-meta">
                        <span class="price">${{ number_format((float) ($item->price ?? 0), 2) }}</span>
                        <span class="stock-pill {{ $stock < 1 ? 'out' : '' }}">
                            {{ $stock < 1 ? 'Out of stock' : $stock . ' in stock' }}
                        </span>
                    </div>

                    <form class="product-actions" method="post">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $productId }}">
                        <button class="btn" formaction="{{ route('customer.save', 'order') }}" @disabled($stock < 1)>Buy now</button>
                        <button class="btn btn-ghost btn-fav active"
                                formaction="{{ route('customer.save', 'wishlist') }}"
                                aria-label="Remove from wishlist"
                                title="Remove from wishlist">♥</button>
                    </form>
                </div>
            @empty
                <p class="card">No saved items in your wishlist yet.</p>
            @endforelse
        </div>
    @endif

    @if($page === 'profile')
        <form class="card form-card" method="post" action="{{ route('customer.save', 'profile') }}">
            @csrf
            <input name="name" value="{{ $user->name }}" required>
            <input type="email" name="email" value="{{ $user->email }}" required>
            <button class="btn">Save profile</button>
        </form>
    @elseif($page === 'address')
        <form class="card form-card" method="post" action="{{ route('customer.save', 'address') }}">
            @csrf
            <input name="phone" value="{{ $user->phone }}" placeholder="Phone" required>
            <input name="address" value="{{ $user->address }}" placeholder="Address" required>
            <button class="btn">Save address</button>
        </form>
    @elseif($page === 'settings')
        <form class="card form-card" method="post" action="{{ route('customer.save', 'password') }}">
            @csrf
            <input type="password" name="current_password" placeholder="Current password" required>
            <input type="password" name="password" placeholder="New password" required>
            <input type="password" name="password_confirmation" placeholder="Confirm password" required>
            <button class="btn">Change password</button>
        </form>
    @elseif($page === 'reviews')
        @php
            $bought = $orders->flatMap->items->pluck('product')->filter()->unique('id');
        @endphp

        @if($bought->isNotEmpty())
            <form class="card form-card" method="post" action="{{ route('customer.save', 'review') }}">
                @csrf
                <select name="product_id">
                    @foreach($bought as $p)
                        <option value="{{ $p->id }}">{{ $p->name }}</option>
                    @endforeach
                </select>
                <select name="rating">
                    @foreach([5,4,3,2,1] as $n)
                        <option value="{{ $n }}">{{ $n }} stars</option>
                    @endforeach
                </select>
                <input name="comment" placeholder="Your review" required>
                <button class="btn">Send review</button>
            </form>
        @endif

        <div class="reviews-list">
            @forelse($reviews as $r)
                <div class="card review-card">
                    @if(!empty($r->review_id))
                        <form method="post"
                              action="{{ route('customer.save', 'delete_review') }}"
                              onsubmit="return confirm('Delete this review?')">
                            @csrf
                            <input type="hidden" name="review_id" value="{{ $r->review_id }}">
                            <button type="submit" class="review-del-btn" aria-label="Delete review">&times;</button>
                        </form>
                    @endif
                    <div class="review-head">
                        <strong>{{ $r->name }}</strong>
                        <span>{{ str_repeat('★', (int) $r->rating) }}</span>
                    </div>
                    <p style="margin:6px 0 0">{{ $r->comment }}</p>
                </div>
            @empty
                <p class="card">No reviews yet.</p>
            @endforelse
        </div>
    @endif
</main>

<script>
const sidebar = document.getElementById('sidebar');
const backdrop = document.getElementById('backdrop');
const menuBtn = document.getElementById('menuBtn');
const themeBtn = document.getElementById('theme');

if (localStorage.getItem('theme') === 'dark') {
    document.body.classList.add('dark');
}
themeBtn?.addEventListener('click', () => {
    document.body.classList.toggle('dark');
    localStorage.setItem('theme', document.body.classList.contains('dark') ? 'dark' : 'light');
});

const toggleMenu = (open) => {
    sidebar?.classList.toggle('open', open);
    backdrop?.classList.toggle('open', open);
};
menuBtn?.addEventListener('click', () => toggleMenu(!sidebar?.classList.contains('open')));
backdrop?.addEventListener('click', () => toggleMenu(false));

const searchInput = document.getElementById('searchInput');
const searchResults = document.getElementById('searchResults');
let searchTimer = null;

searchInput?.addEventListener('input', () => {
    clearTimeout(searchTimer);
    const q = searchInput.value.trim();
    if (!q) {
        searchResults?.classList.remove('open');
        return;
    }
    searchTimer = setTimeout(async () => {
        try {
            const res = await fetch(`{{ route('customer.search') }}?q=${encodeURIComponent(q)}`);
            const items = await res.json();
            if (!searchResults) return;
            if (!items.length) {
                searchResults.innerHTML = '<div class="search-empty">No furniture found.</div>';
            } else {
                const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (m) => ({
                    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
                }[m]));

                searchResults.innerHTML = items.map(item => {
                    const fallback = esc(item.fallback_image || 'https://picsum.photos/seed/furniture/120/120');
                    const imgSrc = esc(item.image || fallback);
                    return `
                        <a class="search-item" href="${esc(item.url)}">
                            <img src="${imgSrc}"
                                 alt="${esc(item.name)}"
                                 onerror="if(!this.dataset.tried){this.dataset.tried='1';this.src='${fallback}';}">
                            <div class="search-item-meta">
                                <div class="search-item-name">${esc(item.name)}</div>
                                <div class="search-item-sub">$${esc(item.price)} · ${esc(item.stock)} in stock</div>
                            </div>
                        </a>
                    `;
                }).join('');
            }
            searchResults.classList.add('open');
        } catch (_) {}
    }, 180);
});

document.addEventListener('click', (e) => {
    if (!e.target.closest('.search')) {
        searchResults?.classList.remove('open');
    }
});
</script>
</body>
</html>


