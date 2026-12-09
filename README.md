# TP10DPBO2526C2
SonicShelf adalah aplikasi katalog musik indie untuk mengelola musisi, genre, album, dan lagu. Dibangun menggunakan PHP Native dengan arsitektur Model–View–ViewModel (MVVM).

## Fitur
CRUD musisi, genre, album, dan lagu. Album terhubung ke musisi; lagu terhubung ke album dan genre.

## Arsitektur MVVM
- `project/Models/CatalogModel.php`: struktur data dan query database.
- `project/ViewModels/CatalogViewModel.php`: mediator Model–View, membaca template dengan `file_get_contents()`, mengikat placeholder memakai `str_replace()`, dan melakukan sanitasi `htmlspecialchars()`.
- `project/Views/*.html`: template HTML murni tanpa kode PHP, menggunakan placeholder `{{...}}`.
- `project/index.php`: entry point/router dan pemroses request.
- `project/config/`: konfigurasi koneksi PDO.

## Relasi
1. `artists (1) -> (N) albums` melalui `albums.artist_id`.
2. `albums (1) -> (N) songs` melalui `songs.album_id`.
3. `genres (1) -> (N) songs` melalui `songs.genre_id`.
