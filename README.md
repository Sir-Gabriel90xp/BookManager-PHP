# BookManager — ITLA
Sistema individual de gestión de librería con PHP 8, POO, PDO y Bootstrap 5. Tiendas y títulos: listar, crear, editar, eliminar. Editoriales desde la base de datos. Búsqueda, validaciones, protección CSRF y consultas preparadas.

## Arquitectura
- config/database.php: conexión PDO.
- models/: clases Tienda y Titulo.
- views/: formularios y listados.
- includes/: componentes compartidos.
- api/index.php: entrada serverless Vercel.
- public/: recursos estáticos.

## Local
Importar el SQL entregado por el profesor en una base llamada dblibreria. Copiar config/config.example.php a config/local.php y completar los datos. Ejecutar PHP 8 con pdo_mysql y mbstring.

## Vercel
Runtime comunitario vercel-php. Configurar DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASSWORD como variables de entorno. DB_SSL_CA opcional. TiDB Cloud es compatible con el protocolo MySQL, requiere TLS y reglas de acceso apropiadas. La contraseña nunca se versiona. El sistema es una demostración académica pública: no almacenar información privada.
