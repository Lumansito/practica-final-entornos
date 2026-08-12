# Examen — Banco de consignas prácticas (PHP + HTML + CSS + BD)

> 34 ejercicios cortos y autocontenidos, distribuidos por tema.
> Estilo "examen": cada consigna apunta a una sola habilidad, con la indicación mínima necesaria.
> Inspirados en los enunciados de los prácticos y parciales de la cátedra, pero son **nuevos**
> (no son copia textual).

### Cómo usar este banco

- Para repasar: leé solo el enunciado y resolvé sin mirar código.
- Para autoevaluarte: completá cada uno y compará con la consigna; el "Entregable" te dice qué
  archivo tocar.
- El entorno base para correr todo es el que ya está montado en `www/` (Docker + PHP 8 +
  MySQL + Bootstrap CDN).

---

## Bloque 1 — HTML + CSS (5)

### Ejercicio 1 — Currículum semántico

Armá un archivo `cv.html` con tu nombre, una sección de "Datos de contacto" y una lista no
ordenada de hobbies. Usá etiquetas semánticas (`<header>`, `<section>`, `<ul>`).

**Entregable:** `cv.html` válido que se vea sin estilos en el navegador.

---

### Ejercicio 2 — Estilos en cascada

Reescribí `cv.html` aplicando tres formas distintas de CSS para el color del `<h1>`:

1. Estilo **en línea** (`style="..."`).
2. Estilo **interno** (`<style>` en el `<head>`).
3. Estilo **externo** (`cv.css` enlazado con `<link>`).

**Entregable:** explicar en un comentario por qué orden gana cuando los tres se contradicen.

---

### Ejercicio 3 — Selectores básicos

Creá `selectores.css` y aplicalo a un HTML de prueba que contenga al menos: 2 `id`s, 3
`class`es y un selector de atributo `[type="..."]`. Cada selector debe afectar una propiedad
visible (color, fondo, borde).

**Entregable:** `selectores.html` + `selectores.css`.

---

### Ejercicio 4 — Layout con Flexbox

Armá `navbar.html` con una barra superior que tenga: logo a la izquierda, tres enlaces al centro
y un botón "Login" a la derecha. Usá **Flexbox** (no tablas, no Bootstrap).

**Entregable:** HTML + CSS puro.

---

### Ejercicio 5 — Formato tipográfico

Definí tres reglas CSS que combinen `font-family`, `font-size` y `font-weight` para titulares,
subtitulares y texto corrido. Aplicá `line-height` 1.6 al texto corrido.

**Entregable:** un solo HTML que demuestre las tres reglas.

---

## Bloque 2 — Cómo conectar HTML ↔ CSS ↔ Bootstrap (2)

### Ejercicio 6 — Tres formas de cargar Bootstrap

En un mismo HTML demostrar las **tres** formas de cargar Bootstrap (CDN, descarga local, NPM).
Comparar brevemente en un comentario cuándo conviene cada una.

**Entregable:** `bootstrap-carga.html` con una navbar visible que use Bootstrap.

---

### Ejercicio 7 — Sobreescribir Bootstrap con CSS propio

Partiendo del ejercicio anterior, agregá un `custom.css` que cambie el color primario del tema
sobreescribiendo la variable CSS de Bootstrap 5 (`:root { --bs-primary: ...; }`).

**Entregable:** captura mental de qué archivo tiene prioridad y por qué.

---

## Bloque 3 — Bootstrap (4)

### Ejercicio 8 — Grid responsive

Armá una página con el sistema de grilla de Bootstrap que muestre 4 tarjetas en `lg`, 2 en `md`
y 1 en `sm`.

**Entregable:** un HTML único con 4 cards de ejemplo.

---

### Ejercicio 9 — Formulario con clases de Bootstrap

Creá un formulario de login (email + password + botón) usando exclusivamente clases de Bootstrap
5 (sin CSS propio).

**Entregable:** `login.html`.

---

### Ejercicio 10 — Alertas y badges

En cualquier página, incluí: una alerta de éxito, una de peligro y tres `badge`s (uno con clase
`text-bg-success`, uno `text-bg-warning`, uno `text-bg-info`).

**Entregable:** `alertas.html`.

---

### Ejercicio 11 — Componentes combinados

Armá una página "Perfil de usuario" que combine **navbar**, **card** y **modal** de Bootstrap.
El modal debe tener un botón "Cerrar sesión".

**Entregable:** `perfil.html`.

---

## Bloque 4 — Formularios (4)

### Ejercicio 12 — GET vs POST

Armá `buscar.html` con un campo de texto y dos botones: "Buscar (GET)" y "Buscar (POST)". Al
presionar cada uno, debe ir a `resultado.php` mostrando los datos recibidos según el método.

**Entregable:** los dos archivos.

---

### Ejercicio 13 — Tipos de campos

Armá `encuesta.html` con: `text`, `email`, `number`, `password`, `checkbox`, `radio`, `select`,
`textarea`, `date`, `file` y `submit`.

**Entregable:** HTML válido con `label` asociado a cada campo.

---

### Ejercicio 14 — Subida de archivos

Creá `subir.html` con `enctype="multipart/form-data"` y `subir.php` que muestre el nombre,
tamaño y tipo MIME del archivo subido.

**Entregable:** ambos archivos.

---

### Ejercicio 15 — Formulario a sí mismo

Armá `edad.php` que muestre el formulario la primera vez y, al recibirlo, diga "Mayor de edad"
o "Menor de edad" según el valor. Sin archivos separados: `if (!isset($_POST['submit'])) ... else`.

**Entregable:** un único `edad.php` autocontenido.

---

## Bloque 5 — Validaciones (4)

### Ejercicio 16 — Validar campos vacíos

Reescribí `encuesta.html` (Ej. 13) como `encuesta.php`. Si algún campo obligatorio llega vacío,
mostrar un mensaje de error **arriba del formulario** y volver a renderizarlo con los valores
previos.

**Entregable:** un único `encuesta.php`.

---

### Ejercicio 17 — Validar email y edad

En `registro.php`, validar que el mail contenga `@` y un punto después, y que la edad sea un
entero entre 0 y 120. Mostrar errores específicos por campo.

**Entregable:** `registro.php`.

---

### Ejercicio 18 — Sanitizar para mostrar

Mostrá el contenido de `$_POST['comentario']` en pantalla **escapado** con `htmlspecialchars`
para evitar XSS. Probá qué pasa si lo mostrás sin escapar (debería romperse).

**Entregable:** `mostrar.php` con y sin escape, comparados.

---

### Ejercicio 19 — Validación cliente + servidor

Al ejercicio 16, agregale validación **en el cliente** con atributos HTML5 (`required`,
`type="email"`, `min`, `max`). Indicá en un comentario por qué la validación de servidor sigue
siendo obligatoria.

**Entregable:** `encuesta.php` actualizado.

---

## Bloque 6 — Cookies (4)

### Ejercicio 20 — Cookie contador

Creá `contador.php` que muestre "Primera visita" si la cookie `contador` no existe, o
"Visita N° X" si existe (incrementar en 1 cada vez, duración 30 días).

**Entregable:** `contador.php`.

---

### Ejercicio 21 — Recordar nombre de usuario

Creá `login.php` con un campo "usuario" y un checkbox "Recordarme". Al enviar, si está
marcado, guardar el usuario en una cookie por 30 días. Al volver a abrir la página, el campo
debe venir pre-rellenado con el último usuario.

**Entregable:** `login.php`.

---

### Ejercicio 22 — Selector de tema persistente

Reimplementá el ejemplo de la cátedra: un `<select>` con 3 temas (claro/oscuro/color) que
guarda la elección en una cookie y, al recargar, aplica el `<link>` CSS correspondiente.

**Entregable:** `tema.php` + `claro.css`, `oscuro.css`, `color.css`.

---

### Ejercicio 23 — Borrar cookie

Creá `borrar.php` que elimine la cookie del Ejercicio 22 (usar `setcookie()` con fecha en el
pasado). Mostrar un mensaje confirmando el borrado.

**Entregable:** `borrar.php`.

---

## Bloque 7 — Sessions (4)

### Ejercicio 24 — Contador de páginas

Armá `a.php` y `b.php` que compartan una sesión. Cada vez que el usuario entra a `a.php`, se
incrementa `$_SESSION['visitas']`. `b.php` muestra el total. Probá entrar 3 veces a `a.php` y
luego ir a `b.php`.

**Entregable:** los dos archivos.

---

### Ejercicio 25 — Login con sesión

Creá `login.php` (formulario usuario+clave) y `home.php` (página protegida). Si las credenciales
son válidas (usuario `admin`, clave `1234`), guardá `$_SESSION['logueado']=true` y redirigí a
`home.php`. Si no, mensaje de error.

`home.php` debe mostrar "Bienvenido" sólo si la sesión está activa; en caso contrario, redirigir
a `login.php`.

**Entregable:** los dos archivos.

---

### Ejercicio 26 — Acumulador en sesión

Creá `sumar.php` con un campo numérico. Cada vez que se envía, **suma** al total guardado en
`$_SESSION['total']` y lo muestra. Botón "Reiniciar" que pone el total en 0.

**Entregable:** `sumar.php`.

---

### Ejercicio 27 — Logout

Creá `logout.php` que llame a `session_destroy()` y borre la cookie de sesión (`PHPSESSID`).
Redirigir a `login.php`.

**Entregable:** `logout.php`.

---

## Bloque 8 — Conexión a BD con `mysqli` (4)

### Ejercicio 28 — Listado simple

Usando `mysqli_connect` (función `conectar()` de `conexion.php`), listá todos los productos de
`Compras.catalogo` en una tabla HTML con columnas: Producto, Precio (formateado con
`number_format`).

**Entregable:** `listado.php`.

---

### Ejercicio 29 — Alta (INSERT)

Creá `alta.html` con un formulario (producto + precio) y `alta.php` que valide e inserte en
`Compras.catalogo`. Sanitizar el precio para evitar inyección.

**Entregable:** los dos archivos.

---

### Ejercicio 30 — Baja y modificación

Creá `editar.php` que muestre la lista de productos con un botón "Eliminar" (link a
`eliminar.php?id=X`) y un botón "Editar" (link a `form-editar.php?id=X`).

`eliminar.php` borra por id.
`form-editar.php` + `actualizar.php` permiten modificar producto y precio.

**Entregable:** los cuatro archivos.

---

### Ejercicio 31 — Paginación

Reescribí `listado.php` para que muestre **5 productos por página**. Agregá links "Anterior" y
"Siguiente" al pie. La página actual se recibe por GET (`?pag=2`).

**Entregable:** `listado.php`.

---

## Bloque 9 — Envío de correo con `mail()` (2)

### Ejercicio 32 — Mail con headers HTML

Creá `contacto.html` (formulario: nombre, email, mensaje) y `enviar.php` que arme un correo en
HTML y lo envíe con `mail()` (usando la función de `mail/enviar.php`). Agregar cabeceras:
`MIME-Version: 1.0`, `Content-type: text/html; charset=UTF-8` y `From`.

**Entregable:** los dos archivos.

---

### Ejercicio 33 — Mail con archivo adjunto

Modificá el Ej. 32 para permitir adjuntar un archivo. Investigar y documentar cómo se arman los
boundaries MIME en PHP nativo (sin librerías externas). No es necesario que funcione, sólo el
**código comentado y explicado**.

**Entregable:** `enviar.php` con la sección de adjuntos comentada.

---

## Bloque 10 — Integrador (1)

### Ejercicio 34 — Mini ABM con todo

Armá un **ABM completo** de la tabla `Compras.catalogo` con los siguientes requisitos:

- Conexión vía `mysqli` (usando `conexion.php`).
- **Bootstrap 5** para el layout (navbar + container + tabla).
- Listado paginado (5 por página) en `listado.php`.
- Alta en `alta.php` con **validación de servidor** y sanitización.
- Baja en `eliminar.php` con **confirmación** (preguntar antes de borrar).
- Modificación en `editar.php` con **pre-rellenado** de los valores.
- Toda la app **protegida con sesión**: si no hay `$_SESSION['logueado']`, redirigir a
  `login.php`.
- Al hacer Alta o Baja, **enviar un mail** (puede fallar en local, está bien) al admin con
  resumen de la operación.

**Entregable:** estructura de archivos con sus conexiones internas bien claras (no es necesario
implementar todo el código, sí la **estructura de páginas y el flujo**).

---

## Tabla resumen

| # | Tema | Carpeta/archivo destino |
|---|------|--------------------------|
| 1–5 | HTML + CSS | `cv.html`, `selectores.css`, `navbar.html`, etc. |
| 6–7 | HTML ↔ CSS ↔ Bootstrap | `bootstrap-carga.html`, `custom.css` |
| 8–11 | Bootstrap | `grid.html`, `login.html`, `alertas.html`, `perfil.html` |
| 12–15 | Formularios | `buscar.html`, `encuesta.html`, `subir.html`, `edad.php` |
| 16–19 | Validaciones | `encuesta.php`, `registro.php`, `mostrar.php` |
| 20–23 | Cookies | `contador.php`, `login.php`, `tema.php`, `borrar.php` |
| 24–27 | Sessions | `a.php`, `b.php`, `home.php`, `logout.php` |
| 28–31 | Conexión a BD | `listado.php`, `alta.php`, `editar.php`, `eliminar.php` |
| 32–33 | Mail con `mail()` | `contacto.html`, `enviar.php` |
| 34 | Integrador | estructura completa de ABM |