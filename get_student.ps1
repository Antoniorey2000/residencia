try {
  $g = Invoke-RestMethod -Uri 'http://127.0.0.1:8000/docente_calificaciones.php?accion=alumnos&usuario_id=3&materia_id=13' -Method Get
  $student = $g.data | Where-Object { $_.alumno_id -eq 2 }
  if ($student) {
    Write-Output (ConvertTo-Json $student -Compress)
  } else {
    Write-Output 'STUDENT NOT FOUND'
  }
} catch {
  Write-Output "ERROR: $($_.Exception.Message)"
  if ($_.Exception.Response) {
    $sr = $_.Exception.Response.GetResponseStream()
    $reader = New-Object System.IO.StreamReader($sr)
    Write-Output $reader.ReadToEnd()
  }
}
