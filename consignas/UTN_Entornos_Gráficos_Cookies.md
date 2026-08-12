# Cookies — Apunte teórico/práctico

**Origen:** `pdf/-UTN_Entornos_Gráficos_Cookies.pdf` (Diaz / Butti — UTN).

---

## ¿A qué se llaman cookies?

Las cookies son pequeñas informaciones de texto que se pueden almacenar en el navegador del
visitante, siempre que este tenga configurado el browser para aceptarlas.

- Sólo pueden almacenar caracteres (no programas, imágenes, etc.).
- El texto **nunca podrá ocupar más de 1 KB**.
- Tienen una **fecha de caducidad**.

---

## ¿Cómo se crean cookies en PHP?

```php
setcookie("nombre_de_la_cookie", valor, expiracion);
```

Ejemplo (duración 1 año):

```php
setcookie("persona", $nombre, time() + 86400 * 365);
```

---

## ¿Dónde debe ir `setcookie()`?

**Antes de cualquier salida HTML** (antes de `<html>`). Si ya se enviaron headers, PHP lanza
`headers already sent`.

---

## Parámetros de `setcookie()`

| Parámetro | Descripción |
|-----------|-------------|
| Nombre | String con el nombre de la cookie (único obligatorio). |
| Valor | Cadena de caracteres que tendrá la cookie. |
| Caducidad | Timestamp (`time() + N segundos`) de cuándo expira. |
| Ruta | Camino donde la cookie será válida. `"/"` para todo el dominio. |
| Dominio | Subdominio donde se podrá acceder a la cookie. |
| Seguro | Si es `true`, sólo se transmite por HTTPS. |
| Sólo http | Si es `true`, inaccesible desde JavaScript. (PHP ≥ 5.2.0) |

`setcookie()` devuelve `true` si la cookie fue enviada al navegador; **no garantiza** que el
visitante la haya aceptado.

---

## Recuperar cookies en PHP

```php
$_COOKIE["migalleta"];
$_COOKIE["cookie2"];
```

---

## Cuidado con los nombres

PHP privilegia el contenido de la variable local sobre la cookie. Si en tu script declarás
`$estilo = "algo";` y hay una cookie `estilo`, **no se emite error** y se usa el valor local.

Para acceder al array completo de cookies del cliente existe `$HTTP_COOKIE_VARS` (hoy
reemplazado por `$_COOKIE`).

---

## Ejemplo completo (selección de estilo CSS)

```php
<?php
if (isset($_POST["estilo"])) {
    $estilo = $_POST["estilo"];
    setcookie("estilo", $estilo, time() + (60 * 60 * 24 * 90)); // 90 días
} else {
    if (isset($_COOKIE["estilo"])) {
        $estilo = $_COOKIE["estilo"];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cookies en PHP</title>
    <?php
    if (isset($estilo)) {
        echo '<link rel="STYLESHEET" type="text/css" href="' . $estilo . '.css">';
    }
    ?>
</head>
<body>
    <p>Ejemplo de uso de cookies en PHP para almacenar la hoja de estilos.</p>
    <form action="ejemplo_cookies.php" method="post">
        Seleccioná el estilo:
        <select name="estilo">
            <option value="verde">Verde</option>
            <option value="rosa">Rosa</option>
            <option value="negro">Negro</option>
        </select>
        <input type="submit" value="Actualizar el estilo">
    </form>
</body>
</html>
```

---

## Hojas de estilo de ejemplo

```css
/* verde.css */
body {
    background-color: green;
    color: #ffffff;
    font: Verdana, Geneva, sans-serif;
}

/* rosa.css */
body {
    background-color: #93C;
    color: #ffffff;
    font: Verdana, Geneva, sans-serif;
}

/* negro.css */
body {
    background-color: #000;
    color: #ffffff;
    font: Verdana, Geneva, sans-serif;
}
```