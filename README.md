# FitZone – Práctica 1

Sitio web de un gimnasio (FitZone) con una página de **Dashboard** que muestra datos reales de su propia base de datos MySQL.

Universitat de les Illes Balears (UIB)
Author: Josep Oliver Vallespir, Paula Cristina Morro Negre

## 1. Descripción del proyecto

FitZone es la web de un club deportivo ficticio de Palma. Permite consultar las clases dirigidas, los planes de membresía, contactar con el club y analizar la actividad del gimnasio en un panel de datos.

### Páginas

| Página | Archivo | Contenido |
|---|---|---|
| Inicio | `index.php` | Presentación, áreas de entrenamiento, planes y testimonios |
| Clases | `clases.php` | Tarjetas de las 6 clases con filtro por categoría |
| Dashboard | `dashboard.php` | Visualizaciones de datos con filtro y API externa |
| Contacto | `contacto.php` | Información del club, horarios y formulario (guarda en MySQL) |

Todas comparten la misma cabecera, menú, pie de página (`includes/header.php` e `includes/footer.php`) y hoja de estilos (`css/style.css`).

### Dashboard

Cuatro visualizaciones con datos de la base de datos:

1. **Ocupación media por clase** (gráfico de barras): porcentaje medio de plazas ocupadas por sesión, calculado como asistentes medios / capacidad máxima. **Filtrable por categoría.**
2. **Asistencia y temperatura en Palma** (gráfico combinado): columnas con la asistencia mensual (base de datos) y línea con la temperatura media mensual (**API externa Open-Meteo**). **Filtrable por categoría.**
2. **Socios por plan** (gráfico circular): reparto de socios entre los planes Básico, Pro y Elite.
3. **Ingresos por plan** (tabla): precio, número de socios e ingresos mensuales de cada plan.

**Filtro:** el selector de categoría (Todas / Cardio / Fuerza / Cuerpo y Mente) vuelve a pedir los datos a PHP con `fetch` y redibuja los gráficos 1 y 2. La categoría llega a PHP como parámetro de una sentencia preparada PDO, por lo que la consulta está protegida contra **inyección SQL**.

## 2. Tecnologías utilizadas

- **HTML5** con etiquetas semánticas (`header`, `nav`, `main`, `section`, `article`, `footer`).
- **CSS3**: variables de paleta, Flexbox, Grid y *media queries* (diseño responsive con menú hamburguesa en móvil).
- **JavaScript** (sin frameworks) y **Fetch API** para pedir los datos al servidor.
- **PHP 8** con **PDO** (sentencias preparadas) para consultar la base de datos y devolver JSON con `json_encode`.
- **MySQL** sobre **XAMPP** (Apache + MySQL).
- **Highcharts** y su **módulo de accesibilidad** para los gráficos.
- **Open-Meteo** (API externa, gratuita y sin clave) para los datos de temperatura.

## 3. Estructura del proyecto

```
fitzone_v2/
├── index.php                  Página de inicio
├── clases.php                 Página de clases
├── dashboard.php              Página del dashboard
├── contacto.php               Página de contacto
├── includes/
│   ├── header.php             Cabecera y menú (compartidos)
│   └── footer.php             Pie de página (compartido)
├── css/
│   └── style.css              Estilos de todo el sitio
├── js/
│   ├── main.js                Menú móvil, filtro de clases y formulario de contacto
│   └── dashboard.js           Fetch + Highcharts del dashboard
├── api/                       Backend, devuelven JSON
│   ├── db.php                 Conexión PDO centralizada
│   ├── asistencia_clases.php  Ocupación media por clase 
│   ├── asistencia_mensual.php Asistentes por mes 
│   ├── socios_planes.php      Socios e ingresos por plan
│   └── contacto.php           Guarda el formulario de contacto (POST)
├── database/
│   └── gimnasio.sql           Base de datos exportada
└── img/
    ├── logo.svg
    └── hero-bg.svg
```

### Separación cliente / servidor

Las páginas `.php` solo generan HTML, **nunca consultan la base de datos directamente.** Todo acceso a MySQL está en `api/` y el JavaScript del navegador obtiene los datos haciendo `fetch` a esos endpoints.

### Recorrido de los datos (ejemplo con el filtro)

```
Select de categoría (dashboard.php)
        │  evento change
        ▼
dashboard.js ── fetch('api/asistencia_clases.php?categoria=Cardio') ──┐
                                                                      ▼
                                              PHP + PDO: consulta preparada a MySQL
                                                                      │
                                                                      ▼
                                                    json_encode → respuesta JSON
        ┌─────────────────────────────────────────────────────────────┘
        ▼
dashboard.js convierte el JSON → Highcharts.chart(...) → gráfico redibujado
```

El gráfico de temperatura sigue el mismo recorrido para la asistencia, pero la temperatura la pide el navegador directamente a la API de Open-Meteo, sin pasar por el servidor propio.

## 4. Estructura de la base de datos

Base de datos: **`fitzone_db`** (se crea al importar `database/gimnasio.sql`).

| Tabla | Campos principales | Descripción |
|---|---|---|
| `clases` | `id`, `nombre`, `categoria` (ENUM: Cardio, Fuerza, Cuerpo y Mente), `horario`, `capacidad_max` | 6 clases dirigidas |
| `planes` | `id`, `nombre`, `precio_mensual`, `descripcion` | 3 planes de suscripción |
| `socios` | `id`, `nombre`, `email` (único), `plan_id` → `planes.id`, `fecha_alta` | 32 socios |
| `asistencias` | `id`, `clase_id` → `clases.id`, `fecha`, `num_asistentes` | 48 registros (8 meses × 6 clases) |
| `mensajes_contacto` | `id`, `nombre`, `email`, `asunto`, `mensaje`, `fecha_envio` | Mensajes del formulario |

Relaciones: `socios.plan_id → planes.id` y `asistencias.clase_id → clases.id` (claves foráneas).

## 5. Instrucciones para ejecutar el proyecto

1. Instalar **XAMPP** e iniciar los módulos **Apache** y **MySQL** desde su panel de control.
2. Copiar la carpeta `fitzone_v2` dentro de `C:\xampp\htdocs\`.
3. Abrir **phpMyAdmin** en <http://localhost/phpmyadmin>.
4. Ir a la pestaña **Importar**, elegir el archivo `database/gimnasio.sql` y pulsar **Importar** (el propio script crea la base de datos `fitzone_db` con sus tablas y datos).
5. Abrir el sitio en el navegador: **<http://localhost/fitzone_v2/index.php>**

**Notas:**

- Se necesita conexión a internet: Highcharts se carga desde su CDN y la temperatura desde Open-Meteo.

## 6. Accesibilidad

- HTML semántico en todas las páginas, con un `<h1>` por página y encabezados `<h2>` descriptivos en cada sección y visualización.
- Menú con `aria-label`, `aria-current="page"` en la página activa y botón del menú móvil con `aria-expanded`.
- Gráficos con el módulo de accesibilidad de Highcharts y una `description` propia en cada uno.
- Tabla con celdas de cabecera `<th scope="col">`.
- Mensajes de error del dashboard con `role="alert"`.
- Etiquetas `<label>` asociadas a todos los campos y selectores.

## 7. Seguridad

- Todas las consultas con datos del usuario (`?categoria=`, formulario de contacto) usan **sentencias preparadas PDO**, con `PDO::ATTR_EMULATE_PREPARES => false`.
- El formulario de contacto valida los campos y el formato del correo en el servidor.
- Los endpoints devuelven un mensaje de error genérico si falla la base de datos, sin exponer detalles internos.
