# PowerShell script to download PBX product images
# Run this script from the project root directory

$outputDir = "public\images\pbx-products"

# Create output directory if it doesn't exist
if (-not (Test-Path $outputDir)) {
    New-Item -ItemType Directory -Path $outputDir -Force
    Write-Host "Created directory: $outputDir" -ForegroundColor Green
}

# Define product image URLs
$images = @{
    "nec-sl2100.png"           = "https://www.nec-enterprise.com/PublicImages/SL2100-IP-Self-Labeling-Telephone-Front-View.png"
    "nec-sv9100.png"           = "https://www.nec-enterprise.com/PublicImages/SV9100-Communication-Server.png"
    "nec-dt900s-32lcgs.png"    = "https://www.nec-enterprise.com/PublicImages/DT900-32-Button-IP-Phone.png"
    "nec-dt900s-6dgs.png"      = "https://www.nec-enterprise.com/PublicImages/DT900-6-Button-IP-Phone.png"
    "nec-dt900s-32tcgs.png"    = "https://www.nec-enterprise.com/PublicImages/DT900-Touch-Screen-IP-Phone.png"
    "nec-dck-60-1.png"         = "https://www.nec-enterprise.com/PublicImages/DCK-60-Console.png"
    "grandstream-gxp2170.png"  = "https://www.grandstream.com/hubfs/Product_Images/GXP2170.png"
    "grandstream-gxp2130.png"  = "https://www.grandstream.com/hubfs/Product_Images/GXP2130.png"
    "grandstream-ucm6300a.png" = "https://www.grandstream.com/hubfs/Product_Images/UCM6300A.png"
    "grandstream-ucm6302a.png" = "https://www.grandstream.com/hubfs/Product_Images/UCM6302A.png"
}

Write-Host ""
Write-Host "Downloading PBX product images..." -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

$successCount = 0
$failCount = 0

foreach ($filename in $images.Keys) {
    $url = $images[$filename]
    $outputPath = Join-Path $outputDir $filename
    
    Write-Host "Downloading: $filename" -ForegroundColor Yellow
    Write-Host "From: $url" -ForegroundColor Gray
    
    try {
        Invoke-WebRequest -Uri $url -OutFile $outputPath -ErrorAction Stop
        Write-Host "Success: $filename" -ForegroundColor Green
        Write-Host ""
        $successCount++
    }
    catch {
        Write-Host "Failed: $filename" -ForegroundColor Red
        Write-Host "Error: $($_.Exception.Message)" -ForegroundColor Red
        Write-Host ""
        $failCount++
    }
}

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Download Summary:" -ForegroundColor Cyan
Write-Host "  Successful: $successCount" -ForegroundColor Green
Write-Host "  Failed: $failCount" -ForegroundColor Red
Write-Host "  Output Directory: $outputDir" -ForegroundColor Yellow
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

if ($failCount -gt 0) {
    Write-Host "Some downloads failed. You can manually download images by:" -ForegroundColor Yellow
    Write-Host "1. Search Google Images for each product model number" -ForegroundColor White
    Write-Host "2. Download high-quality product images" -ForegroundColor White
    Write-Host "3. Save them to: $outputDir" -ForegroundColor White
    Write-Host ""
}
