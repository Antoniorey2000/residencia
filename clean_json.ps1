$path = 'temp_alumnos.json'
$s = Get-Content $path -Raw
$i = $s.IndexOf('{')
if ($i -gt 0) { $s = $s.Substring($i) }
Set-Content $path -Value $s -Encoding UTF8
Write-Output "cleaned"
Get-Content $path -Head 1
