$file = 'c:\xampp\htdocs\jobmatch\login.html'
$content = [System.IO.File]::ReadAllText($file)

# Change jobseeker button from submit to button with onclick
$content = $content.Replace(
    '<button type="submit" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> Create Job Seeker Account
                    </button>',
    '<button type="button" class="btn btn-primary" onclick="submitForm(''jobseeker'')">
                        <i class="fas fa-user-plus"></i> Create Job Seeker Account
                    </button>'
)

# Change employer button
$content = $content.Replace(
    '<button type="submit" class="btn btn-primary">
                        <i class="fas fa-building"></i> Create Employer Account
                    </button>',
    '<button type="button" class="btn btn-primary" onclick="submitForm(''employer'')">
                        <i class="fas fa-building"></i> Create Employer Account
                    </button>'
)

# Change admin button
$content = $content.Replace(
    '<button type="submit" class="btn btn-primary">
                        <i class="fas fa-user-shield"></i> Create Admin Account
                    </button>',
    '<button type="button" class="btn btn-primary" onclick="submitForm(''admin'')">
                        <i class="fas fa-user-shield"></i> Create Admin Account
                    </button>'
)

[System.IO.File]::WriteAllText($file, $content)
Write-Host "All submit buttons converted to onclick handlers"
