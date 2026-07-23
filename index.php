<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Cafe Infinity</title>
  <style>
    html { scroll-behavior: smooth; }
    * { margin:0; padding:0; box-sizing:border-box; font-family:Arial, sans-serif; }
    body { background:#fff8f0; color:#333; }
    header { background:#3e2723; color:#fff; padding:12px 20px; position:sticky; top:0; z-index:1000; display:flex; align-items:center; justify-content:space-between; 
}                                                                                                                                                                          header h1 { font-size:20px; margin:0; }
    /* Hamburger nav */
    nav { position:relative; }
    .hamburger { font-size:24px; cursor:pointer; color:white; background:none; border:none; padding:6px; }
    .nav-links { display:none; position:absolute; right:10px; top:48px; background:#6B3D09; border-radius:8px; overflow:hidden; box-shadow:0 6px 18px rgba(0,0,0,0.15);
 min-width:180px; }                                                                                                                                                        .nav-links a { display:block; padding:10px 14px; color:#fff; text-decoration:none; }
    .nav-links a:hover { background:#8B5520; }
    .nav-links.active { display:block; }

    /* Hero */
   .hero-slider {
  position: relative;
  height: 80vh;
  overflow: hidden;
}
.hero-slider .slide {
  position: absolute;
  width: 100%;
  height: 100%;
  top: 0; left: 0;
  background-size: cover;
  background-position: center;
  opacity: 0;
  transition: opacity 1s ease-in-out;
}
.hero-slider .slide.active {
  opacity: 1;
}
.hero-slider .caption {
  position: absolute;
  bottom: 20%;
  left: 50%;
  transform: translateX(-50%);
  text-align: center;
  color: white;
  background: rgba(0,0,0,0.5);
  padding: 20px;
  border-radius: 10px;
}
.hero-slider h2 { font-size: 40px; margin-bottom: 10px; }
.hero-slider p { font-size: 18px; }

 /* ===== Sections ===== */
    section { padding: 50px 20px; max-width: 1000px; margin: auto; }
    .menu-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
    .card { background: white; border-radius: 10px; padding: 15px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); transition: 0.3s; }
    .card:hover { transform: translateY(-5px); }
    .special { border: 2px solid #ff9800; }

    button { background: #3e2723; color: white; border: none; padding: 10px 15px; border-radius: 5px; cursor: pointer; transition: 0.3s; }
    button:hover { background: #5d4037; }

    form input, form textarea, form select { width: 100%; padding: 10px; margin: 10px 0; border-radius: 5px; border: 1px solid #ccc; }
    form input[type="submit"] { background: #3e2723; color: white; border: none; cursor: pointer; }
    form input[type="submit"]:hover { background: #5d4037; }

       /* ===== Wishlist ===== */
    #wishlist { background: #fff3e0; padding: 20px; border-radius: 10px; }

      /* ===== Footer ===== */
    footer { background: #3e2723; color: white; text-align: center; padding: 20px; margin-top: 30px; }
    footer a { color: #ffcc80; margin: 0 10px; }


    /* Menu grid */
    #menu { padding:30px 20px; max-width:1100px; margin:auto; display:none; }
    #menu h2 { text-align:center; color:#4B2E05; margin-bottom:18px; }
    #menuItems { display:flex; flex-wrap:wrap; gap:18px; justify-content:center; }
    .menuItem { background:#fff; border-radius:12px; box-shadow:0 3px 10px rgba(0,0,0,0.06); width:180px; padding:12px; text-align:center; }
    .menu-img { width:150px; height:120px; object-fit:cover; border-radius:8px; margin:0 auto 10px; display:block; }
    .menuItem h3 { font-size:16px; margin-bottom:6px; }
    .menuItem p { color:#333; margin-bottom:10px; }
    .addCartBtn { background:#4B2E05; color:#fff; border:none; padding:8px 10px; border-radius:6px; cursor:pointer; }
    .addCartBtn:hover { background:#5b3a25; }
    .wishlistBtn { background:#ff6b6b; color:#fff; border:none; padding:8px 10px; border-radius:6px; cursor:pointer; margin-top:5px; }
    .wishlistBtn:hover { background:#ee5a5a; }

    /* Reviews section */
    .review-card { background: white; border-radius: 10px; padding: 20px; margin: 15px 0; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
    .review-card .reviewer-name { font-weight: bold; color: #3e2723; margin-bottom: 8px; font-size: 16px; }
    .review-card .stars { color: #ff9800; margin-bottom: 8px; font-size: 18px; }
    .review-card .review-text { color: #555; line-height: 1.6; font-style: italic; }
    .review-card .review-date { color: #999; font-size: 12px; margin-top: 10px; }

    /* small screens */
    @media (max-width:600px){
      .menuItem { width:45%; }
      .menu-img { width:100%; height:110px; }
    }
  </style>
</head>
<body>

  <header>
    <h1>Cafe Infinity</h1>

    <nav>
      <button class="hamburger" id="hamburger">☰</button>

      <div class="nav-links" id="navLinks">
        <a href="#home">Home</a>
        <a href="#menu" id="menuLink">Menu</a>
        <a href="#wishlist">Wishlist</a>
        <a href="#booking">Booking</a>
        <a href="#giftcard">Gift Card</a>
        <a href="#reviews">Reviews</a>
        <a href="#contact">Contact</a>
        <a href="admin-bookings.php">🔧 Admin Panel</a>
        <a href="cart.html" id="cartIcon" style="border-top:1px solid rgba(255,255,255,0.06);">🛒 Cart (<span id="cartCount">0</span>)</a>
      </div>
    </nav>
  </header>

  <!-- Hero -->
 <section class="hero-slider" id="home">
  <div class="slide active" style="background-image: url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1600&q=80');">
    <div class="caption">
      <h2>Welcome to Cafe Infinity</h2>
      <p>Where every sip & bite is infinite happiness ☕🍰</p>
    </div>
  </div>

  <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1511920170033-f8396924c348?auto=format&fit=crop&w=1600&q=80');">
    <div class="caption">
      <h2>Special Offer: Buy 1 Get 1 Free</h2>
      <p>On all Cappuccinos this week!</p>
    </div>
  </div>

  <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=1600&q=80');">
    <div class="caption">
      <h2>Chef's Pick</h2>
      <p>Try our signature Infinity Chocolate Cake 🍫</p>
    </div>
  </div>
</section>



  <!-- Menu (collapsed by default, toggled from nav) -->
  <section id="menu" aria-label="Menu">
    <h2>🍽 Our Menu</h2>

    <div id="menuItems">
      <!-- Copy/paste items — these are ready to use -->
      <div class="menuItem" data-name="Hot Coffee" data-price="120">
        <img src="coffee.jpg" alt="Hot Coffee" class="menu-img">
        <h3 class="item-name">Hot Coffee</h3>
        <p class="item-price" data-price="120">₹120</p>
        <button class="addCartBtn">Add to Cart</button>
        <button class="wishlistBtn">Add to Wishlist</button>
      </div>

      <div class="menuItem" data-name="Cappuccino" data-price="150">
        <img src="cappuccino.jpg" alt="Cappuccino" class="menu-img">
        <h3 class="item-name">Cappuccino</h3>
        <p class="item-price" data-price="150">₹150</p>
        <button class="addCartBtn">Add to Cart</button>
        <button class="wishlistBtn">Add to Wishlist</button>
      </div>

      <div class="menuItem" data-name="Cold Coffee" data-price="130">
        <img src="coldcoffee.jpg" alt="Cold Coffee" class="menu-img">
        <h3 class="item-name">Cold Coffee</h3>
        <p class="item-price" data-price="130">₹130</p>
        <button class="addCartBtn">Add to Cart</button>
        <button class="wishlistBtn">Add to Wishlist</button>
      </div>

      <div class="menuItem" data-name="Chocolate Pastry" data-price="160">
        <img src="pastry.jpg" alt="Chocolate Pastry" class="menu-img">
        <h3 class="item-name">Chocolate Pastry</h3>
        <p class="item-price" data-price="160">₹160</p>
        <button class="addCartBtn">Add to Cart</button>
        <button class="wishlistBtn">Add to Wishlist</button>
      </div>

      <div class="menuItem" data-name="Chocolate Brownie" data-price="140">
        <img src="brownie.jpg" alt="Chocolate Brownie" class="menu-img">
        <h3 class="item-name">Chocolate Brownie</h3>
        <p class="item-price" data-price="140">₹140</p>
        <button class="addCartBtn">Add to Cart</button>
        <button class="wishlistBtn">Add to Wishlist</button>
      </div>

      <div class="menuItem" data-name="Veg Pizza" data-price="250">
        <img src="pizza.jpg" alt="Veg Pizza" class="menu-img">
        <h3 class="item-name">Veg Pizza</h3>
        <p class="item-price" data-price="250">₹250</p>
        <button class="addCartBtn">Add to Cart</button>
        <button class="wishlistBtn">Add to Wishlist</button>
      </div>

      <div class="menuItem" data-name="Grilled Sandwich" data-price="120">
        <img src="sandwich.jpg" alt="Grilled Sandwich" class="menu-img">
        <h3 class="item-name">Grilled Sandwich</h3>
        <p class="item-price" data-price="120">₹120</p>
        <button class="addCartBtn">Add to Cart</button>
        <button class="wishlistBtn">Add to Wishlist</button>
      </div>

      <div class="menuItem" data-name="Cheese Burger" data-price="180">
        <img src="burger.jpg" alt="Cheese Burger" class="menu-img">
        <h3 class="item-name">Cheese Burger</h3>
        <p class="item-price" data-price="180">₹180</p>
        <button class="addCartBtn">Add to Cart</button>
        <button class="wishlistBtn">Add to Wishlist</button>
      </div>

      <div class="menuItem" data-name="French Fries" data-price="100">
        <img src="fries.jpg" alt="French Fries" class="menu-img">
        <h3 class="item-name">French Fries</h3>
        <p class="item-price" data-price="100">₹100</p>
        <button class="addCartBtn">Add to Cart</button>
        <button class="wishlistBtn">Add to Wishlist</button>
      </div>

      <div class="menuItem" data-name="Strawberry Milkshake" data-price="170">
        <img src="milkshake.jpg" alt="Strawberry Milkshake" class="menu-img">
        <h3 class="item-name">Strawberry Milkshake</h3>
        <p class="item-price" data-price="170">₹170</p>
        <button class="addCartBtn">Add to Cart</button>
        <button class="wishlistBtn">Add to Wishlist</button>
      </div>

    </div>
  </section>

  <!-- small examples of other sections (wishlist/booking/.. kept minimal) -->

  <section id="booking" style="max-width:1000px;margin:24px auto;padding:0 20px;">
    <h2>Book a Table</h2>
    <form action="booking.php" method="POST">
      <input type="text" name="name" placeholder="Your Name" required><br>
      <input type="email" name="email" placeholder="Your Email" required><br>
      <input type="date" name="date" required><br>
      <input type="time" name="time" required><br>
      <input type="number" name="people" placeholder="Number of People" required><br>
      <input type="submit" value="Book Table">
    </form>
  </section>

  

  <!-- Gift Cards -->
<section id="giftcard">
  <h2>Send a Gift Card</h2>
  <form action="gift.php" method="POST">
    <input type="text" name="name" placeholder="Recipient Name" required>
    <input type="email" name="email" placeholder="Recipient Email" required>
    <input type="number" name="amount" placeholder="Gift Amount (₹)" required>
    <textarea name="message" placeholder="Add a Message"></textarea>
    <input type="submit" value="Send Gift Card">
  </form>
</section>

 <!-- Reviews -->
<section id="reviews">
  <h2>Customer Reviews</h2>
  
  <!-- Dummy Reviews -->
  <div class="review-card">
    <div class="reviewer-name">Priya Sharma</div>
    <div class="stars">⭐⭐⭐⭐⭐</div>
    <div class="review-text">"Absolutely love this place! The cappuccino is amazing and the ambiance is so cozy. Perfect spot for a coffee date or to work on your laptop. Highly recommended!"</div>
    <div class="review-date">December 20, 2025</div>
  </div>

  <div class="review-card">
    <div class="reviewer-name">Rahul Kumar</div>
    <div class="stars">⭐⭐⭐⭐⭐</div>
    <div class="review-text">"Best cafe in town! The chocolate brownie is to die for. Service is excellent and the staff is very friendly. Will definitely visit again!"</div>
    <div class="review-date">December 18, 2025</div>
  </div>

  <div class="review-card">
    <div class="reviewer-name">Anjali Verma</div>
    <div class="stars">⭐⭐⭐⭐</div>
    <div class="review-text">"Great food and reasonable prices. I tried their veg pizza and it was delicious. The only downside was a slight wait during peak hours, but totally worth it!"</div>
    <div class="review-date">December 15, 2025</div>
  </div>

  <div class="review-card">
    <div class="reviewer-name">Vikram Singh</div>
    <div class="stars">⭐⭐⭐⭐⭐</div>
    <div class="review-text">"Amazing experience! The cold coffee is the best I've had. The cafe has a wonderful vibe and is perfect for hanging out with friends. Must try their pastries!"</div>
    <div class="review-date">December 12, 2025</div>
  </div>

  <div class="review-card">
    <div class="reviewer-name">Sneha Patel</div>
    <div class="stars">⭐⭐⭐⭐⭐</div>
    <div class="review-text">"Love everything about Cafe Infinity! From the menu variety to the presentation, everything is top-notch. The strawberry milkshake is my favorite. Keep up the great work!"</div>
    <div class="review-date">December 10, 2025</div>
  </div>

  <!-- Review Form -->
  <h3 style="margin-top: 40px; margin-bottom: 15px;">Share Your Experience</h3>
  <form action="review.php" method="POST">
    <input type="text" name="name" placeholder="Your Name" required>
    <textarea name="review" placeholder="Write your review..." required></textarea>
    <input type="submit" value="Submit Review">
  </form>
</section>

<section id="wishlist">
  <h2>Your Wishlist ❤</h2>
  <div id="wishlistItems"></div>
</section>

<!-- Footer -->
  <section id="contact">
  <h2>Contact Us</h2>
  <p>Email: info@cafeinfinity.com</p>
  <p>Phone: +91-9876543210</p>
</section>



  <footer style="background:#3e2723;color:white;text-align:center;padding:18px;margin-top:30px;">
    <p>© 2025 Cafe Infinity</p>
  </footer>

  <!-- SCRIPTS -->
  <script>
  // ===== Hero Slider Auto-Slide =====
let currentSlide = 0;
const slides = document.querySelectorAll(".hero-slider .slide");

function showSlide(index) {
  slides.forEach((slide, i) => {
    slide.classList.toggle("active", i === index);
  });
}

function nextSlide() {
  currentSlide = (currentSlide + 1) % slides.length;
  showSlide(currentSlide);
}

// auto-change every 3 seconds
setInterval(nextSlide, 3000);

  </script>
  <script>
    // ---------- hamburger toggle ----------
    const hamburger = document.getElementById('hamburger');
    const navLinks = document.getElementById('navLinks');
    hamburger.addEventListener('click', () => {
      navLinks.classList.toggle('active');
      hamburger.textContent = navLinks.classList.contains('active') ? '✖' : '☰';
    });
    // close nav on link click
    document.querySelectorAll('.nav-links a').forEach(a => {
      a.addEventListener('click', () => {
        navLinks.classList.remove('active');
        hamburger.textContent = '☰';
      });
    });

    // ---------- menu toggle (show/hide) ----------
    const menuLink = document.getElementById('menuLink');
    const menuSection = document.getElementById('menu');
    menuLink.addEventListener('click', (e) => {
      e.preventDefault();
      const show = getComputedStyle(menuSection).display === 'none';
      menuSection.style.display = show ? 'block' : 'none';
    });

    // ---------- CART logic (single clean system) ----------
    // storage key
    const STORAGE_KEY = 'ci_cart';

    // load cart from localStorage (array of {name, price, qty})
    function loadCartFromStorage() {
      const raw = localStorage.getItem(STORAGE_KEY);
      if (!raw) return [];
      try { return JSON.parse(raw) || []; } catch { return []; }
    }

    function saveCartToStorage(cart) {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(cart));
    }

    // update cart count shown in header
    function updateCartCountDisplay() {
      const cart = loadCartFromStorage();
      const count = cart.reduce((s, it) => s + (it.qty || 0), 0);
      const el = document.getElementById('cartCount');
      if (el) el.textContent = count;
    }

    // add item when Add to Cart clicked
    document.querySelectorAll('.addCartBtn').forEach(btn => {
      btn.addEventListener('click', function () {
        const box = this.closest('.menuItem');
        const name = box.dataset.name;
        const price = parseInt(box.dataset.price, 10);

        if (!name || isNaN(price)) {
          alert('Item missing name or price (check HTML).');
          return;
        }

        const cart = loadCartFromStorage();
        const existing = cart.find(i => i.name === name);
        if (existing) {
          existing.qty = (existing.qty || 0) + 1;
        } else {
          cart.push({ name, price, qty: 1 });
        }
        saveCartToStorage(cart);
        updateCartCountDisplay();
         }); 
});
  </script>
        <script>
const WISHLIST_KEY = "ci_wishlist";

// Load wishlist
function loadWishlist() {
  const data = localStorage.getItem(WISHLIST_KEY);
  return data ? JSON.parse(data) : [];
}

// Save wishlist
function saveWishlist(list) {
  localStorage.setItem(WISHLIST_KEY, JSON.stringify(list));
}

// Display wishlist
function displayWishlist() {
  const container = document.getElementById("wishlistItems");
  const wishlist = loadWishlist();

  if (!wishlist.length) {
    container.innerHTML = "<p>No items in wishlist.</p>";
    return;
  }

  container.innerHTML = wishlist.map(item => `
    <div style="background:#fff;padding:10px;margin:10px 0;border-radius:8px;">
      <strong>${item.name}</strong> – ₹${item.price}
      <button onclick="removeFromWishlist('${item.name}')">Remove</button>
    </div>
  `).join("");
}

// Add to wishlist
document.querySelectorAll(".wishlistBtn").forEach(btn => {
  btn.addEventListener("click", function () {
    const box = this.closest(".menuItem");
    const name = box.dataset.name;
    const price = parseInt(box.dataset.price, 10);

    let wishlist = loadWishlist();

    if (!wishlist.find(i => i.name === name)) {
      wishlist.push({ name, price });
      saveWishlist(wishlist);
      displayWishlist();
      this.textContent = "Added ❤";
      setTimeout(() => this.textContent = "Add to Wishlist", 900);
    } else {
      alert("Already in wishlist!");
    }
  });
});

// Remove item
function removeFromWishlist(name) {
  let wishlist = loadWishlist().filter(i => i.name !== name);
  saveWishlist(wishlist);
  displayWishlist();
}

// Load wishlist on page load
displayWishlist();
</script>
</body>
</html>