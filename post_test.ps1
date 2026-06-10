$b = Get-Content 'body.json' -Raw
try {
  $r = Invoke-RestMethod -Uri 'http://127.0.0.1:8000/docente_calificaciones.php' -Method Post -Body $b -ContentType 'application/json'
  Write-Output (ConvertTo-Json $r -Compress)
} catch {
  Write-Output $_.Exception.Message
  if ($_.Exception.Response -ne $null) {
    $sr = $_.Exception.Response.GetResponseStream()
    $reader = New-Object System.IO.StreamReader($sr)
    Write-Output $reader.ReadToEnd()
  }
}
