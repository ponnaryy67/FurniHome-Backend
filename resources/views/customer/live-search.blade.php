@php
    $searchProducts = \App\Models\Product::with('category')->get()->map(fn ($p) => [
        'name'  => $p->name,
        'price' => $p->price,
        'stock' => $p->stock,
        'image' => $resolveProductSrc($p->image, optional($p->category)->name),
        'url'   => route('customer.dashboard', ['page' => 'shop', 'search' => $p->name]),
    ])->values();
@endphp

<script>
(() => {
    // copy the search box, which removes the old search code from it
    const oldInput = document.getElementById('searchInput');
    const input = oldInput.cloneNode(true);
    oldInput.replaceWith(input);

    const box = document.getElementById('searchResults');
    const products = @json($searchProducts);

    const escapeText = (value) => String(value ?? '')
        .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;').replace(/'/g, '&#39;');

    const search = () => {
        const q = input.value.trim().toLowerCase();
        if (!q) {
            box.classList.remove('open');
            return;
        }

        // words that start with the letters come first
        const rank = (p) => (' ' + p.name.toLowerCase()).includes(' ' + q) ? 0 : 1;
        const items = products
            .filter((p) => p.name.toLowerCase().includes(q))
            .sort((a, b) => rank(a) - rank(b))
            .slice(0, 8);

        box.innerHTML = items.length
            ? items.map((p) => `
                <a class="search-item" href="${escapeText(p.url)}">
                    <img src="${escapeText(p.image)}" alt="">
                    <div class="search-item-meta">
                        <div class="search-item-name">${escapeText(p.name)}</div>
                        <div class="search-item-sub">$${Number(p.price).toFixed(2)} · ${p.stock > 0 ? p.stock + ' in stock' : 'Out of stock'}</div>
                    </div>
                </a>`).join('')
            : '<div class="search-empty">No furniture found</div>';

        box.classList.add('open');
    };

    input.addEventListener('input', search);
    input.addEventListener('focus', search);
})();
</script>



