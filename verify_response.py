import urllib.request
import json
url = 'http://127.0.0.1:8000/docente_calificaciones.php?accion=alumnos&usuario_id=3&materia_id=13'
with urllib.request.urlopen(url) as r:
    data = json.loads(r.read().decode('utf-8'))
print('success=', data.get('success'))
print('count=', len(data.get('data', [])))
print(json.dumps(data['data'][0], ensure_ascii=False))
