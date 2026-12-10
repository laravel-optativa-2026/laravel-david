# Tema 01: Instalacion con Docker

| | |
|---|---|
| **Fecha de inicio** | 09/11/2026 |
| **Fecha de fin** | 16/11/2026 |
| **Tiempo dedicado** | 1 horas |
| **Rama de Git** | `tema01` |

---

## 1. 🎯 Objetivo del tema

El objetivo de este tema es instalar Laravel 12 dentro del entorno Docker que habíamos preparado anteriormente.

Para ello utilizamos Composer, que permite descargar Laravel y todas sus dependencias.

También modificamos la configuración de Nginx para que apunte a la carpeta public de Laravel y podamos acceder correctamente al proyecto desde el navegador.

---

## 2. 🛠️ Desarrollo paso a paso

<!-- Un apartado por cada paso importante. Para cada uno:
     - Qué haces y POR QUÉ.
     - El comando o el código, en un bloque de código (nunca como captura).
     - Una captura solo si aporta algo visual (navegador, resultado, estructura...). -->


### 2.1 [Nombre del paso]

Primero entramos en la carpeta src/, que es donde vamos a instalar Laravel.

```bash
cd src
```
Si existe un archivo index.php de prueba de temas anteriores, lo eliminamos:

```bash
rm index.php
```
### 2.2 Acceder al contenedor PHP

Acceder al contenedor PHP

Para instalar Laravel utilizamos Composer desde dentro del contenedor PHP de Docker.

Ejecutamos desde la raíz del proyecto:
```bash
docker compose exec php bash
```
Este comando abre una terminal dentro del contenedor PHP y nos permite ejecutar comandos en el entorno Docker.

![Imagen de comando exec](img/tema01/captura.png)

### 2.3 Comprobar que Composer está instalado

Antes de instalar Laravel, comprobamos que Composer funciona correctamente:

```bash
composer --version
```

Este comando muestra la versión instalada de Composer.

Composer es una herramienta que permite gestionar las dependencias de PHP y crear proyectos como Laravel.


### 2.4 Instalar Laravel 12

Una vez dentro del contenedor, comprobamos que estamos en la carpeta de trabajo correcta:

```bash
pwd
```

La ruta debe ser:

`/var/www/html`

Si no estamos en esa ubicación, accedemos a ella:

```bash
cd /var/www/html
```

A continuación, instalamos Laravel 12 mediante Composer:

```bash
composer create-project laravel/laravel:^12.0 .
```

![Ejemplo del comando](img/tema01/captura2.png)

El punto final indica que Laravel debe instalarse en la carpeta actual.

Composer descarga Laravel y todas las dependencias necesarias para que el proyecto funcione.

Al finalizar, dentro de `src/` tendremos una estructura similar a esta:

```text
src/
├── app/
├── bootstrap/
├── config/
├── database/
├── public/
├── resources/
├── routes/
├── storage/
├── tests/
├── .env
├── artisan
└── composer.json
```

### 2.5 Configurar Nginx para Laravel

Una vez instalado Laravel, modificamos la configuración de Nginx para que pueda servir correctamente nuestra aplicación.

Abrimos el archivo `docker/nginx/default.conf`.

Primero cambiamos la directiva `root`.

**Antes:**

```nginx
root /var/www/html;
```

**Después:**

```nginx
root /var/www/html/public;
```

Esto es necesario porque Laravel utiliza la carpeta `public/` como punto de entrada de la aplicación.

También comprobamos que la configuración de las rutas y PHP sea la siguiente:

```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}

location ~ \.php$ {
    include fastcgi_params;
    fastcgi_pass php:9000;
    fastcgi_index index.php;
    fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
}
```

![Configuracion de rutas](img/tema01/captura2.png)

La directiva `try_files` permite que las rutas de Laravel funcionen correctamente.

Por otro lado, `fastcgi_pass` conecta Nginx con el contenedor PHP y `SCRIPT_FILENAME` indica dónde se encuentra el archivo PHP que debe ejecutarse.

Es importante realizar estos cambios para evitar errores 404 al acceder a la aplicación.

### 2.6 Reiniciar los servicios Docker

Después de modificar la configuración de Nginx, reiniciamos los servicios para aplicar los cambios.

Desde la raíz del proyecto ejecutamos:

```bash
docker compose down
```

Este comando detiene y elimina los contenedores actuales.

Después volvemos a iniciarlos:

```bash
docker compose up -d
```

El parámetro `-d` permite ejecutar los contenedores en segundo plano.


### 2.7 Comprobar que Laravel funciona

Por último, abrimos el navegador y accedemos a la siguiente dirección:

http://localhost:8080

Si todo está correctamente configurado, aparece la pantalla de bienvenida de Laravel con el mensaje `Let's get started`.

Esto significa que Laravel está instalado y que Nginx está sirviendo correctamente la aplicación.

---



## 3. 📋 Resumen de comandos utilizados

| Comando | Para qué sirve |
|---------|----------------|
| `cd src` | Accede a la carpeta donde instalaremos Laravel. |
| `rm index.php` | Elimina el archivo de prueba anterior. |
| `docker compose exec php bash` | Accede al contenedor PHP. |
| `composer --version` | Comprueba la versión de Composer. |
| `pwd` | Muestra la carpeta actual. |
| `cd /var/www/html` | Accede a la carpeta de trabajo dentro del contenedor. |
| `composer create-project laravel/laravel:^12.0 .` | Instala Laravel 12. |
| `docker compose down` | Detiene y elimina los contenedores. |
| `docker compose up -d` | Inicia los servicios Docker en segundo plano. |

---

## 4. 🐞 Problemas encontrados y soluciones

NADA

## 5. ✅ Resultado final

Al finalizar el tema conseguimos instalar Laravel 12 dentro de Docker y configurar Nginx para que funcione correctamente.

La aplicación queda accesible desde el navegador mediante:

http://localhost:8080

![Resultado final del tema](img/tema01/Captura4.png)

---

## 6. 💭 Conclusiones

- **Qué he aprendido:**  He aprendido a instalar Laravel utilizando Composer dentro de un contenedor Docker y a configurar Nginx para que pueda servir correctamente una aplicación Laravel.
- **Qué me ha costado más:**  Lo que más me ha costado ha sido configurar Nginx, especialmente entender por qué tenía que apuntar a la carpeta `public/` y modificar la directiva `SCRIPT_FILENAME`.
- **Qué haría diferente / dudas pendientes:** Intentaría comprender mejor la comunicación entre Nginx y PHP mediante FastCGI y aprender a solucionar errores de configuración por mi cuenta.
