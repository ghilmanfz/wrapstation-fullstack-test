import os
from datetime import datetime

import cv2

try:
    import keyboard
    HAS_KEYBOARD = True
except Exception:
    HAS_KEYBOARD = False


CAMERA_INDEX = 0
FRAME_WIDTH  = 1280
FRAME_HEIGHT = 720
EXPOSURE     = -6
EXPOSURE_MIN = -13
EXPOSURE_MAX = 13
GAIN         = 1.0
GAIN_MIN     = 0.5
GAIN_MAX     = 4.0
OUTPUT_DIR   = "captures"

CAPTURE_KEY  = "c"
BURST_KEY    = "b"
WINDOW_NAME  = "Wrapstation Camera"


def open_camera():
    backend = cv2.CAP_DSHOW if os.name == "nt" else cv2.CAP_V4L2
    cap = cv2.VideoCapture(CAMERA_INDEX, backend)
    if not cap.isOpened():
        raise RuntimeError(f"Cannot open camera at index {CAMERA_INDEX}")

    cap.set(cv2.CAP_PROP_FRAME_WIDTH, FRAME_WIDTH)
    cap.set(cv2.CAP_PROP_FRAME_HEIGHT, FRAME_HEIGHT)
    cap.set(cv2.CAP_PROP_AUTO_EXPOSURE, 0.25)
    cap.set(cv2.CAP_PROP_EXPOSURE, EXPOSURE)
    return cap


def save_frame(frame, prefix="photo"):
    os.makedirs(OUTPUT_DIR, exist_ok=True)
    filename = f"{prefix}_{datetime.now():%Y%m%d_%H%M%S_%f}.jpg"
    path = os.path.join(OUTPUT_DIR, filename)
    cv2.imwrite(path, frame)
    return path


def draw_hud(frame, cap, exposure, gain, shots, bursting):
    width  = int(cap.get(cv2.CAP_PROP_FRAME_WIDTH))
    height = int(cap.get(cv2.CAP_PROP_FRAME_HEIGHT))
    info = [
        f"Resolution : {width}x{height}",
        f"Exposure   : {exposure}",
        f"Gain (ISO) : x{gain:.1f}",
        f"Captured   : {shots}",
    ]
    y = 26
    for text in info:
        _label(frame, text, (12, y))
        y += 26

    _label(frame, "[c]=photo  [b hold]=burst  [+/-]=exposure  ]/[=gain  [q]=quit",
           (12, height - 14), scale=0.5)

    if bursting:
        cv2.circle(frame, (width - 28, 28), 10, (0, 0, 255), -1)


def _label(frame, text, org, scale=0.6):
    cv2.putText(frame, text, org, cv2.FONT_HERSHEY_SIMPLEX, scale, (0, 0, 0), 3, cv2.LINE_AA)
    cv2.putText(frame, text, org, cv2.FONT_HERSHEY_SIMPLEX, scale, (0, 255, 0), 1, cv2.LINE_AA)


def main():
    global EXPOSURE, GAIN

    cap = open_camera()
    cv2.namedWindow(WINDOW_NAME, cv2.WINDOW_NORMAL)
    if not HAS_KEYBOARD:
        print("[note] 'keyboard' not installed -> burst disabled. Run: pip install keyboard")

    shots = 0
    print("Camera running. Focus the window and press 'q' or ESC to quit.")

    while True:
        ok, frame = cap.read()
        if not ok:
            print("Failed to read a frame from the camera.")
            break

        if GAIN != 1.0:
            frame = cv2.convertScaleAbs(frame, alpha=GAIN)
        clean = frame.copy()

        bursting = HAS_KEYBOARD and keyboard.is_pressed(BURST_KEY)
        if bursting:
            save_frame(clean, prefix="burst")
            shots += 1

        draw_hud(frame, cap, EXPOSURE, GAIN, shots, bursting)
        cv2.imshow(WINDOW_NAME, frame)

        key = cv2.waitKey(1) & 0xFF
        if key in (ord("q"), 27):
            break
        elif key in (ord(CAPTURE_KEY), ord(" ")):
            print("Saved", save_frame(clean, prefix="photo"))
            shots += 1
        elif key in (ord("+"), ord("=")):
            EXPOSURE = min(EXPOSURE + 1, EXPOSURE_MAX)
            cap.set(cv2.CAP_PROP_EXPOSURE, EXPOSURE)
        elif key in (ord("-"), ord("_")):
            EXPOSURE = max(EXPOSURE - 1, EXPOSURE_MIN)
            cap.set(cv2.CAP_PROP_EXPOSURE, EXPOSURE)
        elif key == ord("]"):
            GAIN = min(round(GAIN + 0.1, 1), GAIN_MAX)
        elif key == ord("["):
            GAIN = max(round(GAIN - 0.1, 1), GAIN_MIN)

        if cv2.getWindowProperty(WINDOW_NAME, cv2.WND_PROP_VISIBLE) < 1:
            break

    cap.release()
    cv2.destroyAllWindows()
    print(f"Done. {shots} image(s) saved to '{OUTPUT_DIR}/'.")


if __name__ == "__main__":
    main()
