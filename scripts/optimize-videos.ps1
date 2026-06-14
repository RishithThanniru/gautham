# optimize-videos.ps1 — Re-encode hero MP4s for web (strip audio, scale, H.264, faststart).
$ErrorActionPreference = "Stop"

$ThemeRoot = Split-Path -Parent $PSScriptRoot
$VideosDir = Join-Path $ThemeRoot "assets\videos"
$OriginalsDir = Join-Path $VideosDir "originals"
$Ffmpeg = Join-Path $PSScriptRoot "ffmpeg\ffmpeg.exe"

if (-not (Test-Path $Ffmpeg)) {
  $cmd = Get-Command ffmpeg -ErrorAction SilentlyContinue
  if ($cmd) { $Ffmpeg = $cmd.Source } else { throw "ffmpeg not found. Install FFmpeg or place ffmpeg.exe in scripts/ffmpeg/" }
}

$Expected = @(
  "atomberg-fan-hero-v3.mp4",
  "polycab-wires-hero.mp4",
  "luker-lighting-hero.mp4",
  "honeywell-switches-hero-v6.mp4",
  "honeywell-cable-management-hero.mp4",
  "showcase.mp4"
)

New-Item -ItemType Directory -Force -Path $OriginalsDir | Out-Null

$WorkTemp = Join-Path $env:TEMP "ge-video-optimize"
foreach ($drive in @("E:\", "D:\")) {
  if (Test-Path $drive) {
    $free = (Get-PSDrive ($drive.TrimEnd(':\'))).Free
    if ($free -gt 500MB) {
      $WorkTemp = Join-Path $drive "ge-video-optimize-temp"
      break
    }
  }
}
New-Item -ItemType Directory -Force -Path $WorkTemp | Out-Null

function Format-Size([long]$Bytes) {
  if ($Bytes -ge 1MB) { return "{0:N2} MB" -f ($Bytes / 1MB) }
  if ($Bytes -ge 1KB) { return "{0:N2} KB" -f ($Bytes / 1KB) }
  return "$Bytes B"
}

function Join-ProcessArguments([string[]]$Parts) {
  ($Parts | ForEach-Object {
    if ($_ -match '[\s''"]') { '"' + ($_ -replace '"', '\"') + '"' } else { $_ }
  }) -join ' '
}

$results = @()
$totalBefore = 0L
$totalAfter = 0L
$errors = @()

foreach ($name in $Expected) {
  $src = Join-Path $VideosDir $name
  if (-not (Test-Path $src)) {
    $errors += "Missing: $name"
    continue
  }

  $backup = Join-Path $OriginalsDir $name
  if (-not (Test-Path $backup)) {
    Copy-Item $src $backup -Force
  }

  $before = (Get-Item $backup).Length
  $totalBefore += $before

  $outTemp = Join-Path $WorkTemp ("opt-" + $name)
  if (Test-Path $outTemp) { Remove-Item $outTemp -Force }

  $ffmpegArgs = @(
    "-y", "-i", $backup,
    "-an",
    "-vf", "scale='min(1280,iw)':-2",
    "-c:v", "libx264",
    "-preset", "slow",
    "-crf", "20",
    "-movflags", "+faststart",
    "-pix_fmt", "yuv420p",
    $outTemp
  )

  Write-Host "`nEncoding $name ..."
  $errLog = Join-Path $WorkTemp ("ffmpeg-" + $name + ".log")
  $argLine = Join-ProcessArguments $ffmpegArgs
  $proc = Start-Process -FilePath $Ffmpeg -ArgumentList $argLine -Wait -PassThru -NoNewWindow -RedirectStandardError $errLog
  if ($proc.ExitCode -ne 0) {
    $tail = if (Test-Path $errLog) { (Get-Content $errLog -Tail 3) -join " " } else { "" }
    $errors += "ffmpeg failed: $name (exit $($proc.ExitCode)) $tail"
    continue
  }

  if (-not (Test-Path $outTemp)) {
    $errors += "ffmpeg produced no output: $name"
    continue
  }

  $after = (Get-Item $outTemp).Length
  Move-Item $outTemp $src -Force
  $totalAfter += $after

  $pct = if ($before -gt 0) { [math]::Round((1 - ($after / $before)) * 100, 1) } else { 0 }
  $results += [pscustomobject]@{
    File = $name
    BeforeBytes = $before
    AfterBytes = $after
    Before = Format-Size $before
    After = Format-Size $after
    SavingsPct = $pct
  }
  Write-Host ("  {0} -> {1} ({2}% smaller)" -f (Format-Size $before), (Format-Size $after), $pct)
}

Write-Host "`n========== Summary =========="
$results | Format-Table File, Before, After, SavingsPct -AutoSize
Write-Host ("Total before: {0}" -f (Format-Size $totalBefore))
Write-Host ("Total after:  {0}" -f (Format-Size $totalAfter))
if ($totalBefore -gt 0) {
  $totalPct = [math]::Round((1 - ($totalAfter / $totalBefore)) * 100, 1)
  Write-Host ("Savings:      {0}% ({1})" -f $totalPct, (Format-Size ($totalBefore - $totalAfter)))
}
if ($errors.Count) {
  Write-Host "`nErrors:"
  $errors | ForEach-Object { Write-Host "  - $_" }
  exit 1
}
