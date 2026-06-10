try {
  $g = Invoke-RestMethod -Uri 'http://127.0.0.1:8000/docente_calificaciones.php?accion=alumnos&usuario_id=3&materia_id=13' -Method Get
  $count = $g.data.Count
  Write-Output "COUNT: $count"
  $g.data | Select-Object -First 3 | ForEach-Object { Write-Output (ConvertTo-Json $_ -Compress) }
} catch {
  Write-Output "ERROR: $($_.Exception.Message)"
  if ($_.Exception.Response) {
    $sr = $_.Exception.Response.GetResponseStream()
    $reader = New-Object System.IO.StreamReader($sr)
    Write-Output $reader.ReadToEnd()
  }
}
