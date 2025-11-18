
<?php
session_start();

// ✅ Ensure cart exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// --- Function to calculate total ---
function calculateCartTotal($cart) {
    $total = 0.0;
    foreach ($cart as $item) {
        $total += (float)$item['price'] * (int)$item['qty'];
    }
    return $total;
}

// --- ADD TO CART ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $id    = (int) $_POST['product_id'];
    $name  = trim($_POST['product_name']);
    $price = (float) $_POST['product_price'];
    $qty   = isset($_POST['product_qty']) ? max(1, (int) $_POST['product_qty']) : 1;
    $image = trim($_POST['product_image']);

    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] === $id) {
            $item['qty'] += $qty; // increment if already in cart
            $found = true;
            break;
        }
    }
    unset($item); // break reference

    if (!$found) {
        $_SESSION['cart'][] = [
            'id'    => $id,
            'name'  => $name,
            'price' => $price,
            'qty'   => $qty,
            'image' => $image
        ];
    }

    header("Location: shopping-cart.php");
    exit;
}

// --- REMOVE PRODUCT ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_index'])) {
    $removeIndex = (int) $_POST['remove_index'];
    if (isset($_SESSION['cart'][$removeIndex])) {
        unset($_SESSION['cart'][$removeIndex]);
        $_SESSION['cart'] = array_values($_SESSION['cart']); // reindex
    }
    header("Location: shopping-cart.php");
    exit;
}

// --- Calculate total ---
$total = calculateCartTotal($_SESSION['cart']);
?>



<?php $head_title="Shopping Cart || SNADAI" ?>
<?php require_once('parts/layout/top-layout.php'); ?>
<?php require_once('parts/header/header4.php'); ?>

<script src="https://js.stripe.com/v3/"></script>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800;900&display=swap" rel="stylesheet">

<style>
body { font-family: 'Poppins', Arial, Helvetica, sans-serif; }
.cart-main-container { display: flex; justify-content: center; align-items: flex-start; gap: 48px; max-width: 1200px; margin: 40px auto 0 auto; }
.cart-form-card { flex: 1.2; background: #fff; border-radius: 16px; box-shadow: 0 2px 12px #eee; padding: 32px; min-width: 340px; }
.cart-form-label { font-weight: 500; color: #222; font-size: 1em; margin-bottom: 8px; margin-top: 18px; }
.cart-form-label:first-child { margin-top: 0; }
.cart-form-input { width: 100%; border: 1px solid #e0e0e0; border-radius: 8px; padding: 14px 16px; font-size: 1.08em; font-family: inherit; margin-bottom: 18px; background: #fafbfc; color: #222; }
.cart-summary-card { flex: 0.8; background: #fafbfc; border-radius: 18px; box-shadow: 0 2px 12px #eee; padding: 28px 24px; min-width: 320px; max-width: 340px; position: relative; }
.cart-summary-title { font-weight: 600; font-size: 1.08em; margin-bottom: 18px; color: #222; }
.cart-summary-list { margin-bottom: 18px; }
.cart-summary-item { display: flex; align-items: flex-start; gap: 14px; border-bottom: 1px solid #e0e0e0; padding-bottom: 14px; margin-bottom: 14px; }
.cart-summary-img { width: 54px; height: 54px; border-radius: 8px; object-fit: cover; background: #eee; }
.cart-summary-info { flex: 1; }
.cart-summary-name { font-weight: 600; font-size: 1em; color: #222; }
.cart-summary-price { font-weight: 700; color: #222; font-size: 1.08em; }
.cart-summary-total-row { display: flex; justify-content: space-between; align-items: center; font-size: 1.15em; font-weight: 700; margin-top: 18px; color: #222; border-top: 1px solid #e0e0e0; padding-top: 14px; }
.cart-summary-value { color: #222869; font-weight: 700; }
.cart-summary-actions { display: flex; justify-content: center; margin-top: 18px; }
.cart-continue-btn { background-color: #222869; width: 250px; color: white; border: none; border-radius: 12px; padding: 12px 0; font-size: 1.08em; font-weight: 600; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; }
.cart-continue-btn:hover { background-color: #181a3a; }
.cart-continue-btn:disabled { opacity: 0.6; cursor: not-allowed; }
.remove-btn { background: #e74c3c; color: #fff; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-size: 0.9em; font-family: inherit; }
.remove-btn:hover { background: #c0392b; }

#card-element { padding:12px; border:1px solid #ccc; border-radius:8px; background:#fafbfc; }
#card-errors { color:red; margin-top:8px; }
</style>

<div class="cart-main-container">
    <div class="upload-title" style="font-size:3em;font-weight:700;margin-bottom:20px;color: #181a3a">Shopping Cart</div>
</div>

<form id="checkoutForm">
    <div class="cart-main-container">
        <!-- LEFT SIDE: Form Fields -->
        <div class="cart-form-card">
            <div class="cart-form-label">Full Name *</div>
            <input id="full_name" type="text" class="cart-form-input" placeholder="Enter your full name" required>

            <div class="cart-form-label">Shipping Address *</div>
            <input id="shipping_address" type="text" class="cart-form-input" placeholder="Enter your shipping address" required>

            <div class="cart-form-label">Phone Number *</div>
            <input id="phone" type="text" class="cart-form-input" placeholder="Enter your phone number" required>


            <div class="cart-form-label" style="font-weight:700;">Payment Method</div>
            <div style="background:#f3f4f7;border-radius:10px;padding:16px 14px;margin-bottom:18px;">
                <div style="color:#222;font-size:0.98em;margin-bottom:10px;">
                    Pay securely with Visa / Mastercard
                </div>
                <div id="card-element"></div>
                <div id="card-errors" role="alert"></div>
            </div>
        </div>

        <!-- RIGHT SIDE: Order Summary -->
        <div class="cart-summary-card">
            <div class="cart-summary-title">Your Order</div>
            <div class="cart-summary-list">
                <?php if (!empty($_SESSION['cart'])): ?>
                    <?php foreach ($_SESSION['cart'] as $index => $item): ?>
                        <div class="cart-summary-item">
                            <img src="<?= htmlspecialchars($item['image']); ?>" class="cart-summary-img" alt="<?= htmlspecialchars($item['name']); ?>">
                            <div class="cart-summary-info">
                                <div class="cart-summary-name"><?= htmlspecialchars($item['name']); ?></div>
                                <div class="cart-summary-price">$<?= number_format($item['price'],2); ?> × <?= (int)$item['qty']; ?></div>
                            </div>
                            <form method="post" action="shopping-cart.php" style="margin-left:auto;">
                                <input type="hidden" name="remove_index" value="<?= $index; ?>">
                                <button type="submit" class="remove-btn">Remove</button>
                            </form>

                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="text-align:center;color:#888;">Your cart is empty.</p>
                <?php endif; ?>
            </div>

            <div class="cart-summary-total-row">
                <span>Total</span>
                <span class="cart-summary-value">$<?= number_format($total,2); ?></span>
            </div>

            <div class="cart-summary-actions">
                <button type="button" id="payBtn" class="cart-continue-btn" <?= empty($_SESSION['cart']) ? 'disabled' : ''; ?>>
                    <span class="icon">&#x1F4E6;</span> Pay & Create Order
                </button>
            </div>
        </div>
    </div>
</form>

<?php require_once('parts/footer/footer.php'); ?>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const stripe = Stripe("pk_test_51RqbolFUsud1M9XMtBLAEedMyB5j5is4T53kWc6xMQWdW5rmzpDr4bWYsRN8Q4rKA9jRa6diSeDLo3UU5C3jxeDF00ylyXTLXD");
    const elements = stripe.elements();
    const card = elements.create("card");
    card.mount("#card-element");

    const payBtn = document.getElementById("payBtn");

    payBtn.addEventListener("click", async () => {
        const fullName = document.getElementById("full_name").value.trim();
        const shippingAddress = document.getElementById("shipping_address").value.trim();
        const phone = document.getElementById("phone").value.trim();

        if (!fullName || !shippingAddress || !phone) {
            alert("Please fill in all required fields.");
            return;
        }

        payBtn.disabled = true;
        payBtn.textContent = "Processing...";

        try {
            const res = await fetch("create_order.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ full_name: fullName, shipping_address: shippingAddress, phone: phone })
            });

            const text = await res.text();
            console.log("Server response:", text);

            let data;
            try {
                data = JSON.parse(text);
            } catch (e) {
                alert("Invalid JSON from server. Check PHP error logs.");
                payBtn.disabled = false;
                payBtn.textContent = "Pay & Create Order";
                return;
            }

            if (data.error) {
                alert(data.error);
                payBtn.disabled = false;
                payBtn.textContent = "Pay & Create Order";
                return;
            }

            const { error } = await stripe.confirmCardPayment(data.client_secret, {
                payment_method: { card: card, billing_details: { name: fullName } }
            });

if (error) {
    alert(error.message);
    payBtn.disabled = false;
    payBtn.textContent = "Pay & Create Order";
} else {
    window.location.href = "order-success.php?order_id=" + data.order_id;
}


        } catch(err) {
            alert("Something went wrong: " + err.message);
            payBtn.disabled = false;
            payBtn.textContent = "Pay & Create Order";
        }
    });
});
</script>

<?php require_once('parts/layout/bottom-layout.php'); ?>
