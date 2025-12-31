#!/usr/bin/env python3
"""
Script para agregar css/global/header.css a todos los archivos PHP
"""
import re
import os

files_to_fix = [
    'detalle_bio.php',
    'detalle_cruzankh.php',
    'detalle_flores.php',
    'detalle_geometria.php',
    'detalle_reiki.php',
    'detalle_servicio.php',
    'detalle_taller.php',
    'detalle_tameana.php',
    'detalle_terapia.php',
    'talleres.php',
    'terapias.php',
    'tienda.php',
    'busqueda.php',
    'carrito.php',
    'checkout.php',
    'contacto.php',
    'confirmacion.php',
    'confirmacion_servicio.php',
    'pago_fallido.php',
    'pago_pendiente.php',
    'politica-privacidad.php',
    'terminos.php'
]

base_dir = r'C:\xampp\htdocs\FloresElnath'

for filename in files_to_fix:
    filepath = os.path.join(base_dir, filename)

    if not os.path.exists(filepath):
        print(f"❌ No existe: {filename}")
        continue

    with open(filepath, 'r', encoding='utf-8') as f:
        content = f.read()

    # Verificar si ya tiene header.css
    if 'css/global/header.css' in content:
        print(f"✅ Ya tiene header.css: {filename}")
        continue

    # Buscar la línea de bootstrap-icons y agregar header.css después
    pattern = r'(<link[^>]*bootstrap-icons[^>]*>)'

    if re.search(pattern, content):
        # Agregar después de bootstrap-icons
        new_content = re.sub(
            pattern,
            r'\1\n    <link rel="stylesheet" href="css/global/header.css">',
            content
        )

        with open(filepath, 'w', encoding='utf-8') as f:
            f.write(new_content)

        print(f"✅ Arreglado: {filename}")
    else:
        print(f"⚠️  No encontré bootstrap-icons en: {filename}")

print("\n✅ Proceso completado!")
