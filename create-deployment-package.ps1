# Ansatel Modern - Docker Deployment Package Creator
# This script creates a clean zip file ready for Docker deployment

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Ansatel Modern - Deployment Package" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

$sourceDir = "C:\Users\dchat\Documents\ansatel\ansatel-modern"
$outputFile = "C:\Users\dchat\Documents\ansatel-modern-docker.zip"
$tempDir = "C:\Users\dchat\Documents\ansatel-modern-temp"

# Create temp directory
Write-Host "Creating temporary directory..." -ForegroundColor Yellow
if (Test-Path $tempDir) {
    Remove-Item -Path $tempDir -Recurse -Force
}
New-Item -ItemType Directory -Path $tempDir | Out-Null

# Copy files, excluding unnecessary folders
Write-Host "Copying project files..." -ForegroundColor Yellow
$excludeDirs = @('.next', 'node_modules', '.git', '.husky', 'playwright-report', 'test-results')

Get-ChildItem -Path $sourceDir | Where-Object {
    $_.Name -notin $excludeDirs
} | Copy-Item -Destination $tempDir -Recurse -Force

# Create zip file
Write-Host "Creating deployment package..." -ForegroundColor Yellow
if (Test-Path $outputFile) {
    Remove-Item -Path $outputFile -Force
}

Compress-Archive -Path "$tempDir\*" -DestinationPath $outputFile -CompressionLevel Optimal

# Cleanup
Write-Host "Cleaning up..." -ForegroundColor Yellow
Remove-Item -Path $tempDir -Recurse -Force

# Get file size
$fileSize = (Get-Item $outputFile).Length / 1MB

Write-Host ""
Write-Host "========================================" -ForegroundColor Green
Write-Host "✓ Package created successfully!" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Green
Write-Host ""
Write-Host "Location: $outputFile" -ForegroundColor Cyan
Write-Host "Size: $([math]::Round($fileSize, 2)) MB" -ForegroundColor Cyan
Write-Host ""
Write-Host "Next steps:" -ForegroundColor Yellow
Write-Host "1. Transfer this zip file to your Docker server" -ForegroundColor White
Write-Host "2. Unzip the file" -ForegroundColor White
Write-Host "3. Run: docker-compose up -d --build" -ForegroundColor White
Write-Host ""
Write-Host "The website will be available at: http://your-server:3000" -ForegroundColor Cyan
Write-Host ""
