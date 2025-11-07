<header>
    <h1 style="color: #33286c; text-align: center;">My Personal Website</h1>
<nav>
    <ul>
        <li class="{{ request()->is('beranda') ? 'active' : '' }}">
            <a href="/beranda">Beranda</a>
        </li>
        <li class="{{ request()->is('datadiri') ? 'active' : '' }}">
            <a href="/datadiri">Data Diri</a>
        </li>
        <li class="{{ request()->is('aktivitas') ? 'active' : '' }}">
            <a href="/aktivitas">Aktivitas</a>
        </li>
        <li class="{{ request()->is('kontak') ? 'active' : '' }}">
            <a href="/kontak">Kontak</a>
        </li>
    </ul>
</nav>

<style>
    nav {
        background-color: #33286c;
        padding: 10px;
    }

    nav ul {
        list-style-type: none;
        margin: 0;
        padding: 0;
        display: flex;
    }

    nav ul li {
        margin-right: 20px;
    }

    nav ul li a {
        color: white;
        text-decoration: none;
        font-weight: bold;
    }

    nav ul li a:hover,
    nav ul li.active a {
        text-decoration: underline;
    }
</style>
</header>