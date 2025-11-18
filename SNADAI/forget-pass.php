<?php $head_title="Forgot Password || SNADAI" ?>
<?php require_once('parts/layout/top-layout.php'); ?>
<?php require_once('parts/header/header4.php'); ?>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
/* Modal Styling */
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.4);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 9999;
}
.modal-content {
    background: #fff;
    padding: 30px;
    border-radius: 10px;
    text-align: center;
    width: 100%;
    max-width: 400px;
    position: relative;
    animation: fadeIn 0.3s ease;
}
.modal-content h2 {
    font-size: 26px;
    margin-bottom: 10px;
}
.modal-content input[type="email"] {
    width: 100%;
    padding: 15px;
    margin-top: 15px;
    border-radius: 8px;
    border: 1.5px solid #ccc;
    font-size: 16px;
}
.modal-content button {
    margin-top: 20px;
    background-color: #6C63FF;
    color: white;
    border: none;
    padding: 15px;
    border-radius: 8px;
    width: 100%;
    font-weight: bold;
    font-size: 16px;
    cursor: pointer;
}
.modal-content button:hover {
    background-color: #554cd5;
}
.close-btn {
    position: absolute;
    top: 10px;
    right: 20px;
    font-size: 24px;
    font-weight: bold;
    color: #999;
    cursor: pointer;
}
@keyframes fadeIn {
    from {opacity: 0; transform: scale(0.95);}
    to {opacity: 1; transform: scale(1);}
}

</style>
<script>
function openModal() {
    document.getElementById('forgotModal').style.display = 'flex';
}
function closeModal() {
    document.getElementById('forgotModal').style.display = 'none';
}
</script>

<!-- Forgot Password Modal -->
<div id="forgotModal" class="modal-overlay">
  <div class="modal-content">
    <h2>Forgot Password</h2>
    <p>Enter your email address</p>
    <form action="send-reset-link.php" method="post">
      <input type="email" name="email" placeholder="Enter email address" required>
      <button type="submit">Continue</button>
    </form>
    <span class="close-btn" onclick="closeModal()">×</span>
  </div>
</div>

