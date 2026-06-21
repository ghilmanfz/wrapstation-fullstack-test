from pathlib import Path

import cv2
from ultralytics import YOLO

HERE       = Path(__file__).parent
MODEL_PATH = HERE / "weights" / "best.pt"
IMAGE_PATH = HERE / "samples" / "test.jpg"
CONF       = 0.25


def main():
    if not MODEL_PATH.exists():
        raise FileNotFoundError(f"Model not found: {MODEL_PATH}\nTrain it first: python train.py")
    if not IMAGE_PATH.exists():
        raise FileNotFoundError(f"Image not found: {IMAGE_PATH}\nSet IMAGE_PATH in this script.")

    model   = YOLO(str(MODEL_PATH))
    results = model.predict(source=str(IMAGE_PATH), conf=CONF, verbose=False)

    annotated = results[0].plot()

    out_path = HERE / "samples" / "result.jpg"
    cv2.imwrite(str(out_path), annotated)
    print(f"Found {len(results[0].boxes)} object(s). Annotated image saved to {out_path}")

    cv2.namedWindow("Fruit Detection - Wrapstation", cv2.WINDOW_NORMAL)
    cv2.imshow("Fruit Detection - Wrapstation", annotated)
    print("Press any key on the image window to close.")
    cv2.waitKey(0)
    cv2.destroyAllWindows()


if __name__ == "__main__":
    main()
