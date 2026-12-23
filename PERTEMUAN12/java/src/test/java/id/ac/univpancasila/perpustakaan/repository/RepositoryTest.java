package id.ac.univpancasila.perpustakaan.repository;

import static org.junit.jupiter.api.Assertions.assertEquals;
import static org.junit.jupiter.api.Assertions.assertThrows;
import static org.junit.jupiter.api.Assertions.assertTrue;

import id.ac.univpancasila.perpustakaan.model.Buku;
import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.DisplayName;
import org.junit.jupiter.api.Test;

class RepositoryTest {

    private InMemoryBookRepository repo;

    @BeforeEach
    void siapkan() {
        repo = new InMemoryBookRepository();
    }

    @Test
    @DisplayName("Buku yang disimpan dapat ditemukan kembali")
    void simpanLaluTemukan() {
        repo.simpan(new Buku("978-1", "PBO", "Penulis", 2));
        assertEquals("PBO", repo.cariByIsbn("978-1").orElseThrow().getJudul());
    }

    @Test
    @DisplayName("Mencari ISBN yang tidak ada mengembalikan Optional kosong")
    void cariYangTidakAda() {
        assertTrue(repo.cariByIsbn("tidak-ada").isEmpty());
    }

    @Test
    @DisplayName("Repository baru berisi nol buku")
    void repositoryKosong() {
        assertTrue(repo.cariSemua().isEmpty());
    }

    @Test
    @DisplayName("Daftar hasil pencarian tidak dapat diubah dari luar")
    void koleksiTidakBocor() {
        repo.simpan(new Buku("978-1", "PBO", "Penulis", 2));
        assertThrows(UnsupportedOperationException.class,
                () -> repo.cariSemua().add(new Buku("978-2", "Java", "Penulis", 1)));
    }

    @Test
    @DisplayName("ISBN yang sama mengganti buku yang tersimpan")
    void kunciSamaMenimpaItem() {
        repo.simpan(new Buku("978-1", "Judul Lama", "Penulis", 1));
        repo.simpan(new Buku("978-1", "Judul Baru", "Penulis", 2));
        assertEquals(1, repo.cariSemua().size());
        assertEquals("Judul Baru", repo.cariByIsbn("978-1").orElseThrow().getJudul());
    }

    @Test
    @DisplayName("Buku null ditolak")
    void validasiInput() {
        assertThrows(IllegalArgumentException.class, () -> repo.simpan(null));
    }
}
