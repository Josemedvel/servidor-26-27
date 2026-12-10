# Entorno de desarrollo PHP y MySQL

Desde esta carpeta, inicia los servicios con:

```sh
docker compose up -d --build
```

PHP con Apache sirve la raíz del repositorio en http://localhost:8080;
el puerto se puede cambiar con `PHP_PORT`. Los errores se muestran en pantalla,
por lo que esta configuración es exclusivamente para desarrollo. Las extensiones
incluyen PDO MySQL, mysqli, cURL, GD, intl, mbstring, ZIP, BCMath y OPcache.
Los archivos y directorios ocultos no son accesibles desde Apache.
Las carpetas sin archivo `index.php` o `index.html` muestran su contenido.
La raíz se monta directamente desde el repositorio: puedes editar los archivos
con tu usuario y los cambios se reflejan al guardar, sin reconstruir la imagen.

Desde PHP, conecta con MySQL usando el host `mysql` y el puerto `3306`;
`localhost:3307` es para conexiones desde el equipo anfitrión. Las credenciales
y el nombre de la base de datos se configuran mediante las variables de Compose.
phpMyAdmin está disponible por defecto en http://localhost:6060.
