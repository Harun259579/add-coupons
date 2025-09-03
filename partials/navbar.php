<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$BASE = defined('BASE_URL') ? BASE_URL : ( (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . '/ecommerce' );

$isLoggedIn = !empty($_SESSION['user_id']);
$userName   = $_SESSION['user_name'] ?? 'Account';

$cartCount = 0;
try 
{
 
  require_once __DIR__ . '/../admin/dbConfig.php'; // [ADDED]
  if ($isLoggedIn && isset($DB_con)) 
  {
    $uid = (int)$_SESSION['user_id'];

    // ওপেন কার্ট
    $st = $DB_con->prepare("SELECT id FROM carts WHERE user_id = ? AND status = 'open' LIMIT 1");
    $st->execute([$uid]);
    $cartId = $st->fetch(PDO::FETCH_ASSOC)['id'] ?? null;

    if ($cartId) 
    {
      $st = $DB_con->prepare("SELECT COALESCE(SUM(qty),0) AS c FROM cart_items WHERE cart_id = ?");
      $st->execute([$cartId]);
      $cartCount = (int)($st->fetch(PDO::FETCH_ASSOC)['c'] ?? 0);
    }
  } 
  else 
  {
   
    if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) 
    {
      foreach ($_SESSION['cart'] as $q) $cartCount += (int)$q;
    }
  }
} 
catch (Throwable $e) 
{
  
}
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand" href="<?= $BASE ?>/index.php">My Shop</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#topNav"
          aria-controls="topNav" aria-expanded="false" aria-label="Toggle nav">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="topNav">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item"><a class="nav-link" href="<?= $BASE ?>/index.php">Home</a></li>
      <li class="nav-item"><a class="nav-link" href="<?= $BASE ?>/index.php?view=all">All Products</a></li>
      <li class="nav-item"><a class="nav-link" href="#">About Us</a></li>
      <li class="nav-item"><a class="nav-link" href="<?= $BASE ?>/contact_us.php">Contact</a></li>
    </ul>

    <ul class="navbar-nav">
      <?php if ($isLoggedIn): ?>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="accMenu" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <?= htmlspecialchars($userName) ?>
          </a>
          <div class="dropdown-menu dropdown-menu-right" aria-labelledby="accMenu">
            <a class="dropdown-item" href="#">My Profile</a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="<?= $BASE ?>/auth/logout.php">Logout</a>
          </div>
        </li>
      <?php else: ?>
        <li class="nav-item">
          <button class="btn btn-outline-light mr-2" data-toggle="modal" data-target="#loginModal">Login</button>
        </li>
        <li class="nav-item">
          <button class="btn btn-primary" data-toggle="modal" data-target="#registerModal">Register</button>
        </li>
      <?php endif; ?>
      
      <li class="nav-item ml-2">
        <a class="nav-link position-relative" href="<?= $BASE ?>/cart.php" title="View Cart">
          <i class="fas fa-shopping-cart"></i>
          <span id="navCartCount" class="badge badge-pill badge-danger"
                style="position:absolute; top:2px; right:0; transform:translate(50%,-50%); font-size:11px; min-width:18px;">
            <?= (int)$cartCount ?>
          </span>
        </a>
      </li>    
    </ul>
  </div>
</nav>

<?php if (!$isLoggedIn): ?>
<!-- Login Modal -->
<div class="modal fade" id="loginModal" tabindex="-1" role="dialog" aria-labelledby="loginTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <form class="modal-content" method="post" action="<?= $BASE ?>/auth/login.php">
      <div class="modal-header">
        <h5 class="modal-title" id="loginTitle">Login to your account</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
          <div class="form-group">
            <label>Email</label>
            <input name="email" type="email" class="form-control" required autocomplete="email">
          </div>
          <div class="form-group">
            <label>Password</label>
            <input name="password" type="password" class="form-control" required autocomplete="current-password">
          </div>
          <small>
            <a href="<?= $BASE ?>/auth/fpass.php">Forgot password?</a>
          </small>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-link" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-dark">Login</button>
      </div>
    </form>
  </div>
</div>

<!-- Register Modal -->
<div class="modal fade" id="registerModal" tabindex="-1" role="dialog" aria-labelledby="registerTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <form class="modal-content" method="post" action="<?= $BASE ?>/auth/register.php">
      <div class="modal-header">
        <h5 class="modal-title" id="registerTitle">Create an account</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
          <div class="form-group">
            <label>Username</label>
            <input name="username" class="form-control" required autocomplete="username">
          </div>
          <div class="form-group">
            <label>Email</label>
            <input name="email" type="email" class="form-control" required autocomplete="email">
          </div>
          <div class="form-group">
            <label>Password</label>
            <input name="password" type="password" class="form-control" required autocomplete="new-password" minlength="6">
          </div>
          <div class="form-group">
            <label>Confirm Password</label>
            <input name="cpassword" type="password" class="form-control" required autocomplete="new-password" minlength="6">
          </div>
          <small class="text-muted">By creating an account, you agree to our terms.</small>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-link" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Register</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<!-- jQuery + Bootstrap -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

<script> 

  window.updateNavCartBadge = function(totalQty)
  {
    var badge = document.getElementById('navCartCount');
    if (!badge) return;
    badge.textContent = (parseInt(totalQty,10) || 0);
  };
</script>
