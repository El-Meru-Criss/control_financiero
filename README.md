# control_financiero
# Control Financiero

Aplicación web para el registro y control de los ingresos, gastos y saldos bancarios de un negocio. Permite consultar movimientos, administrar cuentas bancarias, realizar cortes financieros y conservar un historial de los saldos registrados.

El proyecto está desarrollado con PHP nativo y MariaDB, utilizando una estructura organizada por modelos, controladores y vistas, sin depender de frameworks.

## Tecnologías utilizadas

### Backend
- **PHP 8.5.13:** lenguaje principal de la aplicación.
- **MariaDB 13.1.2:** sistema de gestión de bases de datos.
- **PDO:** conexión y ejecución de consultas SQL mediante PHP.

### Frontend
- **HTML5:** estructura de las páginas.
- **CSS3:** estilos personalizados.
- **JavaScript:** interactividad y funcionalidades del lado del cliente.
- **Bootstrap:** diseño adaptable (responsive) y componentes de interfaz.
- **Font Awesome 6.7.2:** iconografía.

### Servidor y entorno de desarrollo
- **Dispositivo:** Xiaomi Redmi Note 8 (Android).
- **Terminal:** Termux.
- **Servidor web:** Apache 2.4.71.
- **Base de datos:** MariaDB ejecutándose localmente en el dispositivo.
- **Puerto HTTP:** 8080.
- **Editor de código:** Visual Studio Code, mediante conexión SFTP al servidor de desarrollo.
- **Control de versiones:** Git y GitHub.

El teléfono funciona como servidor web y de base de datos, permitiendo desarrollar y probar la aplicación sin necesidad de instalar Apache, PHP o MariaDB en un computador.

## Arquitectura del proyecto

Se utiliza una organización inspirada en el patrón MVC (Modelo-Vista-Controlador), separando las consultas y operaciones de base de datos, la lógica de control y la presentación visual.

```text
control_financiero/
│
├── DataBase/
│   └── ...
│
├── modelo/
│   └── ...
│
├── controlador/
│   ├── movimientos/
│   │   └── ...
│   ├── cuentas/
│   │   └── ...
│   └── cortes/
│       └── ...
│
├── vista/
│   ├── movimientos/
│   │   └── ...
│   ├── cuentas/
│   │   └── ...
│   └── cortes/
│       └── ...
│
├── assets/
│   ├── css/
│   │   └── ...
│   ├── js/
│   │   └── ...
│   └── img/
│       └── ...
│
└── ...
```

### Descripción de las carpetas

| Carpeta | Función |
|---|---|
| `DataBase/` | Contiene los recursos relacionados con la estructura de la base de datos. |
| `modelo/` | Clases encargadas de las consultas y operaciones con la base de datos. |
| `controlador/` | Procesa las solicitudes del usuario y coordina los modelos y las vistas. |
| `vista/` | Contiene las interfaces que se muestran al usuario. |
| `assets/` | Archivos CSS, JavaScript e imágenes propios del proyecto. |



## Recursos compartidos

Además de las carpetas del proyecto, se utiliza una carpeta externa llamada `compartido`, ubicada dentro del directorio público de Apache.

Esta carpeta contiene recursos que pueden utilizarse en diferentes proyectos, evitando duplicar archivos.

```text
~/www/
│
├── compartido/
│   ├── bootstrap/
│   │   ├── css/
│   │   └── js/
│   │
│   └── fontawesome/
│       ├── css/
│       └── webfonts/
│
└── proyectos/
    └── control_financiero/
        └── ...
```

Los recursos compartidos se cargan desde las vistas mediante rutas como:

```html
/compartido/bootstrap/css/bootstrap.min.css
/compartido/bootstrap/js/bootstrap.bundle.min.js
/compartido/fontawesome/css/all.min.css
```

**Nota:** La carpeta `compartido` no forma parte del repositorio Git porque se encuentra fuera del directorio del proyecto. Para reproducir el entorno en otro servidor, es necesario instalar y ubicar estos recursos en la misma ruta o adaptar las referencias.

## Funcionalidades principales

### 1. Movimientos
- Registro de ingresos y gastos.
- Identificación de ingresos mediante cantidades positivas y gastos mediante cantidades negativas.
- Consulta del historial de movimientos.
- Edición y eliminación de registros.
- Paginación del historial.
- Cálculo automático del saldo del negocio.

### 2. Cuentas bancarias
- Registro y administración de cuentas.
- Asignación de imágenes o logotipos.
- Actualización de saldos.
- Activación y desactivación de cuentas.
- Protección de cuentas que tienen registros asociados a cortes históricos.

### 3. Cortes financieros
- Registro de cortes con los saldos de las cuentas activas.
- Cálculo del saldo del negocio.
- Cálculo del total bancario.
- Cálculo del saldo familiar.
- Conservación de los saldos de cada cuenta como registros históricos.
- Consulta del detalle de cortes anteriores.
- Eliminación de cortes y sus detalles asociados.

Los cortes funcionan como registros históricos independientes: modificar los saldos actuales de las cuentas no altera los valores de cortes anteriores.

### 4. Importación y exportación
- Importación de movimientos mediante archivos CSV.
- Validación de conceptos, cantidades y fechas.
- Conservación de las fechas originales de los movimientos.
- Exportación del historial a CSV.
- Organización de las funciones de importación y exportación en una sección independiente.

## Base de datos

Nombre de la base de datos:

`control_financiero`

Tablas principales:

| Tabla | Descripción |
|---|---|
| `movimientos` | Almacena los ingresos y gastos del negocio. |
| `cuentas` | Almacena las cuentas bancarias y sus saldos actuales. |
| `cortes` | Guarda el resumen de cada corte financiero. |
| `detalle_corte` | Conserva los saldos individuales de las cuentas en cada corte. |

Las relaciones entre `cortes` y `detalle_corte` permiten eliminar automáticamente los detalles asociados cuando se elimina un corte.

## Instalación y ejecución

El entorno original está configurado en Termux sobre Android.

Para ejecutar el proyecto se requiere:

1. Un servidor Apache con PHP instalado.
2. MariaDB en funcionamiento.
3. La base de datos `control_financiero` y sus tablas creadas a partir de `DataBase/estructura.sql`.
4. Configurar las credenciales de conexión en `modelo/conexion.php`.
5. Ubicar Bootstrap y Font Awesome en la carpeta compartida, respetando las rutas utilizadas por el proyecto.
6. Colocar el proyecto dentro del directorio público de Apache.

Dirección local utilizada durante el desarrollo:

```text
http://localhost:8080/proyectos/control_financiero/
```

Para acceder desde otros dispositivos conectados a la misma red, se utiliza la dirección IP local del teléfono.

## Consideraciones

- La aplicación utiliza PHP nativo; no emplea frameworks.
- No requiere servicios bancarios externos ni sincronización automática de cuentas.
- Los saldos bancarios se registran manualmente.
- Los cortes conservan información histórica.
- La importación y exportación se realizan mediante archivos CSV.
- Los recursos compartidos se mantienen fuera del repositorio principal.

---

**Proyecto desarrollado como herramienta de control financiero personal y administrativo.**
