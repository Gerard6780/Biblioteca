================================================================================
SISTEMA DE GESTIÓN DE BIBLIOTECA
================================================================================

DESCRIPCIÓN
-----------
Sistema completo de gestión bibliotecaria desarrollado en PHP y MySQL que permite
administrar libros, categorías, usuarios y préstamos. Incluye autenticación con
roles diferenciados (bibliotecarios y lectores) y funcionalidades CRUD completas.

CARACTERÍSTICAS PRINCIPALES
---------------------------
✓ Sistema de autenticación con registro y login
✓ Roles de usuario (Bibliotecario y Lector)
✓ Gestión completa de libros (CRUD)
✓ Gestión de préstamos con control de stock
✓ Gestión de categorías
✓ Búsqueda y filtrado de libros
✓ Ordenación múltiple de resultados
✓ Control de préstamos retrasados
✓ Gestión centralizada de errores
✓ Header dinámico según sesión
✓ Interfaz moderna y responsiva

TECNOLOGÍAS UTILIZADAS
----------------------
- PHP 7.4+
- MySQL 5.7+ / MariaDB
- mysqli (Prepared Statements)
- HTML5 + CSS3
- JavaScript (opcional)

USUARIOS DE PRUEBA
------------------
1. BIBLIOTECARIO (Acceso completo)
   Email: admin@biblioteca.com
   Contraseña: Admin123
   
2. BIBLIOTECARIO (Acceso completo)
   Email: ana@email.com
   Contraseña: Ana123

3. LECTOR (Solo lectura)
   Email: juan@email.com
   Contraseña: Juan123
   
4. LECTOR (Solo lectura)
   Email: maria@email.com
   Contraseña: Maria123

FUNCIONALIDADES IMPLEMENTADAS
-----------------------------
[AUTENTICACIÓN]
✓ Registro de usuarios con validaciones
✓ Login con password_hash() y password_verify()
✓ Gestión de sesiones
✓ Logout con destrucción de sesión
✓ Control de acceso por roles

[CRUD DE LIBROS]
✓ Crear libros con validaciones
✓ Listar libros con búsqueda por título/autor/ISBN
✓ Filtrar por categoría
✓ Ordenar por título, autor, fecha, precio, stock
✓ Editar libros existentes
✓ Eliminar libros (con validación de préstamos activos)

[CRUD DE PRÉSTAMOS]
✓ Registrar préstamos (decrementa stock automáticamente)
✓ Listar préstamos con filtros por estado
✓ Filtrar por usuario (bibliotecarios)
✓ Ordenar por fecha, usuario, libro
✓ Marcar como devuelto (incrementa stock)
✓ Eliminar préstamos
✓ Detección automática de préstamos retrasados

[CRUD DE CATEGORÍAS]
✓ Crear categorías
✓ Listar con conteo de libros
✓ Editar categorías
✓ Eliminar (con validación de libros asociados)

[BÚSQUEDA Y ORDENACIÓN]
✓ Búsqueda de libros por múltiples campos
✓ Filtrado de préstamos por estado
✓ Ordenación personalizable en todas las listas

[SEGURIDAD]
✓ Prepared statements en todas las consultas
✓ Sanitización de entradas
✓ Validación de datos
✓ Control de sesiones
✓ Protección contra SQL Injection

[GESTIÓN DE ERRORES]
✓ Página centralizada de errores
✓ Mensajes específicos por tipo de error
✓ Validación de relaciones de base de datos

FUNCIONALIDADES EXTRA
---------------------
✓ Dashboard personalizado según rol
✓ Estadísticas en tiempo real
✓ Acciones rápidas contextuales
✓ Indicadores visuales de estado
✓ Transacciones para operaciones críticas
✓ Diseño responsivo y moderno
✓ Interfaz intuitiva con iconos
✓ Sistema de badges para estados
✓ Confirmaciones antes de eliminar

INSTRUCCIONES DE INSTALACIÓN
----------------------------
1. REQUISITOS PREVIOS
   - Servidor web Apache con PHP 7.4+
   - MySQL 5.7+ o MariaDB
   - phpMyAdmin (recomendado)

2. IMPORTAR BASE DE DATOS
   a) Abrir phpMyAdmin
   b) Ir a la pestaña "Importar"
   c) Seleccionar el archivo "database.sql"
   d) Hacer clic en "Continuar"
   e) Verificar que se crearon 4 tablas: usuarios, categorias, libros, prestamos

3. CONFIGURAR CONEXIÓN
   a) Abrir el archivo "config.php"
   b) Modificar las constantes si es necesario:
      - DB_HOST (por defecto: localhost)
      - DB_USER (por defecto: root)
      - DB_PASS (por defecto: vacío)
      - DB_NAME (por defecto: biblioteca)

4. COPIAR ARCHIVOS
   a) Copiar toda la carpeta "biblioteca" a la raíz del servidor web
      (Por ejemplo: /var/www/html/ o C:\xampp\htdocs\)
   
5. ACCEDER AL SISTEMA
   a) Abrir navegador web
   b) Ir a: http://localhost/biblioteca/
   c) Usar las credenciales de prueba listadas arriba

ESTRUCTURA DE ARCHIVOS
----------------------
/biblioteca
├── index.html              # Página de bienvenida
├── login.php              # Inicio de sesión
├── register.php           # Registro de usuarios
├── logout.php             # Cerrar sesión
├── acces.php              # Dashboard principal
├── header.php             # Header dinámico
├── error.php              # Gestión de errores
├── config.php             # Configuración de BD
├── database.sql           # Script de base de datos
├── README.txt             # Este archivo
├── css/
│   └── style.css          # Estilos CSS
├── crud/
│   ├── libros/
│   │   ├── create.php     # Crear libro
│   │   ├── read.php       # Listar libros
│   │   ├── update.php     # Editar libro
│   │   └── delete.php     # Eliminar libro
│   ├── prestamos/
│   │   ├── create.php     # Crear préstamo
│   │   ├── read.php       # Listar préstamos
│   │   ├── update.php     # Actualizar préstamo
│   │   └── delete.php     # Eliminar préstamo
│   └── categorias/
│       ├── create.php     # Crear categoría
│       ├── read.php       # Listar categorías
│       ├── update.php     # Editar categoría
│       └── delete.php     # Eliminar categoría

NOTAS IMPORTANTES
----------------
- Las contraseñas están hasheadas con password_hash() usando BCRYPT
- El sistema usa prepared statements para prevenir SQL Injection
- Los préstamos activos impiden eliminar libros
- Las categorías con libros no pueden eliminarse
- El stock se gestiona automáticamente con los préstamos
- Los préstamos se marcan automáticamente como retrasados

SOLUCIÓN DE PROBLEMAS
---------------------
1. Error de conexión a la base de datos
   → Verificar credenciales en config.php
   → Asegurar que MySQL esté corriendo

2. Error "tabla no existe"
   → Importar database.sql en phpMyAdmin
   → Verificar que la base de datos se llame "biblioteca"

3. Página en blanco
   → Activar display_errors en php.ini
   → Revisar logs de error de Apache

4. No puedo iniciar sesión
   → Verificar que los usuarios existan en la BD
   → Las contraseñas de prueba están en este README

CONTACTO Y SOPORTE
-----------------
Sistema desarrollado como proyecto final de PHP + MySQL
Versión: 1.0
Fecha: 2024

================================================================================
FIN DEL DOCUMENTO
================================================================================
