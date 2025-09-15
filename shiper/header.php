<header>
    <div id="header">  
        <div class="nav-container">
        </div>  
        <div class="logo">
            <?php
            session_start();
            if (isset($_SESSION['maShipper'])) {
                $encodedMaShipper = urlencode(base64_encode($_SESSION['maShipper']));
                echo '<a href="danhsachlohang.php?maShipper=' . $encodedMaShipper . '"><img src="../img/logo-no-background.png" class="logo-img"></a>';
            } else {
                echo '<a href="login.php"><img src="../img/logo-no-background.png" class="logo-img"></a>';
            }
            ?>
        </div>
        <div class="icon">
            <div class="user-icon">
                <a href="./dangnhap.php"><i class="fa-solid fa-user"></i></a>
            </div>
        </div>
    </div>
</header>
