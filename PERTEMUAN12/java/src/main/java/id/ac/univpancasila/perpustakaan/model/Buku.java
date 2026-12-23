package id.ac.univpancasila.perpustakaan.model;

public final class Buku {

    private final String nomorInduk;
    private final String judul;
    private final String penulis;
    private int jumlahEksemplar;

    public Buku(String nomorInduk, String judul, String penulis, int jumlahEksemplar) {
        this.nomorInduk = wajibDiisi(nomorInduk, "Nomor induk");
        this.judul = wajibDiisi(judul, "Judul");
        this.penulis = wajibDiisi(penulis, "Penulis");
        if (jumlahEksemplar < 0) {
            throw new IllegalArgumentException("Jumlah eksemplar tidak boleh negatif.");
        }
        this.jumlahEksemplar = jumlahEksemplar;
    }

    public boolean tersedia() {
        return jumlahEksemplar > 0;
    }

    public void kurangiStok() {
        if (!tersedia()) {
            throw new IllegalStateException("Stok buku sudah habis.");
        }
        jumlahEksemplar--;
    }

    public void tambahStok() {
        jumlahEksemplar++;
    }

    public String getNomorInduk() {
        return nomorInduk;
    }

    public String getJudul() {
        return judul;
    }

    public String getPenulis() {
        return penulis;
    }

    public int getJumlahEksemplar() {
        return jumlahEksemplar;
    }

    private static String wajibDiisi(String nilai, String namaField) {
        if (nilai == null || nilai.isBlank()) {
            throw new IllegalArgumentException(namaField + " tidak boleh kosong.");
        }
        return nilai;
    }
}
