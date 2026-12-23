# Bukti Relasi: Buku dan Bab (Komposisi)

- **Komposisi**: `Bab` hanya lahir lewat `Buku::tambahBab(int $nomor, string $judulBab)`.
  Pemanggil tidak pernah membuat atau memasukkan objek `Bab` sendiri.
- **Konvensi, bukan paksaan bahasa**: PHP tidak punya nested class seperti Java
  (`Buku.Bab` dengan constructor `private`). Karena itu `Bab` ditandai `@internal`
  dan hanya dibuat dari `Buku`.
- **Imutabilitas**: `Bab` memakai properti `readonly`. `getBab()` mengembalikan
  array by-value (salinan larik), tetapi objek `Bab` di dalamnya tetap berbagi
  referensi. Karena `Bab` readonly, pemanggil tidak dapat mengubah isinya.
  Di Java setara dengan `List.copyOf(...)`.
- **Validasi**: `Buku` menolak jumlah eksemplar negatif (`InvalidArgumentException`)
  dan `kurangiStok()` menolak stok di bawah nol (`LogicException`).
