import os
import shutil

def organizar_proyecto():
    # Obtiene la ruta donde se encuentra este mismo script
    base_dir = os.path.abspath(os.path.dirname(__file__))
    
    # 1. Crear las carpetas
    carpetas = ['docs', 'tests', 'database', 'assets']
    for carpeta in carpetas:
        os.makedirs(os.path.join(base_dir, carpeta), exist_ok=True)
        
    # Recorrer todos los elementos en la raíz
    for archivo in os.listdir(base_dir):
        ruta_archivo = os.path.join(base_dir, archivo)
        
        # Ignorar si es una carpeta
        if not os.path.isfile(ruta_archivo):
            continue
            
        # Ignorar este mismo script
        if archivo == os.path.basename(__file__):
            continue

        # 4. Mover el archivo SQL y renombrarlo
        if archivo == 'registro (1).sql':
            shutil.move(ruta_archivo, os.path.join(base_dir, 'database', 'schema.sql'))
            continue
            
        # 5. Mover los archivos .html a /assets
        # Lo verificamos antes que los prefijos test_/check_ para dar prioridad a que los de prueba HTML vayan a assets
        if archivo.endswith('.html'):
            shutil.move(ruta_archivo, os.path.join(base_dir, 'assets', archivo))
            continue
            
        # 3. Mover archivos que inicien con test_ o check_ a /tests
        if archivo.startswith('test_') or archivo.startswith('check_'):
            shutil.move(ruta_archivo, os.path.join(base_dir, 'tests', archivo))
            continue
            
        # 2. Mover archivos .md a /docs (exceptuando README.md)
        if archivo.endswith('.md') and archivo.lower() != 'readme.md':
            shutil.move(ruta_archivo, os.path.join(base_dir, 'docs', archivo))
            continue

if __name__ == '__main__':
    organizar_proyecto()
    print("¡Organización del repositorio completada con éxito!")
