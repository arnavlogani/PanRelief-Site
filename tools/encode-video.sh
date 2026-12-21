#!/usr/bin/env bash
# Make the web versions of the hero video from the 1080p master.
#
#   tools/encode-video.sh <master.mp4>
#
# Writes to plugin/panrelief-widgets/assets/video/:
#   hero-720.mp4       1280x720, for landscape screens
#   hero-portrait.mp4  540x960 centre crop, for phones/portrait screens
#   hero-poster.jpg    the first frame, shown until the video plays
# Every file: H.264, no audio, keyframe every 2 s, index at the front (+faststart)
# so playback starts after the first few hundred KB instead of the whole file.
set -euo pipefail
SRC=${1:?master .mp4}
OUT="$(cd "$(dirname "$0")/.." && pwd)/plugin/panrelief-widgets/assets/video"
mkdir -p "$OUT"
COMMON=(-an -c:v libx264 -preset slow -profile:v high -pix_fmt yuv420p -g 60 -keyint_min 60 -sc_threshold 0 -movflags +faststart)

ffmpeg -y -loglevel error -i "$SRC" -vf "scale=1280:720:flags=lanczos" \
	"${COMMON[@]}" -crf 27 -maxrate 2200k -bufsize 4400k "$OUT/hero-720.mp4"

ffmpeg -y -loglevel error -i "$SRC" -vf "crop=ih*9/16:ih,scale=540:960:flags=lanczos" \
	"${COMMON[@]}" -crf 28 -maxrate 1300k -bufsize 2600k "$OUT/hero-portrait.mp4"

ffmpeg -y -loglevel error -i "$OUT/hero-720.mp4" -frames:v 1 -q:v 7 "$OUT/hero-poster.jpg"

ls -lh "$OUT"
