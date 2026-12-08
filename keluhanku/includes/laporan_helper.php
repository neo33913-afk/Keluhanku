<?php
// Fungsi bersama untuk laporan: filter, query, dan pembuat file xlsx.

// Baca dan validasi filter dari URL (GET)
function filter_laporan()
{
    $status_valid = ['Baru', 'Diproses', 'Selesai'];
    $status = $_GET['status'] ?? '';
    if (!in_array($status, $status_valid, true)) {
        $status = '';
    }

    $cek_tanggal = function ($t) {
        $d = DateTime::createFromFormat('Y-m-d', $t);
        return ($d && $d->format('Y-m-d') === $t) ? $t : '';
    };

    $dari   = $cek_tanggal($_GET['dari'] ?? '');
    $sampai = $cek_tanggal($_GET['sampai'] ?? '');
    if ($dari !== '' && $sampai !== '' && $dari > $sampai) {
        [$dari, $sampai] = [$sampai, $dari]; // tukar jika terbalik
    }

    return [
        'status'      => $status,
        'id_category' => (int)($_GET['id_category'] ?? 0),
        'dari'        => $dari,
        'sampai'      => $sampai,
    ];
}

// Query string filter untuk tautan cetak dan unduh
function query_filter($f)
{
    return http_build_query(array_filter($f, function ($v) { return $v !== '' && $v !== 0; }));
}

// Ambil data pengaduan sesuai filter (prepared statement)
function ambil_laporan($koneksi, $f)
{
    $stmt = mysqli_prepare($koneksi, "SELECT c.nomor_pengaduan, c.tanggal_pengaduan, c.judul, c.deskripsi, c.status, c.tanggapan,
            k.nama_kategori, u.nama AS nama_pelapor
        FROM complaints c
        JOIN categories k ON k.id_category = c.id_category
        JOIN users u ON u.id_user = c.id_user
        WHERE (? = '' OR c.status = ?)
          AND (? = 0 OR c.id_category = ?)
          AND (? = '' OR DATE(c.tanggal_pengaduan) >= ?)
          AND (? = '' OR DATE(c.tanggal_pengaduan) <= ?)
        ORDER BY c.tanggal_pengaduan DESC, c.id_complaint DESC");
    mysqli_stmt_bind_param($stmt, 'ssiissss',
        $f['status'], $f['status'], $f['id_category'], $f['id_category'],
        $f['dari'], $f['dari'], $f['sampai'], $f['sampai']);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}

// Teks ringkas filter untuk judul laporan
function teks_filter($koneksi, $f)
{
    $bagian = [];
    $bagian[] = 'Status: ' . ($f['status'] !== '' ? $f['status'] : 'Semua');

    if ($f['id_category'] > 0) {
        $stmt = mysqli_prepare($koneksi, "SELECT nama_kategori FROM categories WHERE id_category = ?");
        mysqli_stmt_bind_param($stmt, 'i', $f['id_category']);
        mysqli_stmt_execute($stmt);
        $k = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        $bagian[] = 'Kategori: ' . ($k['nama_kategori'] ?? '-');
    } else {
        $bagian[] = 'Kategori: Semua';
    }

    if ($f['dari'] !== '' || $f['sampai'] !== '') {
        $bagian[] = 'Periode: ' . ($f['dari'] !== '' ? date('d-m-Y', strtotime($f['dari'])) : 'awal')
                  . ' s/d ' . ($f['sampai'] !== '' ? date('d-m-Y', strtotime($f['sampai'])) : 'sekarang');
    } else {
        $bagian[] = 'Periode: Semua tanggal';
    }
    return implode(' | ', $bagian);
}

// Hitung jumlah per status dari hasil query
function hitung_status($data)
{
    $h = ['Baru' => 0, 'Diproses' => 0, 'Selesai' => 0];
    foreach ($data as $d) {
        $h[$d['status']]++;
    }
    return $h;
}

// ---------- Pembuat file XLSX sederhana (tanpa library) ----------
function xml_teks($s)
{
    $s = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', (string)$s); // buang karakter kontrol
    return htmlspecialchars($s, ENT_XML1 | ENT_QUOTES, 'UTF-8');
}

// $baris: array of array. Tiap sel: nilai teks, atau ['v' => teks, 's' => nomor gaya]
// Gaya: 0 biasa, 1 header, 2 judul besar, 3 teks panjang (bungkus baris)
function buat_xlsx($baris, $lebar_kolom, $nama_sheet = 'Laporan')
{
    $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><cols>';
    foreach ($lebar_kolom as $i => $w) {
        $xml .= '<col min="' . ($i + 1) . '" max="' . ($i + 1) . '" width="' . $w . '" customWidth="1"/>';
    }
    $xml .= '</cols><sheetData>';

    foreach ($baris as $r => $sel_baris) {
        $xml .= '<row r="' . ($r + 1) . '">';
        foreach ($sel_baris as $c => $sel) {
            $nilai = is_array($sel) ? $sel['v'] : $sel;
            $gaya  = is_array($sel) ? ($sel['s'] ?? 0) : 0;
            $ref   = chr(65 + $c) . ($r + 1);
            $xml  .= '<c r="' . $ref . '" s="' . $gaya . '" t="inlineStr"><is><t xml:space="preserve">'
                   . xml_teks($nilai) . '</t></is></c>';
        }
        $xml .= '</row>';
    }
    $xml .= '</sheetData></worksheet>';

    $styles = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
        . '<fonts count="3">'
        . '<font><sz val="11"/><name val="Calibri"/></font>'
        . '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
        . '<font><b/><sz val="14"/><name val="Calibri"/></font>'
        . '</fonts>'
        . '<fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill>'
        . '<fill><patternFill patternType="solid"><fgColor rgb="FF243B32"/></patternFill></fill></fills>'
        . '<borders count="2"><border><left/><right/><top/><bottom/><diagonal/></border>'
        . '<border><left style="thin"/><right style="thin"/><top style="thin"/><bottom style="thin"/><diagonal/></border></borders>'
        . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
        . '<cellXfs count="4">'
        . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
        . '<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"><alignment vertical="center"/></xf>'
        . '<xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1"/>'
        . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment vertical="top" wrapText="1"/></xf>'
        . '</cellXfs></styleSheet>';

    $tmp = tempnam(sys_get_temp_dir(), 'xlsx');
    $zip = new ZipArchive();
    $zip->open($tmp, ZipArchive::OVERWRITE);
    $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
        . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
        . '<Default Extension="xml" ContentType="application/xml"/>'
        . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
        . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
        . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
        . '</Types>');
    $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
        . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
        . '</Relationships>');
    $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
        . '<sheets><sheet name="' . xml_teks($nama_sheet) . '" sheetId="1" r:id="rId1"/></sheets></workbook>');
    $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
        . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
        . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
        . '</Relationships>');
    $zip->addFromString('xl/styles.xml', $styles);
    $zip->addFromString('xl/worksheets/sheet1.xml', $xml);
    $zip->close();

    return $tmp; // path file sementara, hapus setelah dikirim
}