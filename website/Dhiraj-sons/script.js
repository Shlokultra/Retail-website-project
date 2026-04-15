// ============================
//  FRESHMART - Main JavaScript
// ============================

// -------- PRODUCT DATA --------
const products = [
  { id: 1, name: "Organic Tomatoes", emoji: "🍅", category: "vegetables", price: 45, unit: "500g", badge: "Organic", rating: 4.8, reviews: 124 },
  { id: 2, name: "Fresh Avocado", emoji: "🥑", category: "fruits", price: 89, oldPrice: 110, unit: "2 pcs", badge: "Sale", rating: 4.7, reviews: 89 },
  { id: 3, name: "Baby Spinach", emoji: "🥬", category: "vegetables", price: 35, unit: "200g", badge: "Organic", rating: 4.6, reviews: 67 },
  { id: 4, name: "Sweet Strawberries", emoji: "🍓", category: "fruits", price: 120, unit: "250g", badge: null, rating: 4.9, reviews: 203 },
  { id: 5, name: "Full Cream Milk", emoji: "🥛", category: "dairy", price: 65, unit: "1 Litre", badge: "Fresh", rating: 4.8, reviews: 312 },
  { id: 6, name: "Farm Eggs", emoji: "🥚", category: "dairy", price: 90, unit: "12 pcs", badge: "Free Range", rating: 4.9, reviews: 445 },
  { id: 7, name: "Broccoli", emoji: "🥦", category: "vegetables", price: 55, unit: "500g", badge: "Organic", rating: 4.5, reviews: 78 },
  { id: 8, name: "Whole Grain Bread", emoji: "🍞", category: "bakery", price: 75, unit: "500g loaf", badge: "Freshly Baked", rating: 4.7, reviews: 156 },
  { id: 9, name: "Alphonso Mango", emoji: "🥭", category: "fruits", price: 150, unit: "3 pcs", badge: "Seasonal", rating: 5.0, reviews: 89 },
  { id: 10, name: "Carrots", emoji: "🥕", category: "vegetables", price: 30, unit: "500g", badge: "Organic", rating: 4.6, reviews: 134 },
  { id: 11, name: "Greek Yogurt", emoji: "🍶", category: "dairy", price: 85, unit: "400g", badge: null, rating: 4.8, reviews: 201 },
  { id: 12, name: "Croissants", emoji: "🥐", category: "bakery", price: 120, unit: "4 pcs", badge: "Freshly Baked", rating: 4.9, reviews: 98 },
  { id: 13, name: "Mixed Nuts", emoji: "🥜", category: "snacks", price: 250, unit: "200g", badge: null, rating: 4.7, reviews: 175 },
  { id: 14, name: "Fresh Corn", emoji: "🌽", category: "vegetables", price: 40, unit: "2 pcs", badge: "Organic", rating: 4.5, reviews: 67 },
  { id: 15, name: "Orange Juice", emoji: "🍊", category: "beverages", price: 95, unit: "1 Litre", badge: "Cold Pressed", rating: 4.8, reviews: 234 },
  { id: 16, name: "Blueberries", emoji: "🫐", category: "fruits", price: 180, oldPrice: 220, unit: "150g", badge: "Sale", rating: 4.9, reviews: 112 },
  { id: 17, name: "Cheddar Cheese", emoji: "🧀", category: "dairy", price: 165, unit: "200g", badge: null, rating: 4.7, reviews: 88 },
  { id: 18, name: "Watermelon", emoji: "🍉", category: "fruits", price: 200, unit: "Whole", badge: "Seasonal", rating: 4.8, reviews: 145 },
  { id: 19, name: "Dark Chocolate Bar", emoji: "🍫", category: "snacks", price: 130, unit: "80g", badge: null, rating: 4.9, reviews: 302 },
  { id: 20, name: "Green Tea", emoji: "🍵", category: "beverages", price: 140, unit: "25 bags", badge: "Organic", rating: 4.7, reviews: 267 },
  { id: 21, name: "Bell Peppers Mix", emoji: "🫑", category: "vegetables", price: 60, unit: "3 pcs", badge: "Organic", rating: 4.6, reviews: 92 },
  { id: 22, name: "Sourdough Bread", emoji: "🫓", category: "bakery", price: 95, unit: "400g", badge: "Freshly Baked", rating: 4.8, reviews: 134 },
  { id: 23, name: "Coconut Water", emoji: "🥥", category: "beverages", price: 80, unit: "330ml", badge: "Natural", rating: 4.6, reviews: 189 },
  { id: 24, name: "Trail Mix", emoji: "🌰", category: "snacks", price: 180, unit: "150g", badge: null, rating: 4.5, reviews: 76 },
];

// -------- STATE --------
let cart = JSON.parse(localStorage.getItem('fm_cart') || '[]');
let currentFilter = 'all';

// -------- INIT --------
document.addEventListener('DOMContentLoaded', () => {
  renderProducts('all');
  updateCartUI();
  initCursor();
  initScrollAnimations();
  initNavScroll();
});

// -------- CURSOR --------
function initCursor() {
  const cursor = document.querySelector('.cursor');
  const follower = document.querySelector('.cursor-follower');
  let mouseX = 0, mouseY = 0;
  let followX = 0, followY = 0;

  document.addEventListener('mousemove', (e) => {
    mouseX = e.clientX;
    mouseY = e.clientY;
    cursor.style.left = mouseX + 'px';
    cursor.style.top = mouseY + 'px';
  });

  function animateFollower() {
    followX += (mouseX - followX) * 0.12;
    followY += (mouseY - followY) * 0.12;
    follower.style.left = followX + 'px';
    follower.style.top = followY + 'px';
    requestAnimationFrame(animateFollower);
  }
  animateFollower();

  document.querySelectorAll('a, button, .cat-card, .product-card').forEach(el => {
    el.addEventListener('mouseenter', () => {
      cursor.style.transform = 'translate(-50%, -50%) scale(1.8)';
      cursor.style.background = 'var(--green-light)';
      follower.style.opacity = '0.2';
    });
    el.addEventListener('mouseleave', () => {
      cursor.style.transform = 'translate(-50%, -50%) scale(1)';
      cursor.style.background = 'var(--green)';
      follower.style.opacity = '0.5';
    });
  });
}

// -------- NAV SCROLL --------
function initNavScroll() {
  const navbar = document.querySelector('.navbar');
  window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 50);
  });
}

// -------- SCROLL ANIMATIONS --------
function initScrollAnimations() {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); } });
  }, { threshold: 0.1 });

  document.querySelectorAll('.cat-card, .feature-card, .about-card').forEach(el => {
    el.classList.add('fade-in');
    observer.observe(el);
  });
}

// -------- RENDER PRODUCTS --------
function renderProducts(filter) {
  currentFilter = filter;
  const grid = document.getElementById('productsGrid');
  const filtered = filter === 'all' ? products : products.filter(p => p.category === filter);

  grid.innerHTML = filtered.map((p, i) => `
    <div class="product-card" style="animation-delay:${i * 0.06}s">
      <div class="product-image">
        ${p.badge ? `<span class="product-badge ${p.badge === 'Sale' ? 'sale' : ''}">${p.badge}</span>` : ''}
        ${p.emoji}
      </div>
      <div class="product-info">
        <div class="product-rating">
          ${'<span class="star">★</span>'.repeat(Math.floor(p.rating))}
          <span style="font-size:0.75rem;color:var(--text-muted);margin-left:4px">${p.rating} (${p.reviews})</span>
        </div>
        <h3>${p.name}</h3>
        <p class="product-unit">${p.unit}</p>
        <div class="product-footer">
          <div class="product-price">
            ${p.oldPrice ? `<span class="old-price">₹${p.oldPrice}</span>` : ''}
            ₹${p.price}
          </div>
          <button class="add-to-cart" onclick="addToCart(${p.id})" title="Add to cart">+</button>
        </div>
      </div>
    </div>
  `).join('');

  // Update filter buttons
  document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
  const btns = document.querySelectorAll('.filter-btn');
  btns.forEach(btn => {
    if (btn.textContent.toLowerCase() === filter || (filter === 'all' && btn.textContent === 'All')) {
      btn.classList.add('active');
    }
  });

  // Scroll to products
  if (filter !== 'all') {
    document.getElementById('products').scrollIntoView({ behavior: 'smooth', block: 'start' });
  }
}

function filterCategory(cat) {
  renderProducts(cat);
}

// -------- CART --------
function addToCart(productId) {
  const product = products.find(p => p.id === productId);
  const existing = cart.find(item => item.id === productId);

  if (existing) {
    existing.qty += 1;
  } else {
    cart.push({ ...product, qty: 1 });
  }

  saveCart();
  updateCartUI();
  showToast(`${product.emoji} ${product.name} added to cart!`);
}

function removeFromCart(productId) {
  cart = cart.filter(item => item.id !== productId);
  saveCart();
  updateCartUI();
  renderCart();
}

function updateQty(productId, delta) {
  const item = cart.find(i => i.id === productId);
  if (!item) return;
  item.qty += delta;
  if (item.qty <= 0) {
    removeFromCart(productId);
    return;
  }
  saveCart();
  updateCartUI();
  renderCart();
}

function saveCart() {
  localStorage.setItem('fm_cart', JSON.stringify(cart));
}

function updateCartUI() {
  const count = cart.reduce((sum, i) => sum + i.qty, 0);
  document.getElementById('cartCount').textContent = count;
}

function renderCart() {
  const cartItems = document.getElementById('cartItems');
  const cartFooter = document.getElementById('cartFooter');
  const cartTotal = document.getElementById('cartTotal');

  if (cart.length === 0) {
    cartItems.innerHTML = `<div class="cart-empty"><span>🛒</span><p>Your cart is empty</p></div>`;
    cartFooter.style.display = 'none';
    return;
  }

  const total = cart.reduce((sum, i) => sum + i.price * i.qty, 0);

  cartItems.innerHTML = cart.map(item => `
    <div class="cart-item">
      <span class="cart-item-emoji">${item.emoji}</span>
      <div class="cart-item-info">
        <h4>${item.name}</h4>
        <p>₹${item.price} × ${item.qty}</p>
      </div>
      <div class="cart-item-controls">
        <button class="qty-btn" onclick="updateQty(${item.id}, -1)">−</button>
        <span class="qty-display">${item.qty}</span>
        <button class="qty-btn" onclick="updateQty(${item.id}, 1)">+</button>
        <button class="remove-btn" onclick="removeFromCart(${item.id})">🗑️</button>
      </div>
    </div>
  `).join('');

  cartTotal.textContent = `₹${total}`;
  cartFooter.style.display = 'block';
}

function toggleCart() {
  const sidebar = document.getElementById('cartSidebar');
  const overlay = document.getElementById('cartOverlay');
  const isOpen = sidebar.classList.contains('open');
  sidebar.classList.toggle('open', !isOpen);
  overlay.classList.toggle('active', !isOpen);
  if (!isOpen) renderCart();
}

function checkout() {
  showToast('🎉 Redirecting to checkout...');
  setTimeout(() => {
    // In real app: window.location.href = 'checkout.php'
    alert('Checkout page would open here!\n\nIn the PHP version, this redirects to checkout.php with the cart data.');
  }, 800);
}

// -------- SEARCH --------
function toggleSearch() {
  const overlay = document.getElementById('searchOverlay');
  overlay.classList.toggle('active');
  if (overlay.classList.contains('active')) {
    setTimeout(() => document.getElementById('searchInput').focus(), 100);
  }
}

function searchProducts() {
  const query = document.getElementById('searchInput').value.toLowerCase();
  const resultsEl = document.getElementById('searchResults');

  if (!query) { resultsEl.innerHTML = ''; return; }

  const results = products.filter(p =>
    p.name.toLowerCase().includes(query) || p.category.includes(query)
  );

  if (results.length === 0) {
    resultsEl.innerHTML = `<div style="padding:1.5rem;text-align:center;color:var(--text-muted)">No products found for "${query}"</div>`;
    return;
  }

  resultsEl.innerHTML = results.slice(0, 6).map(p => `
    <div class="search-result-item" onclick="selectSearchResult(${p.id})">
      <span>${p.emoji}</span>
      <div class="result-info">
        <h4>${p.name}</h4>
        <p>${p.unit} · ${p.category}</p>
      </div>
      <span class="result-price">₹${p.price}</span>
    </div>
  `).join('');
}

function selectSearchResult(id) {
  addToCart(id);
  toggleSearch();
  document.getElementById('searchInput').value = '';
  document.getElementById('searchResults').innerHTML = '';
}

// -------- KEYBOARD --------
document.addEventListener('keydown', e => {
  if (e.key === 'Escape') {
    document.getElementById('searchOverlay').classList.remove('active');
    document.getElementById('cartSidebar').classList.remove('open');
    document.getElementById('cartOverlay').classList.remove('active');
    document.getElementById('mobileMenu').classList.remove('open');
  }
});

// -------- MOBILE MENU --------
function toggleMenu() {
  document.getElementById('mobileMenu').classList.toggle('open');
}

// -------- NEWSLETTER --------
function subscribeNewsletter(e) {
  e.preventDefault();
  const email = e.target.querySelector('input').value;
  showToast(`🎉 Welcome! 20% off coupon sent to ${email}`);
  e.target.reset();
}

// -------- CONTACT --------
function submitContact(e) {
  e.preventDefault();
  const data = new FormData(e.target);
  // In real app: POST to contact.php
  showToast('✅ Message sent! We\'ll reply within 24hrs.');
  e.target.reset();
}

// -------- TOAST --------
function showToast(msg) {
  const toast = document.getElementById('toast');
  toast.textContent = msg;
  toast.classList.add('show');
  setTimeout(() => toast.classList.remove('show'), 3000);
}

// -------- CLOSE SEARCH ON OUTSIDE CLICK --------
document.getElementById('searchOverlay').addEventListener('click', function(e) {
  if (e.target === this) toggleSearch();
});