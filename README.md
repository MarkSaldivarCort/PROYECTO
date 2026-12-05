# Sistema de Monitoreo y Prevención de Fuga de Información (DLP) para Recursos Humanos

## Descripción del proyecto

Sistema web desarrollado con Laravel para la administración de información del área de Recursos Humanos y el monitoreo de posibles incidentes relacionados con la fuga de información (Data Loss Prevention, DLP).

El sistema integra Suricata como motor de detección de intrusiones (IDS) para supervisar el tráfico HTTP relacionado con las operaciones de Recursos Humanos. Las alertas generadas se procesan y almacenan en una base de datos MySQL para su consulta y análisis desde un panel web.

La aplicación incorpora mecanismos de control de acceso, administración de usuarios, registro de actividades HTTP, auditoría de exportaciones y restricciones preventivas ante comportamientos que puedan representar un riesgo para la información.

## Características principales

- Autenticación y verificación de correo electrónico.
- Administración de usuarios y asignación de roles.
- Gestión de empleados y consulta de información.
- Registro de actividades HTTP relacionadas con los empleados.
- Exportación de información de empleados a archivos CSV.
- Registro y auditoría de exportaciones.
- Restricciones de acceso según el rol del usuario.
- Restricciones de horario para determinadas operaciones.
- Bloqueo preventivo de usuarios ante un número excesivo de exportaciones.
- Integración con Suricata para la detección de eventos relacionados con DLP.
- Importación automática de alertas desde el archivo `eve.json`.
- Panel de monitoreo de alertas Suricata.
- Registro de eventos para facilitar el análisis de incidentes.

## Tecnologías utilizadas

| Tecnología | Función |
|---|---|
| Laravel 12 | Framework de desarrollo web |
| PHP 8.3 | Lenguaje de programación |
| MySQL 8 | Sistema gestor de base de datos |
| Docker | Contenedorización de servicios |
| Docker Compose | Administración de contenedores |
| Suricata 7 | Motor de detección de intrusiones |
| Apache | Servidor web |
| Bootstrap 5.3 | Diseño de interfaces |
| phpMyAdmin | Administración visual de MySQL |

## Arquitectura del sistema

El sistema está compuesto por los siguientes elementos:

1. **Aplicación Laravel:** administra los usuarios, empleados, permisos, exportaciones y registros de actividad.
2. **Base de datos MySQL:** almacena la información de empleados, usuarios, auditorías y alertas.
3. **Suricata:** inspecciona el tráfico de red y genera eventos de seguridad.
4. **Importador de alertas:** procesa periódicamente el archivo `eve.json` y registra los eventos relevantes en MySQL.
5. **Scheduler de Laravel:** ejecuta automáticamente las tareas programadas.
6. **phpMyAdmin:** permite administrar la base de datos mediante una interfaz web.

### Funcionamiento de Suricata

Suricata se ejecuta directamente en el sistema operativo anfitrión y trabaja en **modo IDS (Intrusion Detection System)**.

En este modo, Suricata analiza el tráfico de red y genera alertas cuando detecta coincidencias con las reglas configuradas. No realiza el bloqueo de paquetes de red.

Las reglas locales del proyecto se encuentran en:

```text
suricata/local.rules
```

La aplicación Laravel complementa la detección mediante controles preventivos, como las restricciones de exportación y los bloqueos de usuarios.

## Requisitos previos

Para desplegar el proyecto en una nueva máquina virtual se requiere:

- Ubuntu Server 22.04 o superior.
- Git.
- Docker Engine.
- Docker Compose Plugin.
- Suricata 7.x.
- Acceso mediante una cuenta con permisos `sudo`.
- Conectividad de red para instalar dependencias y descargar imágenes.

Se recomienda disponer de al menos 4 GB de RAM para el entorno de pruebas.

## Instalación y despliegue

### 1. Clonar el repositorio

```bash
git clone https://github.com/MarkSaldivarCort/PROYECTO.git
cd PROYECTO
```

### 2. Configurar las variables de entorno

Crear el archivo `.env` a partir de la plantilla:

```bash
cp .env.example .env
```

Editar las variables:

```bash
nano .env
```

Configurar como mínimo:

```env
APP_NAME="Proyecto RRHH DLP"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=http://IP_DEL_SERVIDOR

APP_TIMEZONE=America/Mexico_City
APP_LOCALE=es

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=proyecto
DB_USERNAME=Laravel
DB_PASSWORD=CONTRASEÑA_MYSQL

MYSQL_ROOT_PASSWORD=CONTRASEÑA_ROOT

SURICATA_LOG_PATH=/var/log/suricata
```

Las contraseñas deben ser reemplazadas por valores seguros. No se deben compartir ni subir al repositorio.

### 3. Configurar la clave de Laravel

Construir la imagen de la aplicación:

```bash
sudo docker compose -p proyecto --env-file .env -f docker/docker-compose.yml build laravel
```

Generar una clave:

```bash
sudo docker compose -p proyecto --env-file .env -f docker/docker-compose.yml run --rm --no-deps laravel php artisan key:generate --show
```

Copiar el valor generado y colocarlo en la variable `APP_KEY` del archivo `.env`.

Ejemplo:

```env
APP_KEY=base64:CLAVE_GENERADA
```

### 4. Instalar y configurar Suricata

Instalar Suricata en Ubuntu:

```bash
sudo apt update
sudo apt install suricata -y
```

Consultar las interfaces de red disponibles:

```bash
ip -br link
```

Identificar la interfaz que se utilizará para monitorear el tráfico.

Copiar las reglas locales del proyecto:

```bash
sudo cp suricata/local.rules /etc/suricata/rules/local.rules
```

Verificar que el archivo de configuración de Suricata incluya las reglas locales:

```yaml
rule-files:
  - suricata.rules
  - /etc/suricata/rules/local.rules
```

También se debe comprobar que la configuración de EVE JSON tenga habilitada la salida de alertas.

El archivo principal de configuración se encuentra en:

```text
/etc/suricata/suricata.yaml
```

Configurar la interfaz de red correspondiente al entorno de despliegue.

Validar la configuración:

```bash
sudo suricata -T -c /etc/suricata/suricata.yaml
```

Si la validación es correcta, reiniciar el servicio:

```bash
sudo systemctl enable suricata
sudo systemctl restart suricata
sudo systemctl status suricata
```

Verificar que se esté generando el archivo de eventos:

```bash
sudo ls -lh /var/log/suricata/eve.json
```

El archivo debe ser accesible en modo lectura desde los contenedores de Laravel y Scheduler. La configuración de Docker Compose utiliza un montaje de solo lectura para este directorio.

### 5. Construir e iniciar los contenedores

Desde la raíz del proyecto ejecutar:

```bash
sudo docker compose -p proyecto --env-file .env -f docker/docker-compose.yml build
```

Iniciar los servicios:

```bash
sudo docker compose -p proyecto --env-file .env -f docker/docker-compose.yml up -d
```

Consultar el estado:

```bash
sudo docker compose -p proyecto --env-file .env -f docker/docker-compose.yml ps
```

Los servicios principales son:

- `laravel`: aplicación web.
- `scheduler`: ejecución de tareas programadas.
- `mysql`: base de datos.
- `phpmyadmin`: administración de MySQL, disponible mediante el perfil `tools`.

### 6. Ejecutar las migraciones

Crear las tablas necesarias:

```bash
sudo docker compose -p proyecto --env-file .env -f docker/docker-compose.yml exec laravel php artisan migrate --force
```

Crear el enlace simbólico de almacenamiento, si todavía no existe:

```bash
sudo docker compose -p proyecto --env-file .env -f docker/docker-compose.yml exec laravel php artisan storage:link
```

Limpiar las cachés de configuración y aplicación:

```bash
sudo docker compose -p proyecto --env-file .env -f docker/docker-compose.yml exec laravel php artisan optimize:clear
```

### 7. Configurar el primer administrador

El registro inicial utiliza el rol predeterminado definido por la aplicación.

Para asignar el rol de administrador a una cuenta previamente registrada, ejecutar:

```bash
sudo docker compose -p proyecto --env-file .env -f docker/docker-compose.yml exec laravel php artisan tinker
```

Dentro de Tinker:

```php
$usuario = App\Models\Usuarios::where('email', 'CORREO_DEL_USUARIO')->firstOrFail();

$usuario->tipo_usuario = 'admin';

$usuario->save();
```

Salir de Tinker:

```php
exit
```

Reemplazar `CORREO_DEL_USUARIO` por el correo electrónico de la cuenta que se desea convertir en administrador.

No existen credenciales predeterminadas. El administrador debe configurarse mediante este procedimiento.

## Acceso al sistema

Una vez iniciados los contenedores, acceder desde un navegador:

```text
http://IP_DEL_SERVIDOR
```

Para consultar el estado de los contenedores:

```bash
sudo docker compose -p proyecto --env-file .env -f docker/docker-compose.yml ps
```

Consultar los registros de Laravel:

```bash
sudo docker compose -p proyecto --env-file .env -f docker/docker-compose.yml logs -f laravel
```

Consultar los registros del Scheduler:

```bash
sudo docker compose -p proyecto --env-file .env -f docker/docker-compose.yml logs -f scheduler
```

## Importación automática de alertas Suricata

El proyecto utiliza el comando Artisan:

```bash
php artisan suricata:leer
```

Este comando procesa los eventos del archivo:

```text
/var/log/suricata/eve.json
```

El Scheduler ejecuta periódicamente el proceso de importación, evitando procesar repetidamente los mismos eventos mediante el mecanismo de seguimiento de lectura implementado en la aplicación.

Para ejecutar manualmente el importador:

```bash
sudo docker compose -p proyecto --env-file .env -f docker/docker-compose.yml exec laravel php artisan suricata:leer
```

Para consultar las tareas programadas:

```bash
sudo docker compose -p proyecto --env-file .env -f docker/docker-compose.yml exec laravel php artisan schedule:list
```

## Administración de la base de datos con phpMyAdmin

phpMyAdmin se encuentra configurado mediante el perfil opcional `tools` de Docker Compose.

Para iniciarlo:

```bash
sudo docker compose -p proyecto --env-file .env -f docker/docker-compose.yml --profile tools up -d phpmyadmin
```

El servicio utiliza el puerto local `8081` y está enlazado a `127.0.0.1` para evitar exponer directamente la interfaz de administración a Internet.

### Acceso desde la propia máquina virtual

Abrir en el navegador:

```text
http://localhost:8081
```

### Acceso desde otra computadora mediante túnel SSH

Si se desea acceder a phpMyAdmin desde una computadora diferente a la máquina virtual, establecer un túnel SSH desde esa computadora:

```bash
ssh -L 8081:127.0.0.1:8081 USUARIO_SSH@IP_DEL_SERVIDOR
```

Ejemplo:

```bash
ssh -L 8081:127.0.0.1:8081 ubuntuadmin@172.183.14.57
```

Mantener abierta la sesión SSH y abrir en el navegador de la computadora local:

```text
http://localhost:8081
```

Credenciales de acceso:

- Servidor: `mysql`
- Usuario: el valor configurado en `DB_USERNAME`.
- Contraseña: el valor configurado en `DB_PASSWORD`.

También se puede utilizar el usuario `root` con la contraseña configurada en `MYSQL_ROOT_PASSWORD`.

**Importante:** no se recomienda exponer el puerto 8081 públicamente.

## Actualización del proyecto

Para actualizar una instalación existente:

```bash
git pull origin main
```

Reconstruir las imágenes:

```bash
sudo docker compose -p proyecto --env-file .env -f docker/docker-compose.yml build
```

Aplicar los cambios:

```bash
sudo docker compose -p proyecto --env-file .env -f docker/docker-compose.yml up -d
```

Ejecutar las migraciones nuevas:

```bash
sudo docker compose -p proyecto --env-file .env -f docker/docker-compose.yml exec laravel php artisan migrate --force
```

Limpiar las cachés:

```bash
sudo docker compose -p proyecto --env-file .env -f docker/docker-compose.yml exec laravel php artisan optimize:clear
```

No utilizar `docker compose down -v` para una actualización normal, ya que elimina los volúmenes y puede provocar la pérdida de los datos almacenados en MySQL.

## Seguridad y consideraciones

- Mantener el archivo `.env` fuera del repositorio.
- Utilizar contraseñas seguras para MySQL.
- Mantener `APP_DEBUG=false` en producción.
- No publicar directamente el puerto de phpMyAdmin.
- Configurar correctamente la interfaz de red de Suricata en cada máquina virtual.
- Mantener Suricata en modo IDS si únicamente se requiere monitoreo y generación de alertas.
- Realizar respaldos de la base de datos antes de actualizar el sistema.
- No compartir archivos `eve.json` ni respaldos que contengan información sensible.
- Verificar los permisos de lectura del directorio de registros de Suricata para los contenedores.

## Repositorio

Código fuente:

https://github.com/MarkSaldivarCort/PROYECTO

---

**Proyecto de monitoreo y prevención de fuga de información para el área de Recursos Humanos.**