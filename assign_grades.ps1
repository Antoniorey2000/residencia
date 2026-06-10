$docenteId = 3
$materiaId = 13
# Cargar archivo de alumnos obtenido previamente
$json = Get-Content temp_alumnos.json -Raw | ConvertFrom-Json
$scores = @{1 = 8.0; 2 = 7.5; 3 = 9.0}

$results = @()
foreach ($a in $json.data) {
  $alumnoId = $a.alumno_id
  foreach ($pn in $scores.Keys) {
    $body = @{ usuario_id = $docenteId; materia_id = $materiaId; alumno_id = $alumnoId; parcial_numero = $pn; calificacion = $scores[$pn] } | ConvertTo-Json
    try {
      $respObj = Invoke-RestMethod -Uri "http://127.0.0.1:8000/docente_calificaciones.php" -Method Post -Body $body -ContentType 'application/json'
      $resp = (ConvertTo-Json $respObj -Compress)
    } catch {
      $resp = $_.Exception.Message
    }
    $results += @{alumno=$alumnoId; parcial=$pn; resp=$resp}
    Start-Sleep -Milliseconds 150
  }
}
# Mostrar resumen
$results | ForEach-Object { Write-Output "Alumno:$($_.alumno) Parcial:$($_.parcial) Resp:$($_.resp)" }
