import csv
from pathlib import Path
import shutil

HERE = Path(__file__).parent
SRC  = HERE / "dataset" / "Fruits by YOLO" / "Fruits by YOLO"
SPLITS = ["train", "valid", "test"]


def read_class_names(csv_path):
    with open(csv_path, newline="") as f:
        header = next(csv.reader(f, skipinitialspace=True))
    return header[1:]


def convert_split(split_dir):
    csv_path   = split_dir / "_classes.csv"
    images_dir = split_dir / "images"
    labels_dir = split_dir / "labels"
    images_dir.mkdir(exist_ok=True)
    labels_dir.mkdir(exist_ok=True)

    labelled = 0
    with open(csv_path, newline="") as f:
        reader = csv.reader(f, skipinitialspace=True)
        next(reader)
        for row in reader:
            if not row:
                continue
            filename = row[0]
            class_ids = [i for i, flag in enumerate(row[1:]) if flag.strip() == "1"]

            src_img = split_dir / filename
            if not src_img.exists():
                continue
            shutil.move(str(src_img), str(images_dir / filename))

            label_file = labels_dir / (Path(filename).stem + ".txt")
            with open(label_file, "w") as lf:
                for cid in class_ids:
                    lf.write(f"{cid} 0.5 0.5 1.0 1.0\n")
            labelled += 1
    return labelled


def main():
    if not SRC.exists():
        raise FileNotFoundError(f"Dataset not found at {SRC}. See README.md.")

    classes = read_class_names(SRC / "train" / "_classes.csv")
    print("Classes:", classes)

    for split in SPLITS:
        count = convert_split(SRC / split)
        print(f"  {split}: {count} images labelled")

    data_yaml = HERE / "data.yaml"
    data_yaml.write_text(
        f'path: "{SRC.as_posix()}"\n'
        f"train: train/images\n"
        f"val: valid/images\n"
        f"test: test/images\n\n"
        f"nc: {len(classes)}\n"
        f"names: {classes}\n"
    )
    print(f"Wrote {data_yaml}")


if __name__ == "__main__":
    main()
