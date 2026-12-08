<#
.SYNOPSIS
  Download reels from https://www.instagram.com/astrojagmohansapra/

.NOTES
  Instagram usually requires login cookies in 2025/2026.
  1. Install a browser extension that exports cookies as Netscape cookies.txt
     (or use yt-dlp's --cookies-from-browser chrome)
  2. Place cookies.txt in tools\cookies.txt  OR use --cookies-from-browser
  3. Run this script
#>

$ErrorActionPreference = "Continue"
$root = Split-Path $PSScriptRoot -Parent
$out = Join-Path $root "assets\videos"
$tools = Join-Path $root "tools"
New-Item -ItemType Directory -Force -Path $out, $tools | Out-Null

$yt = Join-Path $tools "yt-dlp-clean.exe"
if (-not (Test-Path $yt) -or (Get-Item $yt).Length -lt 10000000) {
  $yt = Join-Path $tools "yt-dlp.exe"
}

if (-not (Test-Path $yt)) {
  Write-Host "Downloading yt-dlp..."
  $yt = Join-Path $tools "yt-dlp-clean.exe"
  curl.exe -L -o $yt "https://github.com/yt-dlp/yt-dlp/releases/latest/download/yt-dlp.exe"
}

Write-Host "yt-dlp: $yt"
& $yt --version

$profile = "https://www.instagram.com/astrojagmohansapra/reels/"
$cookies = Join-Path $tools "cookies.txt"

$common = @(
  "-o", (Join-Path $out "ig-%(id)s.%(ext)s"),
  "--merge-output-format", "mp4",
  "--no-mtime",
  "--playlist-end", "20"
)

if (Test-Path $cookies) {
  Write-Host "Using cookies.txt"
  & $yt @common --cookies $cookies $profile
} else {
  Write-Host "Trying cookies-from-browser (Chrome)..."
  & $yt @common --cookies-from-browser chrome $profile
  if ($LASTEXITCODE -ne 0) {
    Write-Host ""
    Write-Host "Instagram blocked anonymous download."
    Write-Host "Fix: export Instagram cookies to tools\cookies.txt and re-run."
    Write-Host "Or manually save reels from the Instagram app into assets\videos\"
  }
}

Get-ChildItem $out -Filter "ig-*.mp4" | Format-Table Name, Length
