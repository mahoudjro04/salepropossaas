# Script pour ajouter la clé SSH au serveur Dokku
# Usage: .\add-ssh-key.ps1

$serverIP = "78.138.58.173"
$publicKey = Get-Content ~/.ssh/id_ed25519.pub

Write-Host "=====================================" -ForegroundColor Cyan
Write-Host "   Ajout de la clé SSH à Dokku" -ForegroundColor Green
Write-Host "=====================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Serveur: $serverIP" -ForegroundColor Yellow
Write-Host "Clé publique: $publicKey" -ForegroundColor Gray
Write-Host ""

# Commande à exécuter sur le serveur
$command = "echo `"$publicKey`" | dokku ssh-keys:add admin"

Write-Host "Commande à exécuter sur le serveur:" -ForegroundColor Yellow
Write-Host $command -ForegroundColor White
Write-Host ""
Write-Host "Connectez-vous au serveur et exécutez cette commande:" -ForegroundColor Yellow
Write-Host "ssh root@$serverIP" -ForegroundColor White
Write-Host "$command" -ForegroundColor White
Write-Host ""
Write-Host "Ou copiez-collez cette commande complète:" -ForegroundColor Yellow
Write-Host "ssh root@$serverIP `"$command`"" -ForegroundColor White