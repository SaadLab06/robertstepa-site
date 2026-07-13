<#
  release.ps1 — Build + versioned packaging for the robert-stepa theme.
  RULE: never overwrite. Every build is preserved in releases/ with version + timestamp.

  Usage:
    pwsh release.ps1                # build current version, new timestamped zip
    pwsh release.ps1 -Bump patch    # 1.3.0 -> 1.3.1 before building
    pwsh release.ps1 -Bump minor    # 1.3.0 -> 1.4.0
    pwsh release.ps1 -Bump major    # 1.3.0 -> 2.0.0
#>
param([ValidateSet('','patch','minor','major')][string]$Bump = '')
$ErrorActionPreference = 'Stop'
$root     = Split-Path $MyInvocation.MyCommand.Path
$theme    = Join-Path $root 'robert-stepa'
$releases = Join-Path $root 'releases'
$style    = Join-Path $theme 'style.css'
$funcs    = Join-Path $theme 'functions.php'
$sevenzip = 'C:\Program Files\7-Zip\7z.exe'
$enc      = New-Object System.Text.UTF8Encoding($false)

if (-not (Test-Path $releases)) { New-Item -ItemType Directory $releases | Out-Null }

# --- read current version from style.css (source of truth) ---
$css = [System.IO.File]::ReadAllText($style, $enc)
$ver = [regex]::Match($css, '(?im)^\s*Version:\s*([0-9]+\.[0-9]+\.[0-9]+)').Groups[1].Value
if (-not $ver) { throw "Could not read Version: from style.css" }

# --- optional semver bump (writes back to style.css + functions.php) ---
if ($Bump) {
  $p = $ver.Split('.'); $maj=[int]$p[0]; $min=[int]$p[1]; $pat=[int]$p[2]
  switch ($Bump) {
    'major' { $maj++; $min=0; $pat=0 }
    'minor' { $min++; $pat=0 }
    'patch' { $pat++ }
  }
  $new = "$maj.$min.$pat"
  [System.IO.File]::WriteAllText($style, ([regex]::Replace($css,'(?im)^(\s*Version:\s*)[0-9]+\.[0-9]+\.[0-9]+',('${1}'+$new))), $enc)
  $fn = [System.IO.File]::ReadAllText($funcs, $enc)
  [System.IO.File]::WriteAllText($funcs, ([regex]::Replace($fn,"(ROBERT_STEPA_VERSION',\s*')[0-9]+\.[0-9]+\.[0-9]+",('${1}'+$new))), $enc)
  Write-Host "Version bumped: $ver -> $new"
  $ver = $new
}

# --- build templates from static source ---
Push-Location $root
& node build-theme.mjs
Pop-Location

# --- package: versioned + timestamped, NEVER overwrites ---
$stamp = Get-Date -Format 'yyyyMMdd-HHmm'
$out   = Join-Path $releases ("robert-stepa-v{0}_{1}.zip" -f $ver, $stamp)
if (Test-Path $out) { $out = Join-Path $releases ("robert-stepa-v{0}_{1}-{2}.zip" -f $ver, $stamp, (Get-Date -Format 'ss')) }
Push-Location $root
& $sevenzip a -tzip $out robert-stepa '-xr!.omc' -mx=9 | Out-Null
Pop-Location

$size = [math]::Round((Get-Item $out).Length/1MB, 2)
Write-Host ""
Write-Host "Released: $out  ($size MB)"
Write-Host "All releases:"
Get-ChildItem $releases -Filter *.zip | Sort-Object LastWriteTime | ForEach-Object { "  {0}  ({1} MB)" -f $_.Name, [math]::Round($_.Length/1MB,2) }