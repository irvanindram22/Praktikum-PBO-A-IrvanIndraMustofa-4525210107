package id.ac.univpancasila.perpustakaan.service;

import id.ac.univpancasila.perpustakaan.exception.BatasPinjamTerlampauiException;
import id.ac.univpancasila.perpustakaan.exception.BukuSedangDipinjamException;
import id.ac.univpancasila.perpustakaan.exception.BukuTidakDitemukanException;
import org.junit.jupiter.api.Test;

import static org.junit.jupiter.api.Assertions.assertEquals;
import static org.junit.jupiter.api.Assertions.assertThrows;
import static org.junit.jupiter.api.Assertions.assertTrue;

class LibraryServiceTest {

    @Test
    void meminjamBukuMengurangiStok() {
        LibraryService service = new LibraryService();
        service.daftarkanAnggota("ANG-001");
        service.tambahBuku("978-1", "PBO", "Penulis", 1);

        assertTrue(service.pinjam("ANG-001", "978-1"));
        assertEquals(0, service.sisaEksemplar("978-1"));
    }

    @Test
    void bukuHabisTidakDapatDipinjam() {
        LibraryService service = new LibraryService();
        service.daftarkanAnggota("ANG-001");
        service.tambahBuku("978-1", "PBO", "Penulis", 1);
        service.pinjam("ANG-001", "978-1");

        assertThrows(BukuSedangDipinjamException.class,
                () -> service.pinjam("ANG-001", "978-1"));
    }

    @Test
    void anggotaTidakDapatMelebihiBatasPinjam() {
        LibraryService service = new LibraryService();
        service.daftarkanAnggota("ANG-001");
        for (int i = 1; i <= LibraryService.BATAS_PINJAM + 1; i++) {
            service.tambahBuku("978-" + i, "Buku " + i, "Penulis", 1);
        }
        for (int i = 1; i <= LibraryService.BATAS_PINJAM; i++) {
            service.pinjam("ANG-001", "978-" + i);
        }

        assertThrows(BatasPinjamTerlampauiException.class,
                () -> service.pinjam("ANG-001", "978-4"));
        assertEquals(1, service.sisaEksemplar("978-4"));
    }

    @Test
    void menambahBukuYangSamaMenambahStok() {
        LibraryService service = new LibraryService();
        service.tambahBuku("978-1", "PBO", "Penulis", 1);

        service.tambahBuku("978-1", "PBO", "Penulis", 2);

        assertEquals(3, service.sisaEksemplar("978-1"));
    }

    @Test
    void jumlahEksemplarNegatifDitolakWalauBukuSudahTerdaftar() {
        LibraryService service = new LibraryService();
        service.tambahBuku("978-1", "PBO", "Penulis", 1);

        assertThrows(IllegalArgumentException.class,
                () -> service.tambahBuku("978-1", "PBO", "Penulis", -1));
        assertEquals(1, service.sisaEksemplar("978-1"));
    }

    @Test
    void judulDariIdTidakTerdaftarMelemparException() {
        LibraryService service = new LibraryService();

        assertThrows(BukuTidakDitemukanException.class,
                () -> service.judulDari("ISBN-TIDAK-ADA"));
    }

    @Test
    void judulDariMengembalikanJudulBuku() {
        LibraryService service = new LibraryService();
        service.tambahBuku("978-1", "PBO", "Penulis", 1);

        assertEquals("PBO", service.judulDari("978-1"));
    }
}
