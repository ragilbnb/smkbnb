<?php
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Kompetensi Keahlian';
$activePage = 'jurusan';
include __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <span class="section-tag">Program Pendidikan</span>
        <h1>Kompetensi Keahlian</h1>
        <p>Empat program keahlian unggulan yang dirancang selaras dengan kebutuhan industri masa kini.</p>
    </div>
</section>

<section class="section">
    <div class="container jurusan-list">
        <article id="tkj" class="card jurusan-detail">
            <div class="jurusan-badge">TKJ</div>
            <div class="jurusan-detail-body">
                <h2>Teknik Komputer dan Jaringan</h2>
                <p>
                    Program keahlian yang mempersiapkan peserta didik menjadi teknisi jaringan profesional, administrator server, serta spesialis infrastruktur teknologi informasi.
                </p>
                <div class="jurusan-meta-grid">
                    <div>
                        <h4>Materi Utama</h4>
                        <ul>
                            <li>Perakitan &amp; Troubleshooting Perangkat Keras</li>
                            <li>Administrasi Sistem Jaringan Linux &amp; Windows</li>
                            <li>Routing, Switching &amp; Jaringan Fiber Optik</li>
                            <li>Keamanan Jaringan &amp; Cloud Computing</li>
                        </ul>
                    </div>
                    <div>
                        <h4>Prospek Karier</h4>
                        <ul>
                            <li>Network Engineer / Administrator</li>
                            <li>IT Support &amp; System Administrator</li>
                            <li>Teknisi Fiber Optik &amp; ISP</li>
                            <li>Wirausaha Jasa Layanan IT</li>
                        </ul>
                    </div>
                </div>
            </div>
        </article>

        <article id="rpl" class="card jurusan-detail">
            <div class="jurusan-badge">RPL</div>
            <div class="jurusan-detail-body">
                <h2>Rekayasa Perangkat Lunak</h2>
                <p>
                    Mendidik siswa untuk menguasai siklus pengembangan perangkat lunak modern mulai dari perancangan antarmuka, pemrograman web/mobile, hingga manajemen basis data.
                </p>
                <div class="jurusan-meta-grid">
                    <div>
                        <h4>Materi Utama</h4>
                        <ul>
                            <li>Pemrograman Web (HTML, CSS, JS, PHP, MySQL)</li>
                            <li>Pengembangan Aplikasi Mobile &amp; Desktop</li>
                            <li>Desain UI/UX &amp; Pemodelan Basis Data</li>
                            <li>Pengujian Perangkat Lunak &amp; Git Workflow</li>
                        </ul>
                    </div>
                    <div>
                        <h4>Prospek Karier</h4>
                        <ul>
                            <li>Full-Stack / Web Developer</li>
                            <li>Mobile App Developer</li>
                            <li>Database Administrator</li>
                            <li>Software Quality Assurance (QA)</li>
                        </ul>
                    </div>
                </div>
            </div>
        </article>

        <article id="akl" class="card jurusan-detail">
            <div class="jurusan-badge">AKL</div>
            <div class="jurusan-detail-body">
                <h2>Akuntansi dan Keuangan Lembaga</h2>
                <p>
                    Membentuk tenaga ahli di bidang pengelolaan keuangan, penyusunan laporan akuntansi perusahaan, administrasi perpajakan, serta layanan perbankan.
                </p>
                <div class="jurusan-meta-grid">
                    <div>
                        <h4>Materi Utama</h4>
                        <ul>
                            <li>Akuntansi Keuangan &amp; Perusahaan Dagang/Jasa</li>
                            <li>Komputer Akuntansi (MYOB / Accurate)</li>
                            <li>Administrasi Perpajakan &amp; Spreadsheet</li>
                            <li>Praktikum Perbankan &amp; Layanan Keuangan</li>
                        </ul>
                    </div>
                    <div>
                        <h4>Prospek Karier</h4>
                        <ul>
                            <li>Staf Akuntansi &amp; Keuangan</li>
                            <li>Teller / Customer Service Perbankan</li>
                            <li>Staf Administrasi Pajak</li>
                            <li>Auditor Junior</li>
                        </ul>
                    </div>
                </div>
            </div>
        </article>

        <article id="tkro" class="card jurusan-detail">
            <div class="jurusan-badge">TKRO</div>
            <div class="jurusan-detail-body">
                <h2>Teknik Kendaraan Ringan Otomotif</h2>
                <p>
                    Menyiapkan mekanik otomotif yang terampil dalam perawatan berkala, perbaikan mesin, sistem pemindah tenaga, sasis, serta kelistrikan kendaraan modern.
                </p>
                <div class="jurusan-meta-grid">
                    <div>
                        <h4>Materi Utama</h4>
                        <ul>
                            <li>Pemeliharaan Mesin &amp; Sistem Bahan Bakar EFI</li>
                            <li>Sistem Sasis, Rem ABS &amp; Pemindah Tenaga</li>
                            <li>Kelistrikan Bodi &amp; AC Mobil</li>
                            <li>Diagnostik Kendaraan dengan Scanner OBD</li>
                        </ul>
                    </div>
                    <div>
                        <h4>Prospek Karier</h4>
                        <ul>
                            <li>Teknisi Bengkel Resmi (ATPM)</li>
                            <li>Service Advisor Otomotif</li>
                            <li>Operator Perakitan Industri Otomotif</li>
                            <li>Wirausaha Bengkel Mandiri</li>
                        </ul>
                    </div>
                </div>
            </div>
        </article>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
