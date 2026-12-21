<defs>
  <pattern id="bookedHatch" width="10" height="10" patternTransform="rotate(45 0 0)" patternUnits="userSpaceOnUse">
    <line x1="0" y1="0" x2="0" y2="10" stroke="#94a3b8" stroke-width="3.5" />
  </pattern>
  <linearGradient id="chasmGrad" x1="0" y1="0" x2="0" y2="1">
    <stop offset="0%" stop-color="#1e293b" />
    <stop offset="70%" stop-color="#334155" />
    <stop offset="100%" stop-color="#475569" />
  </linearGradient>
</defs>

<!-- TEPI ATAS: TEBING & JURANG TIMUR -->
<path d="M 0,0 L 1200,0 L 1200,108 Q 920,132 600,112 Q 280,92 0,118 Z" fill="url(#chasmGrad)" />
<path d="M 0,118 Q 280,92 600,112 Q 920,132 1200,108" fill="none" stroke="#dc2626" stroke-width="3" stroke-dasharray="10 6" />
<path d="M 0,48 Q 350,25 700,45 Q 980,62 1200,38" fill="none" stroke="#64748b" stroke-width="1.5" stroke-dasharray="6 6" opacity="0.6" />
<path d="M 0,82 Q 300,58 650,78 Q 950,95 1200,72" fill="none" stroke="#64748b" stroke-width="1.5" stroke-dasharray="6 6" opacity="0.6" />

<text x="600" y="42" text-anchor="middle" font-size="13" font-weight="bold" fill="#f8fafc" letter-spacing="3">
  &#9888; JURANG TIMUR &amp; GARDU PANDANG LAUTAN AWAN (TEPI TEBING)
</text>
<text x="600" y="64" text-anchor="middle" font-size="10.5" fill="#cbd5e1" letter-spacing="1.5">
  JURANG CURAM &bull; TETAP DI BELAKANG PAGAR PENGAMAN
</text>

<!-- Dek Pandang Matahari Terbit -->
<g transform="translate(505, 84)">
  <rect width="190" height="36" rx="10" fill="#fefae0" stroke="#dda15e" stroke-width="2" />
  <text x="95" y="22" text-anchor="middle" font-size="11" fill="#9c5518" font-weight="bold">&#9728; DEK PANDANG SUNRISE</text>
</g>

<!-- DATARAN TENGAH: ZONA PERKEMAHAN A - D -->
<!-- Latar Belakang Zona A -->
<rect x="50" y="142" width="1100" height="128" rx="18" fill="#d8f3dc" opacity="0.55" />
<text x="70" y="164" font-size="11" font-weight="bold" fill="#1b4332" letter-spacing="1.5">ZONA A &bull; SUNRISE RIDGE (PANORAMA TEPI TEBING &bull; 1.435 MDPL)</text>

<!-- Latar Belakang Zona B -->
<rect x="50" y="286" width="525" height="176" rx="18" fill="#d8f3dc" opacity="0.55" />
<text x="70" y="308" font-size="11" font-weight="bold" fill="#1b4332" letter-spacing="1.5">ZONA B &bull; HUTAN PINUS (PINE GROVE)</text>

<!-- Latar Belakang Zona C -->
<rect x="615" y="286" width="535" height="176" rx="18" fill="#d8f3dc" opacity="0.55" />
<text x="635" y="308" font-size="11" font-weight="bold" fill="#1b4332" letter-spacing="1.5">ZONA C &bull; TERAS LEMBAH KABUT (MIST VALLEY)</text>

<!-- Latar Belakang Zona D -->
<rect x="210" y="472" width="780" height="145" rx="18" fill="#d8f3dc" opacity="0.55" />

<!-- Amfiteater Api Unggun (Kiri Zona D) -->
<g transform="translate(55, 480)">
  <rect width="135" height="130" rx="18" fill="#bc6c25" opacity="0.92" />
  <text x="67" y="60" text-anchor="middle" font-size="12" fill="#fff" font-weight="bold">API UNGGUN</text>
  <text x="67" y="77" text-anchor="middle" font-size="10.5" fill="#fefae0">Amfiteater</text>
</g>

<!-- Padang Rumput Terbuka Starlight (Kanan Zona D) -->
<g transform="translate(1010, 480)">
  <rect width="140" height="130" rx="18" fill="#52796f" opacity="0.9" />
  <text x="70" y="60" text-anchor="middle" font-size="11.5" fill="#fff" font-weight="bold">STARLIGHT</text>
  <text x="70" y="77" text-anchor="middle" font-size="10" fill="#d8f3dc">Lapangan Terbuka</text>
</g>

<!-- JALUR PEJALAN KAKI UTAMA -->
<path d="M 595,675 L 595,275" fill="none" stroke="#d4a373" stroke-width="10" stroke-linecap="round" opacity="0.85" />
<path d="M 120,275 L 1080,275" fill="none" stroke="#d4a373" stroke-width="7" stroke-linecap="round" opacity="0.75" />
<text x="595" y="468" text-anchor="middle" font-size="9.5" fill="#7f5539" font-weight="bold" letter-spacing="1">JALUR UTAMA KEMAH</text>

<!-- AREA BASECAMP BAWAH & KEDATANGAN (y = 630..800 — TANPA KAVLING KEMAH) -->
<rect x="0" y="630" width="1200" height="170" fill="#e7e5e4" />
<line x1="0" y1="630" x2="1200" y2="630" stroke="#a8a29e" stroke-width="2" stroke-dasharray="6 4" />
<text x="600" y="650" text-anchor="middle" font-size="10.5" font-weight="bold" fill="#57534e" letter-spacing="2">
  ZONA KEDATANGAN BASECAMP &amp; FASILITAS UMUM (TANPA KAVLING KEMAH)
</text>

<!-- Kiri Bawah: Area Parkir -->
<g transform="translate(50, 668)">
  <rect width="380" height="106" rx="16" fill="#475569" />
  <text x="190" y="45" text-anchor="middle" font-size="15" fill="#f8fafc" font-weight="bold" letter-spacing="1.5">P &bull; PARKIR PENGUNJUNG</text>
  <text x="190" y="68" text-anchor="middle" font-size="11" fill="#cbd5e1">Area Mobil &amp; Motor &bull; Pos Keamanan 24 Jam</text>
</g>

<!-- Tengah Bawah: Gerbang Masuk Utama & Check-In QR -->
<g transform="translate(465, 662)">
  <rect width="260" height="116" rx="18" fill="#1B4332" stroke="#DDA15E" stroke-width="3" />
  <text x="130" y="38" text-anchor="middle" font-size="11" fill="#DDA15E" font-weight="bold" letter-spacing="1.5">&#9650; PINTU MASUK &#9650;</text>
  <text x="130" y="62" text-anchor="middle" font-size="15" fill="#fefae0" font-weight="bold">GERBANG UTAMA &amp; QR</text>
  <text x="130" y="83" text-anchor="middle" font-size="10.5" fill="#95d5b2">Pindai Tiket &amp; Sewa Alat</text>
</g>

<!-- Kanan Bawah 1: Kantin / Warung -->
<g transform="translate(755, 668)">
  <rect width="195" height="106" rx="16" fill="#9c5518" />
  <text x="97" y="46" text-anchor="middle" font-size="13.5" fill="#fefae0" font-weight="bold">KANTIN / WARUNG</text>
  <text x="97" y="67" text-anchor="middle" font-size="10.5" fill="#fde68a">Kopi, Makanan &amp; Kebutuhan</text>
</g>

<!-- Kanan Bawah 2: Toilet Umum & Musala -->
<g transform="translate(968, 668)">
  <rect width="182" height="106" rx="16" fill="#334155" />
  <text x="91" y="46" text-anchor="middle" font-size="13.5" fill="#f8fafc" font-weight="bold">TOILET</text>
  <text x="91" y="67" text-anchor="middle" font-size="10.5" fill="#cbd5e1">Kamar Mandi &amp; Musala</text>
</g>