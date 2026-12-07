# Agenda de Contactos Full Stack

Proyecto final de Programación Web. La agenda permite registrar usuarios, iniciar sesión, editar el perfil y administrar contactos con fotografía. La interfaz en Vue 3 usa Vue Router y Pinia. Consume por HTTP una API de PHP con PDO y MySQL o MariaDB.

| Integrante | Participación |
| --- | --- |
| Nucamendi Diaz Juan Manuel | Interfaz Vue y publicación inicial registrada en GitHub. |
| De los Santos Lopez Rubi Esmeralda | Participación pendiente de acreditar con commits propios. |
| Edson S. Jiménez Silvestre | Participación pendiente de acreditar con commits propios. |

| Componente | Ruta | Enlace |
| --- | --- | --- |
| Repositorio | Raíz | [GitHub](https://github.com/juanvesta123/agenda-contactos) |
| Interfaz | frontend/ | [GitHub Pages](https://juanvesta123.github.io/agenda-contactos/) |
| API | backend/api/ | [AlwaysData](https://agenda-contactos-jv.alwaysdata.net/api) |

## Instalación y publicación

1. Importa backend/database.sql en MySQL o MariaDB. Habilita PDO MySQL y la carga de archivos en PHP 7.4 o posterior.
2. Publica backend/api/ como /api del sitio PHP. Otorga permisos de escritura al proceso PHP en api/uploads/usuarios/ y api/uploads/contactos/. Conserva esas carpetas si la publicación ya tiene fotografías.
3. Establece DB_HOST, DB_PORT, DB_NAME, DB_USER y DB_PASSWORD en el entorno. Como alternativa, AGENDA_CONFIG_FILE apunta a un archivo PHP fuera de la raíz pública que devuelve un arreglo con host, port, name, user y password. PHP busca agenda-db.php en la carpeta superior a la raíz pública cuando no se indica la ruta. Establece API_PUBLIC_URL a la URL HTTPS que termina en /api cuando el servidor está detrás de un proxy.
4. En frontend/public/config.json, asigna a API_URL la URL del API. Desde frontend/, ejecuta pnpm install --frozen-lockfile y pnpm dev con Node 22.13 o posterior y pnpm 11.
5. Para Pages ejecuta pnpm build /agenda-contactos/ desde frontend/ y publica el contenido de frontend/dist/ en la raíz de gh-pages, incluyendo .nojekyll y 404.html.

## Interoperabilidad

Cambia únicamente API_URL en el archivo publicado config.json de la rama gh-pages y recarga cuando Pages termine de publicar. La interfaz lo lee mediante ./config.json en tiempo de ejecución. Inicia sesión con un usuario del servidor seleccionado. El token se guarda por URL de API.

| Método | Ruta relativa a /api | Cuerpo o parámetros |
| --- | --- | --- |
| POST | auth/registrar.php | FormData |
| POST | auth/login.php | JSON |
| GET | auth/perfil.php | Bearer |
| POST | auth/editar.php | FormData y Bearer |
| POST | auth/logout.php | JSON y Bearer |
| GET | contactos/listar.php | Bearer |
| GET | contactos/detalle.php?id=1 | ID por URL y Bearer |
| POST | contactos/crear.php | FormData con foto y Bearer |
| POST | contactos/actualizar.php | FormData con ID y Bearer |
| POST | contactos/eliminar.php | JSON con ID y Bearer |

El token vence después de 24 horas. Las consultas de contactos se acotan por usuario_id. Las fotografías JPG, PNG y WEBP admiten hasta 2 MB.
