
<h3>Menu Navigasi</h3>

<ul>
    <?php if (Auth::check()): ?>
        <li><a href="/lab10_php_oop/dashboard/index">Dashboard</a></li>
    <?php endif; ?>

    <li><a href="/lab10_php_oop/artikel/index">Data Artikel</a></li>
    <li><a href="/lab10_php_oop/artikel/tambah">Tambah Artikel</a></li>

    <?php if (Auth::check()): ?>
        <li><a href="/lab10_php_oop/auth/logout">Logout</a></li>
    <?php else: ?>
        <li><a href="/lab10_php_oop/auth/register">Register</a></li>
        <li><a href="/lab10_php_oop/auth/login">Login</a></li>
    <?php endif; ?>
</ul>
