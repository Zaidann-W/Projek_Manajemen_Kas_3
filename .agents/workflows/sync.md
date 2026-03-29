---
description: Sync workspace files to XAMPP htdocs for local testing
---

# Sync to XAMPP htdocs

Run this command to copy all project files from the workspace to XAMPP htdocs:

// turbo-all

1. Sync all files:
```
Copy-Item "c:\m kas 3\assets\css\style.css" "C:\xampp\htdocs\m kas 3\assets\css\" -Force; Copy-Item "c:\m kas 3\assets\js\app.js" "C:\xampp\htdocs\m kas 3\assets\js\" -Force; Copy-Item "c:\m kas 3\includes\header.php" "C:\xampp\htdocs\m kas 3\includes\" -Force; Copy-Item "c:\m kas 3\includes\footer.php" "C:\xampp\htdocs\m kas 3\includes\" -Force; Copy-Item "c:\m kas 3\index.php" "C:\xampp\htdocs\m kas 3\" -Force; Copy-Item "c:\m kas 3\transaksi.php" "C:\xampp\htdocs\m kas 3\" -Force; Copy-Item "c:\m kas 3\riwayat.php" "C:\xampp\htdocs\m kas 3\" -Force; Copy-Item "c:\m kas 3\pengaturan.php" "C:\xampp\htdocs\m kas 3\" -Force; Copy-Item "c:\m kas 3\login.php" "C:\xampp\htdocs\m kas 3\" -Force; Copy-Item "c:\m kas 3\register.php" "C:\xampp\htdocs\m kas 3\" -Force; Copy-Item "c:\m kas 3\logout.php" "C:\xampp\htdocs\m kas 3\" -Force; Copy-Item "c:\m kas 3\config\auth.php" "C:\xampp\htdocs\m kas 3\config\" -Force; Copy-Item "c:\m kas 3\config\database.php" "C:\xampp\htdocs\m kas 3\config\" -Force; Write-Host "ALL SYNCED"
```
