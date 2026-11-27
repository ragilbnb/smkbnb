    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container footer-grid">
            <div class="footer-col">
                <div class="brand footer-brand">
                    <div class="brand-logo" aria-hidden="true">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                            <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                        </svg>
                    </div>
                    <div class="brand-text">
                        <strong>SMK Bangun Nusa Bangsa</strong>
                        <small>Cerdas, Terampil, Berkarakter</small>
                    </div>
                </div>
                <p class="footer-desc">
                    Lembaga pendidikan kejuruan yang berkomitmen mencetak lulusan siap kerja, berdaya saing global, dan berakhlak mulia.
                </p>
            </div>

            <div class="footer-col">
                <h4>Tautan Cepat</h4>
                <ul class="footer-links">
                    <li><a href="<?= e(base_url('index.php')) ?>">Beranda</a></li>
                    <li><a href="<?= e(base_url('profil.php')) ?>">Profil Sekolah</a></li>
                    <li><a href="<?= e(base_url('jurusan.php')) ?>">Program Keahlian</a></li>
                    <li><a href="<?= e(base_url('artikel.php')) ?>">Berita &amp; Artikel</a></li>
                    <li><a href="<?= e(base_url('kontak.php')) ?>">Hubungi Kami</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Kompetensi Keahlian</h4>
                <ul class="footer-links">
                    <li><a href="<?= e(base_url('jurusan.php#tkj')) ?>">Teknik Komputer &amp; Jaringan</a></li>
                    <li><a href="<?= e(base_url('jurusan.php#rpl')) ?>">Rekayasa Perangkat Lunak</a></li>
                    <li><a href="<?= e(base_url('jurusan.php#akl')) ?>">Akuntansi &amp; Keuangan Lembaga</a></li>
                    <li><a href="<?= e(base_url('jurusan.php#tkro')) ?>">Teknik Kendaraan Ringan Otomotif</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Kontak Sekolah</h4>
                <ul class="footer-contact">
                    <li>Jl. Pendidikan Raya No. 45, Kec. Harapan Baru, Kota Nusantara 17111</li>
                    <li>Telp: (021) 8899-1234</li>
                    <li>Email: info@smkbangunnusabangsa.sch.id</li>
                    <li>Jam Kerja: Senin - Jumat, 07.00 - 15.30 WIB</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container footer-bottom-inner">
                <p>&copy; <?= date('Y') ?> SMK Bangun Nusa Bangsa. Seluruh hak cipta dilindungi.</p>
                <a href="<?= e(base_url('admin/login.php')) ?>">Login Admin</a>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            const toggle = document.getElementById('navToggle');
            const menu = document.getElementById('navMenu');
            if (toggle && menu) {
                toggle.addEventListener('click', function () {
                    const isOpen = menu.classList.toggle('open');
                    toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                });
            }
        })();
    </script>
</body>
</html>
