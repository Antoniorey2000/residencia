from pathlib import Path
for path in [Path('api/config.php'), Path('api/docente_calificaciones.php'), Path('api/academic_helpers.php')]:
    data = path.read_bytes()
    print(f'FILE: {path}')
    print('BYTES:', data[:16])
    print('HEX:  ', ' '.join(f'{b:02x}' for b in data[:16]))
    print('STRING:', data[:16].decode('utf-8', errors='replace'))
    print('FIRST LINE:', data.split(b'\n',1)[0].decode('utf-8', errors='replace'))
    print()
