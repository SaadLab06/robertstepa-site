# Génère la série de favicons + image Open Graph pour le thème robert-stepa.
# Rendu GDI+ (System.Drawing) : supersampling 1024px puis réduction bicubique.
Add-Type -AssemblyName System.Drawing

$ErrorActionPreference = 'Stop'
$out = "E:\saad\robert\wp-theme\robert-stepa\assets\images"

$navy    = [System.Drawing.Color]::FromArgb(0x12,0x2E,0x52)
$blue    = [System.Drawing.Color]::FromArgb(0x1D,0x4E,0x92)
$white   = [System.Drawing.Color]::White
$crimson = [System.Drawing.Color]::FromArgb(0xDC,0x14,0x3C)

function New-RoundedPath([single]$x, [single]$y, [single]$w, [single]$h, [single]$r) {
  $p = New-Object System.Drawing.Drawing2D.GraphicsPath
  $d = $r * 2
  $p.AddArc($x, $y, $d, $d, 180, 90)
  $p.AddArc($x + $w - $d, $y, $d, $d, 270, 90)
  $p.AddArc($x + $w - $d, $y + $h - $d, $d, $d, 0, 90)
  $p.AddArc($x, $y + $h - $d, $d, $d, 90, 90)
  $p.CloseFigure()
  return $p
}

# --- Icône maître 1024px -----------------------------------------------------
$S = 1024
$master = New-Object System.Drawing.Bitmap($S, $S)
$g = [System.Drawing.Graphics]::FromImage($master)
$g.SmoothingMode     = 'AntiAlias'
$g.TextRenderingHint = 'AntiAlias'
$g.PixelOffsetMode   = 'HighQuality'

# Fond navy arrondi
$bg = New-RoundedPath 0 0 $S $S ($S * 0.22)
$g.FillPath((New-Object System.Drawing.SolidBrush($navy)), $bg)

# Soulignement franco-polonais (barre arrondie insérée) : FR à gauche, PL à droite
$bx = $S * 0.18; $by = $S * 0.71; $bw = $S * 0.64; $bh = $S * 0.11
$barClip = New-RoundedPath $bx $by $bw $bh ($bh / 2)
$g.SetClip($barClip)
$seg = $bw / 6
$g.FillRectangle((New-Object System.Drawing.SolidBrush($blue)),    $bx,            $by, $seg, $bh)
$g.FillRectangle((New-Object System.Drawing.SolidBrush($white)),   ($bx + $seg),   $by, $seg, $bh)
$g.FillRectangle((New-Object System.Drawing.SolidBrush($crimson)), ($bx + $seg*2), $by, $seg, $bh)
$g.FillRectangle((New-Object System.Drawing.SolidBrush($white)),   ($bx + $bw/2), $by,            ($bw/2), ($bh/2))
$g.FillRectangle((New-Object System.Drawing.SolidBrush($crimson)), ($bx + $bw/2), ($by + $bh/2), ($bw/2), ($bh/2))
$g.ResetClip()

# Monogramme RS
$font = New-Object System.Drawing.Font('Arial', ($S * 0.36), [System.Drawing.FontStyle]::Bold, [System.Drawing.GraphicsUnit]::Pixel)
$fmt = New-Object System.Drawing.StringFormat
$fmt.Alignment = 'Center'; $fmt.LineAlignment = 'Center'
$g.DrawString('RS', $font, (New-Object System.Drawing.SolidBrush($white)), (New-Object System.Drawing.PointF(($S/2), ($S * 0.42))), $fmt)
$g.Dispose()

# --- Déclinaisons PNG ---------------------------------------------------------
$targets = @(
  @{ size = 16;  name = 'favicon-16.png' },
  @{ size = 32;  name = 'favicon-32.png' },
  @{ size = 48;  name = 'favicon-48.png' },
  @{ size = 180; name = 'apple-touch-icon.png' },
  @{ size = 192; name = 'icon-192.png' },
  @{ size = 512; name = 'icon-512.png' }
)
foreach ($t in $targets) {
  $bmp = New-Object System.Drawing.Bitmap($t.size, $t.size)
  $gg = [System.Drawing.Graphics]::FromImage($bmp)
  $gg.InterpolationMode = 'HighQualityBicubic'
  $gg.PixelOffsetMode = 'HighQuality'
  if ($t.name -eq 'apple-touch-icon.png') {
    # iOS arrondit lui-même : fond plein, sans coins transparents
    $gg.FillRectangle((New-Object System.Drawing.SolidBrush($navy)), 0, 0, $t.size, $t.size)
  }
  $gg.DrawImage($master, 0, 0, $t.size, $t.size)
  $gg.Dispose()
  $bmp.Save("$out\$($t.name)", [System.Drawing.Imaging.ImageFormat]::Png)
  $bmp.Dispose()
  Write-Output "OK $($t.name)"
}

# --- favicon.ico (16+32+48, entrées PNG) --------------------------------------
$entries = @(16, 32, 48) | ForEach-Object { @{ size = $_; data = [System.IO.File]::ReadAllBytes("$out\favicon-$_.png") } }
$headerLen = 6; $dirLen = 16
$offset = $headerLen + $dirLen * $entries.Count
$ms = New-Object System.IO.MemoryStream
$bw = New-Object System.IO.BinaryWriter($ms)
$bw.Write([uint16]0); $bw.Write([uint16]1); $bw.Write([uint16]$entries.Count)
foreach ($e in $entries) {
  $bw.Write([byte]$e.size); $bw.Write([byte]$e.size); $bw.Write([byte]0); $bw.Write([byte]0)
  $bw.Write([uint16]1); $bw.Write([uint16]32)
  $bw.Write([uint32]$e.data.Length); $bw.Write([uint32]$offset)
  $offset += $e.data.Length
}
foreach ($e in $entries) { $bw.Write($e.data) }
[System.IO.File]::WriteAllBytes("$out\favicon.ico", $ms.ToArray())
$bw.Dispose()
Write-Output "OK favicon.ico ($($entries.Count) tailles)"

# --- Image Open Graph 1200x630 -------------------------------------------------
$W = 1200; $H = 630
$og = New-Object System.Drawing.Bitmap($W, $H)
$g = [System.Drawing.Graphics]::FromImage($og)
$g.SmoothingMode = 'AntiAlias'; $g.TextRenderingHint = 'AntiAlias'
$g.FillRectangle((New-Object System.Drawing.SolidBrush($navy)), 0, 0, $W, $H)

# Liseré drapeaux en haut (comme le flag-ribbon du site)
$rh = 14
$g.FillRectangle((New-Object System.Drawing.SolidBrush($blue)),    0,   0, 200, $rh)
$g.FillRectangle((New-Object System.Drawing.SolidBrush($white)),   200, 0, 200, $rh)
$g.FillRectangle((New-Object System.Drawing.SolidBrush($crimson)), 400, 0, 200, $rh)
$g.FillRectangle((New-Object System.Drawing.SolidBrush($white)),   600, 0, 600, [int]($rh/2))
$g.FillRectangle((New-Object System.Drawing.SolidBrush($crimson)), 600, [int]($rh/2), 600, ($rh - [int]($rh/2)))

$fmt = New-Object System.Drawing.StringFormat
$fmt.Alignment = 'Center'; $fmt.LineAlignment = 'Center'

$fName = New-Object System.Drawing.Font('Arial', 92, [System.Drawing.FontStyle]::Bold, [System.Drawing.GraphicsUnit]::Pixel)
$g.DrawString('Robert Stepa', $fName, (New-Object System.Drawing.SolidBrush($white)), (New-Object System.Drawing.PointF(600, 268)), $fmt)

$fSub = New-Object System.Drawing.Font('Arial', 38, [System.Drawing.FontStyle]::Regular, [System.Drawing.GraphicsUnit]::Pixel)
$subBrush = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(0xB9,0xC7,0xDA))
$g.DrawString("Interprète & accompagnateur d'affaires franco-polonais", $fSub, $subBrush, (New-Object System.Drawing.PointF(600, 368)), $fmt)

$fUrl = New-Object System.Drawing.Font('Arial', 30, [System.Drawing.FontStyle]::Bold, [System.Drawing.GraphicsUnit]::Pixel)
$g.DrawString('robertstepa.fr', $fUrl, (New-Object System.Drawing.SolidBrush($crimson)), (New-Object System.Drawing.PointF(600, 470)), $fmt)
$g.Dispose()

# JPEG qualité 88
$enc = [System.Drawing.Imaging.ImageCodecInfo]::GetImageEncoders() | Where-Object { $_.MimeType -eq 'image/jpeg' }
$ep = New-Object System.Drawing.Imaging.EncoderParameters(1)
$ep.Param[0] = New-Object System.Drawing.Imaging.EncoderParameter([System.Drawing.Imaging.Encoder]::Quality, [long]88)
$og.Save("$out\og-image.jpg", $enc, $ep)
$og.Dispose()
$master.Dispose()
Write-Output "OK og-image.jpg"
