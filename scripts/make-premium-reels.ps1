$ErrorActionPreference = "Continue"
$ffmpeg = "C:\Users\ADMIN\AppData\Local\Microsoft\WinGet\Packages\Gyan.FFmpeg_Microsoft.Winget.Source_8wekyb3d8bbwe\ffmpeg-9.0-full_build\bin\ffmpeg.exe"
if (-not (Test-Path $ffmpeg)) {
  $ffmpeg = (Get-Command ffmpeg -ErrorAction SilentlyContinue).Source
}
if (-not $ffmpeg -or -not (Test-Path $ffmpeg)) { throw "ffmpeg not found" }

$img = "c:\xampp\htdocs\jagmohan\assets\images"
$out = "c:\xampp\htdocs\jagmohan\assets\videos"
New-Item -ItemType Directory -Force -Path $out | Out-Null

$clips = @(
  @{ in = "about-astrologer.jpg"; out = "reel-01-astrologer.mp4" },
  @{ in = "hero-astrology.jpg"; out = "reel-02-vedic-guidance.mp4" },
  @{ in = "kundli-analysis.jpg"; out = "reel-03-kundli.mp4" },
  @{ in = "marriage-matching.jpg"; out = "reel-04-kundli-milan.mp4" },
  @{ in = "career-guidance.jpg"; out = "reel-05-career.mp4" },
  @{ in = "wealth-guidance.jpg"; out = "reel-06-wealth.mp4" },
  @{ in = "vastu-consultation.jpg"; out = "reel-07-vastu.mp4" },
  @{ in = "gemstone-consultation.jpg"; out = "reel-08-gemstone.mp4" },
  @{ in = "muhurta-calendar.jpg"; out = "reel-09-muhurat.mp4" },
  @{ in = "astrology-consultation.jpg"; out = "reel-10-consultation.mp4" }
)

foreach ($c in $clips) {
  $src = Join-Path $img $c.in
  if (-not (Test-Path $src)) {
    Write-Host "Skip missing $($c.in)"
    continue
  }
  $dest = Join-Path $out $c.out
  Write-Host "Creating $($c.out) ..."
  $args = @(
    "-y", "-loop", "1", "-i", $src,
    "-vf", "scale=720:1280:force_original_aspect_ratio=increase,crop=720:1280,zoompan=z='min(zoom+0.001,1.1)':x='iw/2-(iw/zoom/2)':y='ih/2-(ih/zoom/2)':d=180:s=720x1280:fps=24,format=yuv420p",
    "-t", "7", "-r", "24",
    "-c:v", "libx264", "-preset", "ultrafast", "-crf", "26",
    "-pix_fmt", "yuv420p", "-an", $dest
  )
  & $ffmpeg @args 2>&1 | Out-Null
  if (Test-Path $dest) {
    Write-Host "OK $($c.out) bytes=$((Get-Item $dest).Length)"
  } else {
    Write-Host "FAIL $($c.out)"
  }
}

Write-Host "Done"
Get-ChildItem $out -Filter *.mp4 | Format-Table Name, Length
