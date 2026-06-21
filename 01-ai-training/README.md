# Soal 1 · AI Training — Deteksi Buah (YOLOv8)

Sistem object-detection yang mendeteksi dan mengklasifikasikan buah pada gambar,
dibangun dengan **Ultralytics YOLOv8** dan dilatih pada dataset Kaggle *Fruits by YOLO*.

Memenuhi ketentuan soal:

| Ketentuan | Cara dipenuhi |
|---|---|
| Menggunakan library YOLO | Ultralytics YOLOv8 |
| Path gambar ditentukan di dalam script (bukan dari terminal) | Konstanta `IMAGE_PATH` di `inference.py` |
| Script menampilkan pop-up window | Window preview `cv2.imshow` |
| Gambar tampil dengan kotak deteksi + label kelas | `results.plot()` menggambar kotak + nama buah |
| Deliverable: weights model `.pt` | `weights/best.pt` |
| Deliverable: script training | `train.py` |
| Deliverable: script inference | `inference.py` |

## Struktur folder

```
01-ai-training/
├── train.py            # melatih model -> weights/best.pt
├── inference.py        # menjalankan deteksi pada gambar dan menampilkan pop-up
├── prepare_dataset.py  # mengubah dataset ke format deteksi YOLO + menulis data.yaml
├── download_dataset.py # downloader Kaggle opsional (kagglehub)
├── data.yaml           # konfigurasi dataset (dihasilkan prepare_dataset.py)
├── requirements.txt
├── dataset/            # <-- ekstrak dataset Kaggle ke sini (tidak ikut commit)
├── samples/test.jpg    # gambar untuk dijalankan inference
└── weights/best.pt     # model hasil training (deliverable)
```

## 1. Setup environment

Training GPU butuh PyTorch build CUDA (diinstal lebih dulu, baru Ultralytics):

```bash
python -m venv .venv
# Windows:  .venv\Scripts\activate
# Linux:    source .venv/bin/activate

pip install torch torchvision --index-url https://download.pytorch.org/whl/cu124
pip install -r requirements.txt
```

> Tidak punya GPU? Lewati baris torch di atas (`pip install -r requirements.txt`
> akan menarik build CPU) dan set `DEVICE = "cpu"` di `train.py`. Training akan jauh lebih lambat.

## 2. Ambil & siapkan dataset

Download dari Kaggle (harus login) lalu ekstrak ke `./dataset/`:
<https://www.kaggle.com/datasets/kapturovalexander/fruits-by-yolo-fruits-detection>

> **Catatan soal format dataset.** Meski namanya begitu, ini sebenarnya export
> *image classification*: tiap split berisi gambar plus `_classes.csv` dengan label
> one-hot dan **tanpa bounding box**. Untuk melatih **detector**, `prepare_dataset.py`
> mengubah kelas tiap gambar menjadi label YOLO dengan satu kotak seukuran gambar
> penuh, menata file sebagai `images/` + `labels/`, lalu menulis `data.yaml`. Karena
> itu kotaknya seukuran gambar penuh (kasar) — kotak presisi butuh dataset yang
> beranotasi deteksi.

Jalankan converter satu kali:

```bash
python prepare_dataset.py
```

*(Opsional)* Sebagai ganti download manual, Anda bisa pakai `python download_dataset.py`
jika punya token Kaggle API terkonfigurasi (lalu tetap jalankan `prepare_dataset.py`).

## 3. Training

```bash
python train.py
```

Pengaturan utama ada di bagian atas `train.py` (`EPOCHS`, `BATCH`, `IMG_SIZE`, `DEVICE`).
Setelah selesai, checkpoint terbaik disalin ke **`weights/best.pt`**.

> Jika muncul error CUDA out-of-memory pada GPU 6 GB, turunkan `BATCH` ke `8`.

## 4. Jalankan inference (pop-up preview)

Set `IMAGE_PATH` di `inference.py` ke gambar yang diinginkan (sudah disediakan contoh), lalu:

```bash
python inference.py
```

Sebuah window muncul menampilkan gambar dengan bounding box dan label buah. Gambar
beranotasi juga disimpan ke `samples/result.jpg`. Tekan tombol apa saja untuk menutup.

## Cara kerja

- **Persiapan data:** `prepare_dataset.py` mengubah `_classes.csv` (klasifikasi)
  menjadi label deteksi YOLO (satu kotak seukuran gambar penuh per gambar) dan menulis `data.yaml`.
- **Transfer learning:** `train.py` mulai dari weights pretrained COCO (`yolov8n.pt`)
  lalu fine-tune pada dataset buah — jauh lebih cepat dan akurat daripada melatih dari nol.
- **`data.yaml`** memberi tahu YOLO lokasi gambar train/val dan nama kelas.
- **Inference:** `inference.py` memuat `best.pt`, menjalankan `model.predict()` pada
  gambar yang dikonfigurasi, dan `results.plot()` mengembalikan frame beranotasi yang
  ditampilkan dengan OpenCV.

Pada dataset ini model mencapai **mAP@50 ≈ 0.99** dalam ~30 epoch (tinggi, karena kotak
yang dihasilkan seukuran gambar penuh sehingga lokalisasi jadi trivial — nilai utamanya
ada pada klasifikasi 9 jenis buah).
