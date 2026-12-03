<header class="header">
    <div class="logo">
        <a href="dashboard.php" style="font-weight:bold; font-size:1.4rem; letter-spacing:1px; display:flex; align-items:center; gap:8px;">
            <img src="assets/img/logo.png" alt="9Eleven" onerror="this.style.display='none'">
            9ELEVEN
        </a>
    </div>
    <div class="usuario">
                <form method="POST" action="cerrarSesion.php" style="margin:0;">
            <?= csrfCampo() ?>
            <button type="submit" style="background:none; border:none; color:inherit; font:inherit; cursor:pointer; padding:0;">Log Out</button>
        </form>
        <div class="avatar"></div>
    </div>
</header>
