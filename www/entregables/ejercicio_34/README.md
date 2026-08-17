# Ejercicio 34 — Mini ABM completo

ABM de `Compras.catalogo` protegido por sesión, con Bootstrap 5 y `mysqli`.

## Estructura de archivos

```
ejercicio_34/
├── README.md          ← este archivo (estructura y flujo)
├── conexion.php       ← incluye ../../conexion.php (función conectar())
├── proteger.php       ← include de seguridad: redirige a login.php si no hay sesión
├── login.php          ← formulario usuario/clave (admin / 1234)
├── logout.php         ← cierra la sesión y vuelve a login.php
├── listado.php        ← listado paginado (5 por página) con navbar + tabla
├── alta.php           ← alta con validación de servidor + sanitización + mail
├── eliminar.php       ← baja con confirmación (pregunta antes de borrar) + mail
└── editar.php         ← modificación con pre-rellenado de valores
```

## Flujo de la aplicación

```
login.php ──(admin/1234)──▶ listado.php ──▶ alta.php / editar.php / eliminar.php
     ▲                          │
     └──── logout.php ◀─────────┘   (sin sesión → redirige a login.php)
```

1. **login.php** valida credenciales y guarda `$_SESSION['logueado'] = true`.
2. Todas las páginas del ABM incluyen **proteger.php** al inicio: si no hay
   `logueado`, `header('Location: login.php')` y `exit`.
3. **listado.php** lee `catalogo` con `LIMIT/OFFSET` (5 por página).
4. **alta.php** valida y sanea en el servidor, inserta con *prepared statements*
   y manda un mail al admin (puede fallar en local).
5. **eliminar.php** recibe `id`, pide confirmación en el cliente (`confirm()`),
   borra con *prepared statement* y manda mail.
6. **editar.php** recibe `id`, pre-rellena el form, y actualiza con
   *prepared statement*.

## Conexiones internas

- `conexion.php` → `require_once '../../conexion.php'` (función `conectar()`).
- `proteger.php` → se incluye con `require_once 'proteger.php'`.
- Mails → `require_once '../../mail/enviar.php'` (función `enviarCorreo()`).

## Notas de seguridad aplicadas

- Sesión: toda página protegida exige `$_SESSION['logueado']`.
- SQL: todas las consultas usan `mysqli_prepare()` (evita inyección).
- Salida: `htmlspecialchars()` en todos los valores mostrados (evita XSS).
- Entrada: validación en el servidor en alta y edición.