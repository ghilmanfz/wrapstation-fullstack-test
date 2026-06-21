# Soal 2 · IoT & Embedded — Kontrol Kamera (OpenCV)

Program satu file yang sederhana untuk membuka kamera (webcam), menampilkan
**window preview real-time**, dan mengambil foto. Parameter kamera utama juga
diekspos sebagai nilai konfigurasi yang bisa diatur secara live.

Memenuhi ketentuan soal:

| Ketentuan | Cara dipenuhi |
|---|---|
| Menggunakan OpenCV dan/atau V4L2 | OpenCV; otomatis memilih backend **V4L2** di Linux, **DirectShow** di Windows |
| Preview GUI live, real-time | Window OpenCV HighGUI dengan overlay HUD live |
| Key mapping untuk capture | `c` / `SPACE` mengambil foto |
| Parameter kamera *(opsional)* | Resolusi, exposure (shutter), gain (ISO) — config + tombol live |
| Burst capture *(opsional)* | Tahan `b` untuk capture terus-menerus; berhenti saat dilepas |

## Kebutuhan

- Python 3.9+
- Lihat `requirements.txt` (`opencv-python`, `keyboard`)

## Setup & jalankan

```bash
python -m venv .venv
# Windows:  .venv\Scripts\activate
# Linux:    source .venv/bin/activate
pip install -r requirements.txt

python camera.py
```

> Di **Linux**, library `keyboard` (hanya dipakai untuk burst tahan-tombol) butuh root,
> jadi jalankan dengan `sudo` bila ingin fitur burst di sana. Selebihnya tetap berjalan
> tanpa itu. Di **Windows** tidak perlu hak akses khusus.

## Kontrol

| Tombol | Aksi |
|-----|--------|
| `c` atau `SPACE` | Ambil satu foto |
| `b` (tahan) | Burst — menyimpan terus selama ditahan, berhenti saat dilepas |
| `+` / `-` | Exposure (shutter speed) naik / turun |
| `]` / `[` | Gain (ISO) naik / turun |
| `q` atau `ESC` | Keluar |

Foto disimpan ke `./captures/` sebagai file `.jpg` ber-timestamp.

## Konfigurasi

Semua parameter berupa konstanta biasa di bagian atas `camera.py`:

```python
CAMERA_INDEX = 0       # kamera mana (0 = webcam default)
FRAME_WIDTH  = 1280    # lebar resolusi
FRAME_HEIGHT = 720     # tinggi resolusi
EXPOSURE     = -6      # shutter speed (hardware; log2 detik di Windows DSHOW, -6 ≈ 1/64 s)
GAIN         = 1.0     # ISO sebagai digital gain (pengali kecerahan); 1.0 = tanpa perubahan
```

## Cara kerja

1. `open_camera()` membuka device dengan backend yang tepat dan menerapkan
   pengaturan resolusi / exposure / gain.
2. Loop utama mengambil tiap frame, menggambar HUD (pengaturan terkini + petunjuk
   tombol), dan menampilkannya dengan `cv2.imshow` untuk preview real-time.
3. `cv2.waitKey` memetakan tombol ke aksi (capture, keluar, ubah parameter).
4. Untuk burst, `keyboard.is_pressed("b")` dicek tiap frame — perilaku tahan-untuk-jepret
   sungguhan yang berhenti tepat saat tombol dilepas.

> **Catatan soal exposure / ISO.** *Exposure* adalah pengaturan hardware asli yang
> dikirim ke driver kamera — banyak webcam laptop mendukungnya (nilainya ter-update live
> di HUD). *Gain/ISO* diterapkan sebagai **digital gain** (pengali kecerahan via software),
> karena kebanyakan webcam **tidak** mengekspos kontrol gain hardware lewat OpenCV
> (terbaca `-1`). Ini menjaga tombol `]` / `[` tetap bekerja di kamera mana pun. Kedua
> nilai **dibatasi (clamp)** ke rentang wajar (konstanta di atas `camera.py`) supaya
> tombol yang ditahan tidak membuat preview menjadi putih atau hitam total.
>
> *Exposure* berubah dalam **"stop" kelipatan dua** (DSHOW mengukurnya sebagai log₂ detik)
> dan jenuh begitu mencapai waktu per-frame terlama sensor, jadi sifatnya kasar — gunakan
> **gain** untuk pengaturan kecerahan yang halus dan kontinu.
