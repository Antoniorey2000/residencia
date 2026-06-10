$body1 = '{"usuario_id":3,"materia_id":13,"alumno_id":2,"parcial_numero":2,"calificacion":7.0}'
$body2 = '{"usuario_id":3,"materia_id":13,"alumno_id":2,"parcial_numero":3,"calificacion":9.0}'
try {
  $r1 = Invoke-RestMethod -Uri 'http://127.0.0.1:8000/docente_calificaciones.php' -Method Post -Body $body1 -ContentType 'application/json'
  Write-Output "PARCIAL2: $(ConvertTo-Json $r1 -Compress)"
  $r2 = Invoke-RestMethod -Uri 'http://127.0.0.1:8000/docente_calificaciones.php' -Method Post -Body $body2 -ContentType 'application/json'
  Write-Output "PARCIAL3: $(ConvertTo-Json $r2 -Compress)"
  $g = Invoke-RestMethod -Uri 'http://127.0.0.1:8000/docente_calificaciones.php?accion=alumnos&usuario_id=3&materia_id=13' -Method Get
  $student = $g.data | Where-Object { $_.alumno_id -eq 2 }
  Write-Output "STUDENT: $(ConvertTo-Json $student -Compress)"
} catch {
  Write-Output "ERROR: $($_.Exception.Message)"
  if ($_.Exception.Response) {
      $sr = $_.Exception.Response.GetResponseStream()
      $reader = New-Object System.IO.StreamReader($sr)
      Write-Output $reader.ReadToEnd()
  }
}
