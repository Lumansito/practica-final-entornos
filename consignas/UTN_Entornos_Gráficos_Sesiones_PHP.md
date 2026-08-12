# Sesiones en PHP (apunte de clase)

**Origen:** `pdf/-UTN_Entornos_Gráficos_Sesiones_PHP.pdf` (Diaz / Butti — UTN).

> Consignas teóricas/prácticas del apunte introductorio a sesiones, extract() y `md5()`.

---

## ¿Qué son las sesiones?

Se pueden definir como: **un conjunto de variables almacenadas en el servidor; única por cada
entidad que accede a la página**.

O también como: **estructura de datos almacenada en el servidor, que ofrece información del
seguimiento del cliente; ésta información es individual para cada cliente**.

A diferencia de las cookies (que se almacenan en la PC del usuario y pueden desactivarse), las
sesiones se almacenan temporalmente en el servidor, en un fichero que se crea en el momento en que
almacenamos la variable.

---

## Métodos principales de una sesión

1. Abrir sesión
2. Definir variable de sesión
3. Definir el valor de una variable en sesión
4. Obtener el valor de una variable en sesión
5. Cerrar sesión

---

## ¿Cómo sabe PHP cuál es la sesión activa?

PHP utiliza dos métodos para identificar la sesión:

- Mediante una **cookie con un identificador único de la sesión**.
- O bien mediante un **parámetro: `SID`**, el cual contiene ese identificador.

Si el cliente no envía una cookie de sesión apropiada, `SID` tiene la forma
`session_name=session_id`. De otro modo se desarrolla en una cadena vacía.

---

## Constante predefinida: `SID`

Constante que contiene el nombre de la sesión y el ID de sesión en la forma `"name=ID"` o una
cadena vacía si el ID de sesión fue establecido en una cookie de sesión apropiada. Es el mismo id
que devuelve `session_id()`.

---

## `extract(array)`

Crea de forma automática variables con los nombres de todos los índices del array y les asigna el
valor de ese elemento.

```php
extract($_GET);      // crea $nombre1 = $_GET['nombre1']; etc.
extract($_REQUEST);  // idem sobre $_GET, $_POST y $_COOKIE
```

> Hay configuraciones de PHP en las que no es necesario usar `extract()`.
> Cuando `php.ini` tiene `register_globals=ON` las variables se crean de forma automática.

---

## `session_start()`

Crea la sesión si no existe, o la retoma si ya fue creada.

```
bool session_start ( void )
```

Importante: si no se la envuelve con `ob_start()` / `ob_end_flush()`, la primera línea de código
del script debe ser `session_start()`.

---

## `session_destroy()`

Destruye toda la información registrada de una sesión. **No** destruye las variables globales
asociadas, ni destruye la cookie de sesión. Para volver a usar las variables de sesión hay que
llamar a `session_start()`.

Para destruir la sesión completamente, también se debe borrar la cookie de sesión (si se está
usando).

---

## Encriptación `md5()` con PHP

La información sensible (p.ej. contraseñas) puede guardarse encriptada en la base de datos. PHP
ofrece la función `md5()` (Message Digest 5), un **hash irreversible** de un solo sentido.

```php
string md5(string cad);
```

Comparación típica al validar login:

```php
if (md5($passwordIngresado) === $passwordGuardadoEnLaBD) {
    // acceso permitido
}
```

> MD5 está obsoleto para contraseñas en producción (hoy se usa `password_hash()` / `password_verify()`).

---

## Ejemplo del Carrito de Compras (extracto)

```php
<?php
session_start();
extract($_REQUEST);

// (en el apunte original se usa mysql_connect — en este entorno debe migrarse a mysqli)
$qry = mysql_query("select * from catalogo where id='" . $id . "'");
$row = mysql_fetch_array($qry);

if (isset($_SESSION['carro']))
    $carro = $_SESSION['carro'];

$carro[md5($id)] = array(
    'identificador' => md5($id),
    'cantidad'      => $cantidad,
    'producto'      => $row['producto'],
    'precio'        => $row['precio'],
    'id'            => $id
);

$_SESSION['carro'] = $carro;
header("Location:catalogo.php?" . SID);
?>
```

> Nota: el código de este apunte usa `mysql_*` (obsoleto desde PHP 7). En el entorno actual
> (PHP 8.x + Docker) debe migrarse a `mysqli_*`. La estructura lógica de la sesión/carrito se
> conserva.