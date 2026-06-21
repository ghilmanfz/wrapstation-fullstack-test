from pathlib import Path

import kagglehub

DATASET = "kapturovalexander/fruits-by-yolo-fruits-detection"


def main():
    path = kagglehub.dataset_download(DATASET)
    print("Dataset downloaded to local cache:")
    print("   ", path)
    print()
    print("Next: copy the extracted contents into:")
    print("   ", Path(__file__).parent / "dataset")
    print("so that ./dataset/data.yaml exists, then run:  python train.py")


if __name__ == "__main__":
    main()
