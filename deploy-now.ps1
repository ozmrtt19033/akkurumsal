# Yerelde çalıştır: Önce GitHub'a push, sonra sunucuda deploy.
# Kullanım: PowerShell'de   .\deploy-now.ps1
# SSH şifresi sorulursa sunucu şifreni yaz.

$ErrorActionPreference = "Stop"
$repoRoot = $PSScriptRoot

Write-Host ">>> 1. GitHub'a push..." -ForegroundColor Cyan
Set-Location $repoRoot
git add -A
$status = git status --short
if ($status) {
    git commit -m "Deploy: $(Get-Date -Format 'yyyy-MM-dd HH:mm')"
    git push origin main
} else {
    git push origin main 2>$null; if (-not $?) { Write-Host "Zaten guncel veya push yok." }
}

Write-Host ">>> 2. Sunucuda deploy (SSH sifresi sorulabilir)..." -ForegroundColor Cyan
ssh akkurumsal@185.126.217.130 "cd ~/akkurumsal && bash deploy.sh"

Write-Host ">>> Bitti." -ForegroundColor Green
