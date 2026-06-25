# Generates favicon PNGs and an ICO from assets/partner-inpp.png
# Requirements: ImageMagick (magick) recommended.

$src = "assets/partner-inpp.png"
if (-not (Test-Path $src)) {
    Write-Error "Source image $src not found. Place your logo at $src and re-run this script."
    exit 1
}

$sizes = @(16,32,48,64)
$magick = Get-Command magick -ErrorAction SilentlyContinue

if ($magick) {
    Write-Host "ImageMagick detected — creating PNG sizes and ICO..."
    foreach ($s in $sizes) {
        $out = "assets/favicon-$($s)x$($s).png"
        $sizeValue = "${s}x${s}"
        magick convert "$src" -resize $sizeValue "$out"
        Write-Host "Created $out"
    }
    $pngFiles = $sizes | ForEach-Object { "assets/favicon-$($_)x$($_).png" }
    magick convert $pngFiles assets/favicon.ico
    Write-Host "Created assets/favicon.ico"
    exit 0
}

Write-Host "ImageMagick not found — creating PNG sizes using .NET."
try {
    Add-Type -AssemblyName System.Drawing
    foreach ($s in $sizes) {
        $bmp = New-Object System.Drawing.Bitmap $s, $s
        $g = [System.Drawing.Graphics]::FromImage($bmp)
        $g.InterpolationMode = [System.Drawing.Drawing2D.InterpolationMode]::HighQualityBicubic
        $srcBmp = [System.Drawing.Bitmap]::FromFile((Resolve-Path $src))
        $g.DrawImage($srcBmp, 0, 0, $s, $s)
        $out = "assets/favicon-$($s)x$($s).png"
        $bmp.Save($out, [System.Drawing.Imaging.ImageFormat]::Png)
        $g.Dispose()
        $bmp.Dispose()
        $srcBmp.Dispose()
        Write-Host "Created $out"
    }
    $iconPath = "assets/favicon.ico"
    try {
        Add-Type -AssemblyName System.IO
        $pngFiles = $sizes | ForEach-Object { "assets/favicon-$($_)x$($_).png" }
        $stream = [System.IO.File]::Create($iconPath)
        $writer = New-Object System.IO.BinaryWriter($stream)

        # ICONDIR header
        $writer.Write([uint16]0)         # reserved
        $writer.Write([uint16]1)         # type (icon)
        $writer.Write([uint16]$pngFiles.Count)  # count

        $offset = 6 + (16 * $pngFiles.Count)
        $entries = @()

        foreach ($png in $pngFiles) {
            $data = [System.IO.File]::ReadAllBytes($png)
            $width = 0
            $height = 0
            if ($png -match 'favicon-256x256') {
                $width = 0
                $height = 0
            } elseif ($png -match 'favicon-([0-9]+)x') {
                $width = [int]$Matches[1]
                $height = [int]$Matches[1]
            }
            $entry = [PSCustomObject]@{
                Width = [byte]$width
                Height = [byte]$height
                ColorCount = 0
                Reserved = 0
                Planes = [uint16]1
                BitCount = [uint16]32
                BytesInRes = [uint32]$data.Length
                ImageOffset = [uint32]$offset
                Data = $data
            }
            $offset += $data.Length
            $entries += $entry
        }

        foreach ($entry in $entries) {
            $writer.Write([byte]$entry.Width)
            $writer.Write([byte]$entry.Height)
            $writer.Write([byte]$entry.ColorCount)
            $writer.Write([byte]$entry.Reserved)
            $writer.Write([uint16]$entry.Planes)
            $writer.Write([uint16]$entry.BitCount)
            $writer.Write([uint32]$entry.BytesInRes)
            $writer.Write([uint32]$entry.ImageOffset)
        }

        foreach ($entry in $entries) {
            $writer.Write($entry.Data)
        }

        $writer.Close()
        $stream.Close()
        Write-Host "Created $iconPath"
    } catch {
        Write-Error "Failed to create ICO: $_"
        Write-Host "The PNG files were created; please install ImageMagick for ICO support if needed."
    }
} catch {
    Write-Error "Failed to create PNGs using .NET: $_"
    Write-Host "Please install ImageMagick and rerun the script."
}
