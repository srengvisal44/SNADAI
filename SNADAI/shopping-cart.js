// Initialize Stripe
const stripe = Stripe("pk_test_51RqbolFUsud1M9XMtBLAEedMyB5j5is4T53kWc6xMQWdW5rmzpDr4bWYsRN8Q4rKA9jRa6diSeDLo3UU5C3jxeDF00ylyXTLXD");
const elements = stripe.elements();
const card = elements.create("card", { hidePostalCode: true });
card.mount("#card-element");

// Real-time card errors
card.on("change", (event) => {
    const displayError = document.getElementById("card-errors");
    displayError.textContent = event.error ? event.error.message : "";
});

// Pay button click
document.getElementById("payBtn").addEventListener("click", async () => {
    const fullName = document.getElementById("full_name").value.trim();
    const shippingAddress = document.getElementById("shipping_address").value.trim();
    const phone = document.getElementById("phone").value.trim();
    const payBtn = document.getElementById("payBtn");

    if (!fullName || !shippingAddress || !phone) {
        alert("Please fill in all required fields.");
        return;
    }

    payBtn.disabled = true;
    payBtn.textContent = "Processing...";

    try {
        // Create Stripe PaymentIntent
        const res = await fetch("create_payment_intent.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
        });
        const data = await res.json();

        if (data.error) {
            alert(data.error);
            payBtn.disabled = false;
            payBtn.textContent = "Pay & Create Order";
            return;
        }

        // Confirm Stripe payment
        const { error, paymentIntent } = await stripe.confirmCardPayment(data.client_secret, {
            payment_method: { card: card, billing_details: { name: fullName } }
        });

        if (error) {
            alert(error.message);
            payBtn.disabled = false;
            payBtn.textContent = "Pay & Create Order";
            return;
        }

        // Payment successful → save order
        const orderRes = await fetch("create_order.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ full_name: fullName, shipping_address: shippingAddress, phone: phone })
        });
        const orderData = await orderRes.json();

        if (orderData.error) {
            alert(orderData.error);
            payBtn.disabled = false;
            payBtn.textContent = "Pay & Create Order";
            return;
        }

        alert("Payment successful! Order created.");
        window.location.href = "order-success.php";

    } catch (err) {
        alert("Something went wrong: " + err.message);
        payBtn.disabled = false;
        payBtn.textContent = "Pay & Create Order";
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



});
