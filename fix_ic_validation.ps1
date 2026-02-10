$content = [System.IO.File]::ReadAllText('c:\xampp\htdocs\jobmatch\login.html')
$content = $content -replace 'const icRegex = /\^\\\d\{6\}-\\\d\{2\}-\\\d\{4\}\$/;', 'const icRegex = /^\d{6}-\d{2}-\d{4}$|^\d{12}$/;'
$content = $content -replace 'Please enter a valid IC number \(format: 901231-01-1234\)', 'Please enter a valid IC number (format: 901231-01-1234 or 901231011234)'
[System.IO.File]::WriteAllText('c:\xampp\htdocs\jobmatch\login.html', $content)
Write-Host 'IC validation relaxed successfully'
