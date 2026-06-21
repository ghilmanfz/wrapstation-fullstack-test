# Wrapstation — Tes Teknis Full Stack Developer

Pengumpulan untuk posisi **Full Stack Developer (Junior)** di **PT WSGS Global Sentosa (Wrap Station)**.

Ketiga soal tes berada dalam satu repository ini, masing-masing pada folder terpisah yang jelas.

```
wrapstation-fullstack-test/
├── 01-ai-training/          # AI: deteksi objek buah YOLOv8 (training + inference)
├── 02-iot-embedded-camera/  # IoT: live preview webcam OpenCV + ambil foto
├── 03-codeigniter-cms/      # Web: CMS pembelian produk CodeIgniter 4 (CRUD)
└── README.md                # Anda di sini
```

---

## Sistem & Lingkungan

Seluruh tes dikembangkan dan dijalankan pada komputer berikut:

| Komponen     | Detail                                              |
|--------------|-----------------------------------------------------|
| **OS**       | Windows 11 Pro (build 26200)                        |
| **CPU**      | AMD Ryzen 7 5800H (8 core / 16 thread)              |
| **RAM**      | 16 GB                                               |
| **GPU**      | NVIDIA GeForce RTX 3060 Laptop, 6 GB (CUDA — dipakai untuk training YOLO) |
| **Python**   | 3.13                                                |
| **PHP**      | 8.4 (XAMPP)                                          |
| **MySQL**    | 9.1 (Laragon)                                        |
| **Composer** | 2.8                                                 |

> Lowongan menargetkan Linux sebagai OS harian. Pengerjaan di sini memakai Windows,
> tetapi kode ditulis lintas-platform: script kamera otomatis memilih backend V4L2
> di Linux, dan aplikasi web berjalan di OS apa pun dengan PHP 8.1+ dan MySQL.

---

## Tiga soal

### 1 · AI Training — Deteksi Buah (YOLOv8)
Model object-detection yang dilatih pada dataset Kaggle "Fruits by YOLO". Berisi
script training dan script inference yang membuka pop-up window menampilkan gambar
dengan anotasi bounding box dan label kelas buah.
→ **[01-ai-training/README.md](01-ai-training/README.md)**

### 2 · IoT & Embedded — Kontrol Kamera (OpenCV)
Program OpenCV satu file: preview webcam real-time dengan HUD on-screen, ambil foto
single dan burst (tahan tombol), serta resolusi / exposure / gain yang bisa diatur.
→ **[02-iot-embedded-camera/README.md](02-iot-embedded-camera/README.md)**

### 3 · CodeIgniter — CMS Pembelian Produk
CMS CodeIgniter 4 (tanpa autentikasi, sesuai ketentuan) yang mengelola Customer,
Produk, dan Pembelian dengan CRUD penuh. Sebuah pembelian mencatat transaksi dan
mengurangi stok produk secara atomic. Disertai migration **dan** dump `.sql`.
→ **[03-codeigniter-cms/README.md](03-codeigniter-cms/README.md)**

---

## Mulai cepat (per soal)

```bash
# 1) AI training
cd 01-ai-training
#   (siapkan environment Python + download dataset — lihat README folder)
python prepare_dataset.py  # ubah dataset -> label deteksi YOLO + data.yaml
python train.py            # menghasilkan weights/best.pt
python inference.py        # pop-up window berisi hasil deteksi

# 2) Kamera
cd 02-iot-embedded-camera
pip install -r requirements.txt
python camera.py       # tekan c=foto, tahan b=burst, q=keluar

# 3) CodeIgniter CMS
cd 03-codeigniter-cms
composer install
cp env .env            # lalu isi blok DB (lihat README folder)
php spark migrate && php spark db:seed DatabaseSeeder
php spark serve        # http://localhost:8080
```

README di tiap folder berisi instruksi lengkap dan rinci.
