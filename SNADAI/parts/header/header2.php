<?php session_start(); ?>
<!--Start Main Header One -->
<header class="main-header main-header-one style2">
    <div id="sticky-header" class="menu-area">
        <div class="auto-container">
            <div class="menu-area__inner">
                <div class="mobile-nav-toggler"><i class="fas fa-bars"></i></div>
                <div class="menu-wrap">
                    <nav class="menu-nav">
                        <div class="main-header-one__inner">
                            <div class="main-header-one__left">
                                <div class="logo-box">
                                    <a href="index.php"> 
                                        <img src="assets/img/resource/logo-1.png" alt="">
                                    </a>
                                </div>

                                <div class="navbar-wrap main-menu">
                                    <?php require_once('parts/header/menu.php'); ?>
                                </div>
                            </div>

                            <div class="main-header-one__right">
                               

                                <div class="header-shopping-cart">
                                    <a href="shopping-cart.php">
                                        <span class="icon-shopping-cart"></span>
                                    </a>
                                </div>

                                <div class="btn-box">
                                      <?php if (isset($_SESSION['username'])): ?>
                                        <span class="txt" ><a href="user-pf.php" 
                                        style="font-weight: 800; font-size: 16px; color: #000000ff; text-transform: uppercase; margin-right:15px;">
                                            Hello, <?php echo htmlspecialchars($_SESSION['username']); ?>
                                        </a>
                                        </span>
                                        <a class="thm-btn" href="log-out.php">
                                            <span class="txt">Logout</span>
                                        </a>
                                    <?php else: ?>
                                        <a class="thm-btn" href="login.php">
                                            <span class="txt">Sign In &amp; Sign Up</span>
                                        </a>
                                    <?php endif; ?>



                                </div>

                            </div>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</header>
<!--End Main Header One -->
