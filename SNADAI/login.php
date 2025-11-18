<?php $head_title="Log in or Sign up || SNADAI" ?>
<?php require_once('parts/layout/top-layout.php'); ?>
<?php require_once('parts/header/header4.php'); ?>
<?php
$page_title = "Log in";

?>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800;900&display=swap" rel="stylesheet">
<style>

    body {
        font-family: 'Poppins', sans-serif;
        font-size: 20px; /* base size larger */
    line-height: 1.6;
    }
    .login-page {
        display: flex;
        min-height: 85vh;
    }
    .login-left {
        flex: 1;
        background: #cb8a20;
        color: #ffffffff;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 60px;
    }
    .login-left h1 {
        font-size: 72px;
        font-weight: 900;
        line-height: 1.2;
        margin-bottom: 25px;
        color: #fff;
    }
    .login-left p {
        max-width: 400px;
        font-size: 22px;
        margin-bottom: 50px;
        color: #fff;
    }
    .login-testimonial {
        background: #a36c16;
        padding: 20px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        max-width: 600px;
        font-size: 20px;
    }
    .login-testimonial strong {
    font-size: 22px;}

    .login-testimonial img {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        margin-right: 15px;
    }
    .login-right {
        flex: 1;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 60px;
    }
    .login-box {
        width: 100%;
        max-width: 500px;
    }
    .login-box h2 {
    font-size: 42px;   
    font-weight: 900; 
    margin-bottom: 15px;
    }
    .login-box p a {
        color: #cb8a20;
        text-decoration: none;
        font-weight: 700;
    }
    .login-box form {
        margin-top: 20px;
    }
    .login-box label {
        font-weight: 700;
        margin-top: 20px;
        display: block;
        font-size: 20px;
    }
    .login-box input {
        width: 100%;
        padding: 16px;
        margin-top: 10px;
        border: 1.5px solid #ccc;
        border-radius: 8px;
    }
    .login-box .forgot {
        text-align: right;
        margin-top: 12px;
    }
    .login-box .forgot a {
        font-size: 18px;
        color: #cb8a20;
        text-decoration: none;
    }
    .login-box button {
        width: 100%;
        margin-top: 25px;
        padding: 18px;
        border: none;
        border-radius: 8px;
        background: #cb8a20;
        color: #fff;
        font-size: 20px;
        font-weight: bold;
        cursor: pointer;
    }
    .login-box button:hover {
        background: #a36c16;
    }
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
        background-color: #cb8a20;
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
        background-color: #cb8a20;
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
    .code-inputs {
        display: flex;
        justify-content: space-between;
        margin-top: 20px;
        margin-bottom: 20px;
    }
    .code-inputs input {
        width: 45px;
        height: 55px;
        text-align: center;
        font-size: 24px;
        border-radius: 8px;
        border: 1.5px solid #ccc;
        outline: none;
    }
    .code-inputs input:focus {
        border-color: #6C63FF;
    }

    .note {
        background-color: #d4f4d2;
        padding: 10px;
        margin-bottom: 20px;
        border-radius: 6px;
        color: #27632a;
        font-size: 14px;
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

    <script>
    function openModal() {
        document.getElementById('forgotModal').style.display = 'flex';
    }
    function closeModal() {
        document.getElementById('forgotModal').style.display = 'none';
    }

    function openCodeModal() {
        document.getElementById('codeModal').style.display = 'flex';
    }
    function closeCodeModal() {
        document.getElementById('codeModal').style.display = 'none';
    }

    // Auto-focus next input
    document.addEventListener('DOMContentLoaded', function () {
        const inputs = document.querySelectorAll('.code-inputs input');
        inputs.forEach((input, index) => {
            input.addEventListener('input', () => {
                if (input.value.length === 1 && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
            });
        });
    });
</script>

<script>
    function openModal() {
        document.getElementById('forgotModal').style.display = 'flex';
    }
    function closeModal() {
        document.getElementById('forgotModal').style.display = 'none';
    }

    function openCodeModal() {
        document.getElementById('codeModal').style.display = 'flex';
    }
    function closeCodeModal() {
        document.getElementById('codeModal').style.display = 'none';
    }

    function openResetModal() {
        document.getElementById('resetModal').style.display = 'flex';
    }
    function closeResetModal() {
        document.getElementById('resetModal').style.display = 'none';
    }

    // Auto-focus next input
    document.addEventListener('DOMContentLoaded', function () {
        const inputs = document.querySelectorAll('.code-inputs input');
        inputs.forEach((input, index) => {
            input.addEventListener('input', () => {
                if (input.value.length === 1 && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
            });
        });
    });
</script>



<section class="login-page">
    <div class="login-left">
        <h1>Welcome<br>back.</h1>
        <p >Peer-to-peer for artist and art lover find the best art that suits your interest.</p> 
        <div class="login-testimonial">
            <img src="assets/img/11.jpg" alt="Artist">
            <div>
                <small>SnaDai helps me to build the best connection with my customer.</small><br>
                <strong>Sreng Visal</strong><br>
                <span>Artist</span>
            </div>
        </div>
    </div>

    <div class="login-right">
        <div class="login-box">
            <h2>Login</h2>
            <p>Don’t have an account? <a href="register.php">Register</a></p>

            <form action="login-process.php" method="post">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter email address" required>

                <label>Password</label>
                <input type="password" name="password" placeholder="Password" required>

                <div class="forgot">
                    <a href="javascript:void(0);" onclick="openModal()">Forgot your password?</a>
                    <i class="uil-eye toggle-password-type"></i>
                </div>

                <button type="submit">Login</button>
            </form>
        </div>
    </div>
</section>

<!-- Forgot Password Modal -->
<div id="forgotModal" class="modal-overlay">
  <div class="modal-content">
    <h2>Forgot Password</h2>
    <p>Enter your email address</p>
    <form onsubmit="event.preventDefault(); closeModal(); openCodeModal();">
    <input type="email" name="email" placeholder="Enter email address" required>
    <button type="submit">Continue</button>
</form>

    <span class="close-btn" onclick="closeModal()">×</span>
  </div>
</div>

<!-- Enter Code Modal -->
<div id="codeModal" class="modal-overlay">
  <div class="modal-content">
    <h2>Enter Verification Code</h2>
    <p>Please enter the 6-digit code sent to your email.</p>
    <form onsubmit="event.preventDefault(); closeCodeModal(); openResetModal();">
      <div class="code-inputs">
        <input type="text" name="code[]" maxlength="1" required>
        <input type="text" name="code[]" maxlength="1" required>
        <input type="text" name="code[]" maxlength="1" required>
        <input type="text" name="code[]" maxlength="1" required>
        <input type="text" name="code[]" maxlength="1" required>
        <input type="text" name="code[]" maxlength="1" required>
      </div>
      <button type="submit">Verify</button>
    </form>
    <span class="close-btn" onclick="closeCodeModal()">×</span>
  </div>
</div>

<?php require_once('parts/footer/footer.php'); ?>
<?php require_once('parts/layout/bottom-layout.php'); ?>


<!-- Reset New Password Modal -->
<div id="resetModal" class="modal-overlay">
  <div class="modal-content">
    <h2>New Password</h2>
    <div class="note">Please create a new password that you don’t use on any other site.</div>
    <form action="reset-password-process.php" method="post">
      <input type="password" name="new_password" placeholder="Create new password" required>
      <input type="password" name="confirm_password" placeholder="Confirm your password" required>
      <button type="submit">Change</button>
    </form>
    <span class="close-btn" onclick="closeResetModal()">×</span>
  </div>
</div>
