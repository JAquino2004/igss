Nexo
-------
Nexo (2025)

License
-------
Licensed under the MIT License.

Instalar con imagen de Docker
-------------------------
Abrir la terminar en la ubicación donde está este proyecto y ejecutar:

$ docker-compose up -d (Windows, MacOS)
$ docker compose up -d (Linux)

Editar docker-composer.yml en la sección de volúmenes la ruta exacta de su carpeta del proyecto en su computadora.

Configurar con Docker de escritorio si fuera necesario
-------------------------
Volumen
/Users/greyes/Documents/nexo -> /var/www/html

Variable
APACHE_DOCUMENT_ROOT -> /var/www/html/public

Install composer
-------------------------
docker exec -it inventario-php-app-1 bash
$ composer install

cargar usuario admin

INSERT INTO usuarios (nombre, correo_electronico, contrasena, created_at, created_by_user_id)
VALUES ('admin', 'admin@yahoo.com', '$2y$10$QFhJvMiI.Zlv2xl6p6xY2e7YHQ8LlA9vYd5Ol9wHweQki71RJK3Em', NOW(), 1); (contrasena admin)

INSERT INTO usuarios_roles (id_usuario, id_rol)
VALUES (LAST_INSERT_ID(), 1);