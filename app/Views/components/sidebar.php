<!-- ======= Sidebar ======= -->
<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

        <li class="nav-item">
            <a class="nav-link <?php echo (uri_string() == '') ? "" : "collapsed" ?>" href="/">
                <i class="bi bi-grid"></i>
                <span>Home</span>
            </a>
        </li><!-- End Home Nav -->

        <li class="nav-item">
            <a class="nav-link <?php echo (uri_string() == 'produk') ? "" : "collapsed" ?>" href="produk">
                <i class="bi bi-laptop"></i>
                <span>Produk Laptop</span>
            </a>
        </li><!-- End Produk Nav -->

        <li class="nav-item">
            <a class="nav-link <?php echo (uri_string() == 'keranjang') ? "" : "collapsed" ?>" href="keranjang">
                <i class="bi bi-cart-check"></i>
                <span>Keranjang & Checkout</span>
            </a>
        </li><!-- End Keranjang Nav -->

        <?php if (session()->get('role') == 'manager'): ?>
            <li class="nav-item">
                <a class="nav-link <?php echo (uri_string() == 'pemasukan') ? "" : "collapsed" ?>" href="pemasukan">
                    <i class="bi bi-cash-stack"></i>
                    <span>Pemasukan</span>
                </a>
            </li><!-- End Pemasukan Nav -->

            <li class="nav-item">
                <a class="nav-link <?php echo (uri_string() == 'pengeluaran') ? "" : "collapsed" ?>" href="pengeluaran">
                    <i class="bi bi-wallet"></i>
                    <span>Pengeluaran</span>
                </a>
            </li><!-- End Pengeluaran Nav -->
        <?php endif; ?>

        <?php if (session()->get('role') == 'staf' || session()->get('role') == 'manager'): ?>
            <li class="nav-item">
                <a class="nav-link <?php echo (uri_string() == 'stok') ? "" : "collapsed" ?>" href="/stok">
                    <i class="bi bi-box-seam"></i>
                    <span>Cek Stok Barang</span>
                </a>
            </li>
        <?php endif; ?>

        <li class="nav-item">
            <a class="nav-link <?php echo (uri_string() == 'user') ? "" : "collapsed" ?>" href="user">
                <i class="bi bi-person-circle"></i>
                <span>Profil Saya</span>
            </a>
        </li><!-- End User Nav -->

    </ul>

</aside><!-- End Sidebar-->