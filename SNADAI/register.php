<?php $head_title="Sign Up || SNADAI" ?>
<?php require_once('parts/layout/top-layout.php'); ?>
<?php require_once('parts/header/header4.php'); ?>
<?php
$page_title = "Sign Up";

?>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800;900&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Poppins', sans-serif;
        font-size: 20px;
        line-height: 1.6;
    }
    .signup-page {
        display: flex;
        min-height: 100vh;
    }
    .signup-left {
        flex: 1;
        background: #cb8a20;
        color: #fff;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 60px;
    }
    .signup-left h1 {
        font-size: 68px;
        font-weight: 900;
        line-height: 1.2;
        margin-bottom: 25px;
        color: #fff;
    }
    .signup-left p {
        max-width: 400px;
        font-size: 22px;
        margin-bottom: 50px;
        color: #fff;
    }
    .signup-testimonial {
        background: #a36c16;
        padding: 20px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        max-width: 600px;
        font-size: 20px;
    }
    .signup-testimonial img {
        width: 55px;
        height: 55px;
        border-radius: 50%;
        margin-right: 15px;
    }
    .signup-right {
        flex: 1;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 60px;
    }
    .signup-box {
        width: 100%;
        max-width: 500px;
    }
    .signup-box h2 {
        font-size: 42px;
        font-weight: 900;
        margin-bottom: 15px;
    }
    .signup-box p {
        font-size: 20px;
    }
    .signup-box p a {
        font-size: 20px;
        color: #cb8a20;
        font-weight: 700;
        text-decoration: none;
    }
    .signup-box label {
        font-weight: 700;
        margin-top: 20px;
        display: block;
        font-size: 20px;
    }
    .signup-box input, 
    .signup-box .role-select {
        width: 100%;
        padding: 16px;
        font-size: 18px;
        margin-top: 10px;
        border: 1.5px solid #ccc;
        border-radius: 8px;
    }
    .signup-box .role-options {
        display: flex;
        gap: 20px;
        margin-top: 10px;
    }
    .signup-box .role-options label {
        flex: 1;
        border: 1.5px solid #ccc;
        border-radius: 8px;
        padding: 14px;
        text-align: center;
        cursor: pointer;
        font-size: 18px;
        font-weight: 600;
    }
    .signup-box .role-options input[type="radio"] {
        display: none;
    }
    .signup-box .role-options input[type="radio"]:checked + label {
        border: 2px solid #cb8a20;
        background: #fdf3e0;
        color: #cb8a20;
    }
    .signup-box button {
        width: 100%;
        margin-top: 30px;
        padding: 18px;
        border: none;
        border-radius: 8px;
        background: #cb8a20;
        color: #fff;
        font-size: 20px;
        font-weight: bold;
        cursor: pointer;
    }
    .signup-box button:hover {
        background: #a36c16;
    }
</style>

<section class="signup-page">
    <div class="signup-left">
        <h1>Join the best<br>art world</h1>
        <p>We help you deliver your artwork to your potential customers with our system.</p>
        <div class="signup-testimonial">
            <img src="assets/img/22.jpg" alt="Artist">
            <div>
                <small>Thank SnaDai for helps me to find a best artworks for my coffee shops.</small><br>
                <strong>SINDIIRUU</strong><br>
                <span>Buyer</span>
            </div>
        </div>
    </div>

    <div class="signup-right">
        <div class="signup-box">
            <h2>Sign Up</h2>
            <p>Already have an account? <a href="login.php">Login</a></p>

            <form action="register-process.php" method="post">
                <label>Which one are you?</label>
                <div class="role-options">
                    <input type="radio" id="artist" name="role" value="Artist" required>
                    <label for="artist">I'm an Artist</label>

                    <input type="radio" id="buyer" name="role" value="Buyer" required>
                    <label for="buyer">I'm a Buyer</label>
                </div>

                <label>Email</label>
                <input type="email" name="email" placeholder="Enter your email" required>

                <label>Username</label>
                <input type="text" name="username" placeholder="Enter a username" required>

                <label>Country</label>
                <input type="text" name="country" placeholder="Enter a country" required>

                <label>Password</label>
                <input type="password" name="password" placeholder="Enter password" required>

                <label>Confirm Password</label>
                <input type="password" name="confirm_password" placeholder="Confirm password" required>

                <button type="submit">Create Account</button>
            </form>
            
      

        </div>
    </div>
</section>
<form action="register-process.php" method="post">

<?php require_once('parts/footer/footer.php'); ?>
<?php require_once('parts/layout/bottom-layout.php'); ?>
