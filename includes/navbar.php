<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../functions/helper.php';
require_once __DIR__ . '/../config/db.php';
$cartCount = getCartCount();
$cats = $conn->query("SELECT * FROM categories ORDER BY name");
?>
<nav style="background:#331d1d; border-bottom:3px solid #9f3434; position:sticky; top:0; z-index:999;">

    <!-- DESKTOP VIEW (768px and above) -->
    <div class="d-none d-md-flex align-items-center justify-content-between px-4"
         style="height:56px; gap:12px;">

        <!-- Brand -->
        <a href="/japan_surplus/index.php"
           style="color:#f2d1b5; font-weight:700; font-size:1.1rem;
                  text-decoration:none; white-space:nowrap; flex-shrink:0;">
            🇯🇵 Hikari <span style="color:#e1b486;">Surplus</span>
        </a>

        <!-- Center: Home + Categories dropdown -->
        <div style="display:flex; align-items:center; gap:6px; flex:1; padding-left:1.5rem;">

            <a href="/japan_surplus/index.php"
               style="color:#f2d1b5; text-decoration:none; font-size:0.92rem;
                      padding:5px 12px; border-radius:5px; white-space:nowrap;
                      transition:background 0.2s;"
               onmouseover="this.style.background='#9f3434'"
               onmouseout="this.style.background='transparent'">
                🏠 Home
            </a>

            <!-- Categories Dropdown -->
            <div class="dropdown">
                <a href="#" class="dropdown-toggle"
                   data-bs-toggle="dropdown"
                   style="color:#f2d1b5; text-decoration:none; font-size:0.92rem;
                          padding:5px 12px; border-radius:5px; white-space:nowrap;
                          transition:background 0.2s;"
                   onmouseover="this.style.background='#9f3434'"
                   onmouseout="this.style.background='transparent'">
                    📦 Categories
                </a>
                <ul class="dropdown-menu"
                    style="background:#331d1d; border:1px solid #8d7051;
                           min-width:180px; margin-top:0;">
                    <?php if ($cats && $cats->num_rows > 0):
                        $cats->data_seek(0);
                        while ($cat = $cats->fetch_assoc()): ?>
                    <li>
                        <a class="dropdown-item"
                           href="/japan_surplus/index.php?cat=<?= $cat['id'] ?>"
                           style="color:#f2d1b5; font-size:0.9rem;"
                           onmouseover="this.style.background='#9f3434'"
                           onmouseout="this.style.background='transparent'">
                            <?= htmlspecialchars($cat['name']) ?>
                        </a>
                    </li>
                    <?php endwhile; endif; ?>
                </ul>
            </div>

        </div>

        <!-- Right: Cart, Admin, Login -->
        <div style="display:flex; align-items:center; gap:8px; flex-shrink:0;">

            <a href="/japan_surplus/user/cart.php"
               style="color:#f2d1b5; text-decoration:none; font-size:0.92rem;
                      padding:5px 12px; border-radius:5px; position:relative;
                      white-space:nowrap;"
               onmouseover="this.style.background='#9f3434'"
               onmouseout="this.style.background='transparent'">
                🛒 Cart
                <?php if ($cartCount > 0): ?>
                <span style="position:absolute; top:0; right:0;
                             background:#9f3434; color:white; border-radius:50%;
                             font-size:0.6rem; width:16px; height:16px;
                             display:flex; align-items:center; justify-content:center;
                             font-weight:700; border:1px solid #331d1d;">
                    <?= $cartCount ?>
                </span>
                <?php endif; ?>
            </a>

            <?php if (isAdmin()): ?>
            <a href="/japan_surplus/admin/dashboard.php"
               style="color:#e1b486; text-decoration:none; font-size:0.88rem;
                      border:1px solid #e1b486; border-radius:5px;
                      padding:4px 10px; white-space:nowrap;"
               onmouseover="this.style.background='rgba(225,180,134,0.15)'"
               onmouseout="this.style.background='transparent'">
                ⚙ Admin
            </a>
            <?php endif; ?>

            <?php if (isLoggedIn()): ?>
            <a href="/japan_surplus/logout.php"
               style="color:#f2d1b5; text-decoration:none; font-size:0.88rem;
                      background:rgba(255,255,255,0.08); border-radius:5px;
                      padding:4px 10px; white-space:nowrap;"
               onmouseover="this.style.background='#9f3434'"
               onmouseout="this.style.background='transparent'">
                Logout
            </a>
            <?php else: ?>
            <a href="/japan_surplus/login.php"
               style="color:#f2d1b5; text-decoration:none; font-size:0.88rem;
                      background:rgba(255,255,255,0.08); border-radius:5px;
                      padding:4px 10px; white-space:nowrap;"
               onmouseover="this.style.background='#9f3434'"
               onmouseout="this.style.background='transparent'">
                Login
            </a>
            <?php endif; ?>

        </div>
    </div>

    <!-- MOBILE VIEW (below 768px) -->
    <div class="d-flex d-md-none align-items-center justify-content-between px-3"
         style="height:52px; gap:8px;">

        <!-- Brand -->
        <a href="/japan_surplus/index.php"
           style="color:#f2d1b5; font-weight:700; font-size:1rem;
                  text-decoration:none; white-space:nowrap; flex-shrink:0;">
            🇯🇵 Japan <span style="color:#e1b486;">Surplus</span>
        </a>

        <!-- Right: Cart + Login + Hamburger -->
        <div style="display:flex; align-items:center; gap:6px; flex-shrink:0;">

            <!-- Cart -->
            <a href="/japan_surplus/user/cart.php"
               style="color:#f2d1b5; text-decoration:none; font-size:1.3rem;
                      position:relative; padding:4px 6px;">
                🛒
                <?php if ($cartCount > 0): ?>
                <span style="position:absolute; top:0; right:0;
                             background:#9f3434; color:white; border-radius:50%;
                             font-size:0.6rem; width:16px; height:16px;
                             display:flex; align-items:center; justify-content:center;
                             font-weight:700;">
                    <?= $cartCount ?>
                </span>
                <?php endif; ?>
            </a>

            <?php if (isAdmin()): ?>
            <a href="/japan_surplus/admin/dashboard.php"
               style="color:#e1b486; text-decoration:none; font-size:0.78rem;
                      border:1px solid #e1b486; border-radius:5px;
                      padding:3px 7px; white-space:nowrap;">
                ⚙ Admin
            </a>
            <?php endif; ?>

            <?php if (isLoggedIn()): ?>
            <a href="/japan_surplus/logout.php"
               style="color:#f2d1b5; text-decoration:none; font-size:0.78rem;
                      background:rgba(255,255,255,0.1); border-radius:5px;
                      padding:3px 7px; white-space:nowrap;">
                Logout
            </a>
            <?php else: ?>
            <a href="/japan_surplus/login.php"
               style="color:#f2d1b5; text-decoration:none; font-size:0.78rem;
                      background:rgba(255,255,255,0.1); border-radius:5px;
                      padding:3px 7px; white-space:nowrap;">
                Login
            </a>
            <?php endif; ?>

            <!-- Hamburger — mobile only -->
            <button onclick="toggleNav()"
                    id="hamburger"
                    style="background:none; border:none; cursor:pointer;
                           color:#f2d1b5; font-size:1.4rem; padding:4px 6px;
                           line-height:1; flex-shrink:0;">
                ☰
            </button>
        </div>
    </div>

    <!-- MOBILE DROPDOWN MENU -->
    <div id="mobileNav"
         style="display:none; background:#2a1818;
                border-top:1px solid rgba(225,180,134,0.2);
                padding:10px 12px; flex-wrap:wrap; gap:8px;">

        <a href="/japan_surplus/index.php"
           style="color:#f2d1b5; text-decoration:none; font-size:0.88rem;
                  background:rgba(255,255,255,0.08); border-radius:5px;
                  padding:6px 12px; display:inline-block;">
            🏠 Home
        </a>

        <?php if ($cats && $cats->num_rows > 0):
            $cats->data_seek(0);
            while ($cat = $cats->fetch_assoc()): ?>
        <a href="/japan_surplus/index.php?cat=<?= $cat['id'] ?>"
           style="color:#f2d1b5; text-decoration:none; font-size:0.85rem;
                  background:rgba(255,255,255,0.06); border-radius:5px;
                  padding:6px 10px; display:inline-block; white-space:nowrap;">
            <?= htmlspecialchars($cat['name']) ?>
        </a>
        <?php endwhile; endif; ?>

    </div>

</nav>

<script>
function toggleNav() {
    var nav = document.getElementById('mobileNav');
    var btn = document.getElementById('hamburger');
    if (nav.style.display === 'flex') {
        nav.style.display = 'none';
        btn.innerHTML = '☰';
    } else {
        nav.style.display = 'flex';
        btn.innerHTML = '✕';
    }
}
</script>