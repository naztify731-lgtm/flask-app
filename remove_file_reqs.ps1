$file = 'c:\xampp\htdocs\jobmatch\login.html'
$content = [System.IO.File]::ReadAllText($file)

# Remove profile photo requirement
$content = $content.Replace('                // Profile photo check
                if (!uploadedFiles.jobseeker.profile) {
                    showAlert(''registerAlert'', ''Please upload a profile photo'', ''error'');
                    isValid = false;
                }', '')

# Remove SSM certificate requirement
$content = $content.Replace('                // SSM certificate check
                if (!uploadedFiles.employer.ssm) {
                    showAlert(''registerAlert'', ''Please upload SSM certificate'', ''error'');
                    isValid = false;
                }', '')

[System.IO.File]::WriteAllText($file, $content)
Write-Host "File upload requirements removed - users can now submit without files"
