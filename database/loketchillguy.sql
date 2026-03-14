-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Waktu pembuatan: 28 Des 2024 pada 09.11
-- Versi server: 10.4.27-MariaDB
-- Versi PHP: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `loketchillguy`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `berita`
--

CREATE TABLE `berita` (
  `id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `isi` text NOT NULL,
  `foto` text NOT NULL,
  `judul` text NOT NULL,
  `kategori` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `berita`
--

INSERT INTO `berita` (`id`, `tanggal`, `isi`, `foto`, `judul`, `kategori`) VALUES
(2, '2023-06-13', '<p>Lampung terkenal karena memiliki banyak destinasi wisata alam, keasriannya masih terjaga dan belum diketahui banyak orang sehingga disebut Hidden Gems. Salah satunya adalah Air Terjun Way Tayas yang eksotis.<br />\r\nDikutip dari website Pemkab Lampung Selatan, Air terjun Way Tayas memiliki ketinggian dari atas ke dasar air sekitar 69 meter. Jika ingin berenang tentu aman, kedalaman air kolam yang berada di bawah air terjun tidak sampai 2 meter.<br />\r\n<br />\r\nFakta menarik nama Air Terjun Way Tayas, dalam Bahasa Lampung memiliki makna yakni &quot;Way&quot; artinya Air dan &quot;Tayas&quot; berasal dari kata Tayos yang artinya tak pernah mati. Sehingga dalam arti luas Air Tayos adalah Air yang tak pernah mati.</p>\r\n', 'be66ce08-cfd5-4e06-aea4-c7dc62bf5432_169.jpg', 'Air Terjun Way Tayas, Wisata Hidden Gems di Lampung yang Eksotis', 'Desa'),
(3, '2023-06-12', '<p>Jika dilihat lebih dekat, Pulau Pahawang tidak hanya menyajikan panorama laut biru.kehijauan. Namun, ada juga berbagai jenis terumbu karang yang turut menghiasi keindahan dalam lautnya.<br />\r\n<br />\r\nKeindahan itu bisa dieksplorasi wisatawan melalui kegiatan snorkeling maupun diving. Salah satu spot snorkling terbaik di Pulau Pahawang terletak di Taman Nemo. Disana wisatawan bisa menjelajah dalam air sambil menikmati terumbu karang dan ditemani ikan-ikan cantik.<br />\r\n<br />\r\nDaya tarik di Pulau Pahawang ini tentunya tidak sekedar pada alamnya saja. Masyarakat setempat pun kompak menjaga kebersihan dan kealamian dari Pulau Pahawang ini. Sehingga nuansanya tetap terjaga dengan baik.</p>\r\n', 'pulau-pahawang-lampung_169.jpeg', 'Pulau Pahawang Lampung: Daya Tarik, Fasilitas, Rute, dan Harga', 'Desa');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `idkategori` int(11) NOT NULL,
  `namakategori` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`idkategori`, `namakategori`) VALUES
(10, '  Musik Klasik'),
(11, '  Musik Indie'),
(13, 'EDM ');

-- --------------------------------------------------------

--
-- Struktur dari tabel `konser`
--

CREATE TABLE `konser` (
  `idkonser` int(11) NOT NULL,
  `idkategori` int(11) NOT NULL,
  `namakonser` text NOT NULL,
  `hargakonser` text NOT NULL,
  `fotokonser` text NOT NULL,
  `deskripsikonser` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `konser`
--

INSERT INTO `konser` (`idkonser`, `idkategori`, `namakonser`, `hargakonser`, `fotokonser`, `deskripsikonser`) VALUES
(22, 10, 'Harmony of the Night', '250000', '1131w-gYX-GJy1OyM.webp', '<p>Nikmati malam yang penuh keindahan dengan orkestra klasik yang membawakan karya-karya dari Beethoven, Mozart, hingga komposer modern. Dilengkapi tata cahaya yang memukau dan suasana elegan, konser ini membawa Anda ke dalam perjalanan magis di dunia musik klasik.</p>\r\n'),
(23, 11, 'Sunset Vibes Festival', '200000', '1131w-y25eREbnR5k.webp', '<p>Konser santai di tepi pantai yang menampilkan musisi indie dan pop akustik lokal. Dengan suasana matahari terbenam dan dekorasi bohemian, ini adalah tempat sempurna untuk menikmati musik dengan teman-teman sambil menikmati hidangan street food.</p>\r\n'),
(24, 13, 'Electroverse 2024', '300000', 'purple-modern-music-concert-poster-design-template-75cf6a5693edd99f1959fded71313738_screen.jpg', '<p>Rasakan energi tak terbatas di Electroverse 2024, konser EDM terbesar tahun ini! DJ ternama dari seluruh dunia akan menggetarkan panggung dengan musik dan efek visual luar biasa. Ajak teman-teman Anda untuk merasakan pesta dansa paling spektakuler sepanjang malam.</p>\r\n');

-- --------------------------------------------------------

--
-- Struktur dari tabel `konserfoto`
--

CREATE TABLE `konserfoto` (
  `idkonserfoto` int(11) NOT NULL,
  `idkonser` int(11) NOT NULL,
  `foto` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran`
--

CREATE TABLE `pembayaran` (
  `idpembayaran` int(11) NOT NULL,
  `idpembelian` int(11) NOT NULL,
  `nama` text NOT NULL,
  `tanggaltransfer` text NOT NULL,
  `tanggal` datetime NOT NULL,
  `bukti` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pembayaran`
--

INSERT INTO `pembayaran` (`idpembayaran`, `idpembelian`, `nama`, `tanggaltransfer`, `tanggal`, `bukti`) VALUES
(3, 3, 'Sugeng', '2024-12-28', '2024-12-28 00:00:00', '20241228151056thread-222490509-9593411244317509286 (2).jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembelian`
--

CREATE TABLE `pembelian` (
  `idpembelian` int(11) NOT NULL,
  `notransaksi` text NOT NULL,
  `id` int(11) NOT NULL,
  `tanggalbeli` date NOT NULL,
  `totalbeli` text NOT NULL DEFAULT '\'belum bayar\'',
  `statusbeli` text NOT NULL,
  `waktu` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pembelian`
--

INSERT INTO `pembelian` (`idpembelian`, `notransaksi`, `id`, `tanggalbeli`, `totalbeli`, `statusbeli`, `waktu`) VALUES
(3, '#INV-20241228031046', 13, '2024-12-28', '200000', 'Pesanan Di Terima', '2024-12-28 15:10:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembeliankonser`
--

CREATE TABLE `pembeliankonser` (
  `idpembeliandetail` int(11) NOT NULL,
  `idpembelian` int(11) NOT NULL,
  `idkonser` int(11) NOT NULL,
  `nama` text NOT NULL,
  `harga` text NOT NULL,
  `subharga` text NOT NULL,
  `jumlah` text NOT NULL,
  `waktutiket` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pembeliankonser`
--

INSERT INTO `pembeliankonser` (`idpembeliandetail`, `idpembelian`, `idkonser`, `nama`, `harga`, `subharga`, `jumlah`, `waktutiket`) VALUES
(3, 3, 23, 'Sunset Vibes Festival', '200000', '200000', '1', '2024-12-28 15:10:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengguna`
--

CREATE TABLE `pengguna` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` text NOT NULL,
  `telepon` varchar(12) NOT NULL,
  `alamat` text NOT NULL,
  `level` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `pengguna`
--

INSERT INTO `pengguna` (`id`, `nama`, `email`, `password`, `telepon`, `alamat`, `level`) VALUES
(1, 'Administrator', 'admin@gmail.com', 'admin', '0812345678', 'Palembang', 'Admin'),
(10, 'Annisa Destiany', 'annisadestiany23@gmail.com', 'annisa', '085159992082', 'Jakarta', 'Pelanggan'),
(13, 'Sugeng', 'sugeng@gmail.com', 'sugeng', '08952815929', 'Jl. Palembang', 'Pelanggan'),
(16, 'Dr. Alberto', 'kepala@gmail.com', 'kepala', '', '', 'Kepala Resort');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`idkategori`);

--
-- Indeks untuk tabel `konser`
--
ALTER TABLE `konser`
  ADD PRIMARY KEY (`idkonser`),
  ADD KEY `id_kategori` (`idkategori`);

--
-- Indeks untuk tabel `konserfoto`
--
ALTER TABLE `konserfoto`
  ADD PRIMARY KEY (`idkonserfoto`);

--
-- Indeks untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`idpembayaran`),
  ADD KEY `idbeli` (`idpembelian`);

--
-- Indeks untuk tabel `pembelian`
--
ALTER TABLE `pembelian`
  ADD PRIMARY KEY (`idpembelian`),
  ADD KEY `id` (`id`);

--
-- Indeks untuk tabel `pembeliankonser`
--
ALTER TABLE `pembeliankonser`
  ADD PRIMARY KEY (`idpembeliandetail`);

--
-- Indeks untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `berita`
--
ALTER TABLE `berita`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `idkategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `konser`
--
ALTER TABLE `konser`
  MODIFY `idkonser` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT untuk tabel `konserfoto`
--
ALTER TABLE `konserfoto`
  MODIFY `idkonserfoto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `idpembayaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `pembelian`
--
ALTER TABLE `pembelian`
  MODIFY `idpembelian` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `pembeliankonser`
--
ALTER TABLE `pembeliankonser`
  MODIFY `idpembeliandetail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `konser`
--
ALTER TABLE `konser`
  ADD CONSTRAINT `konser_ibfk_1` FOREIGN KEY (`idkategori`) REFERENCES `kategori` (`idkategori`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`idpembelian`) REFERENCES `pembelian` (`idpembelian`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pembelian`
--
ALTER TABLE `pembelian`
  ADD CONSTRAINT `pembelian_ibfk_1` FOREIGN KEY (`id`) REFERENCES `pengguna` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
