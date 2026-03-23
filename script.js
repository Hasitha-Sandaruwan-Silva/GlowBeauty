document.addEventListener('DOMContentLoaded', function () {
    var btn = document.getElementById('hamburgerBtn');
    var nav = document.getElementById('navLinks');
    if (btn && nav) {
        btn.addEventListener('click', function () { nav.classList.toggle('open'); });
        nav.querySelectorAll('a').forEach(function (a) { a.addEventListener('click', function () { nav.classList.remove('open'); }); });
    }
    updateWishlistUI();
    updateWishlistCount();
});

window.addEventListener('scroll', function () {
    var b = document.getElementById('scrollTopBtn');
    if (b) b.style.display = window.scrollY > 400 ? 'block' : 'none';
});

// Wishlist (localStorage)
function getWishlist() { try { return JSON.parse(localStorage.getItem('glowWishlist') || '[]'); } catch(e) { return []; } }
function saveWishlist(list) { localStorage.setItem('glowWishlist', JSON.stringify(list)); }

function toggleWishlistItem(id, name, price, image, event) {
    if (event) event.stopPropagation();
    var list = getWishlist();
    var idx  = list.findIndex(function(i){ return i.id == id; });
    if (idx > -1) list.splice(idx, 1);
    else list.push({ id: id, name: name, price: price, image: image });
    saveWishlist(list);
    updateWishlistUI();
    updateWishlistCount();
}
function updateWishlistCount() {
    var el = document.getElementById('wishlistCount');
    if (el) el.textContent = getWishlist().length;
}
function updateWishlistUI() {
    var list = getWishlist();
    document.querySelectorAll('.product-card').forEach(function(card) {
        var btn = card.querySelector('.wishlist-btn');
        if (btn) btn.classList.toggle('active', list.some(function(i){ return i.id == card.dataset.id; }));
    });
}
function toggleWishlist() {
    var ov = document.getElementById('wishlistOverlay');
    if (!ov) return;
    ov.classList.toggle('open');
    if (ov.classList.contains('open')) renderWishlistPanel();
}
function closeWishlistOnBg(e) {
    if (e.target === document.getElementById('wishlistOverlay'))
        document.getElementById('wishlistOverlay').classList.remove('open');
}
function renderWishlistPanel() {
    var list = getWishlist();
    var body = document.getElementById('wishlistBody');
    if (!body) return;
    if (!list.length) { body.innerHTML = '<p class="empty-msg">Your wishlist is empty.</p>'; return; }
    body.innerHTML = list.map(function(item) {
        return '<div class="wishlist-item">' +
            '<img src="' + item.image + '" alt="">' +
            '<div class="wishlist-item-info"><h4>' + item.name + '</h4>' +
            '<p>Rs. ' + Number(item.price).toLocaleString('en-LK',{minimumFractionDigits:2}) + '</p></div>' +
            '<button class="wishlist-remove" onclick="removeFromWishlist(' + item.id + ')"><i class="fas fa-times"></i></button>' +
            '</div>';
    }).join('');
}
function removeFromWishlist(id) {
    saveWishlist(getWishlist().filter(function(i){ return i.id != id; }));
    updateWishlistUI(); updateWishlistCount(); renderWishlistPanel();
}
