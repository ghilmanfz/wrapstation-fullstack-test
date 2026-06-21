import shutil
from pathlib import Path

from ultralytics import YOLO

HERE = Path(__file__).parent

DATA_YAML  = HERE / "data.yaml"

BASE_MODEL = "yolov8n.pt"
EPOCHS     = 30
IMG_SIZE   = 640
BATCH      = 8
DEVICE     = 0
WORKERS    = 2


def main():
    if not DATA_YAML.exists():
        raise FileNotFoundError(
            f"Dataset config not found: {DATA_YAML}\n"
            "Download the Kaggle dataset and extract it into ./dataset/ (see README.md)."
        )

    model = YOLO(BASE_MODEL)
    model.train(
        data=str(DATA_YAML),
        epochs=EPOCHS,
        imgsz=IMG_SIZE,
        batch=BATCH,
        device=DEVICE,
        workers=WORKERS,
        project=str(HERE / "runs"),
        name="fruits",
        exist_ok=True,
    )

    best = Path(model.trainer.best)
    dest = HERE / "weights" / "best.pt"
    dest.parent.mkdir(parents=True, exist_ok=True)
    shutil.copy(best, dest)
    print(f"\nTraining complete. Best weights copied to: {dest}")


if __name__ == "__main__":
    main()
