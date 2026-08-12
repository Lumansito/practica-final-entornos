# Ejemplos de clase: Sesiones y Cookies — Ing. Daniela Díaz

**Origen:** `pdf/ejemplos/-UTN_EntornosGráficos_Ejemplos de clases.pdf`.

> Tres ejemplos de la cátedra: cookie contador, login con sesión+BD, y selector de estilo.

---

## Ejercicio 1 — Cookie `contador`

Crear una cookie llamada `"contador"` que lleve la cuenta en el lado cliente del número de veces
que se ha accedido a la página `contador.php`. Si es la primera vez que se accede, la página dará
la bienvenida al usuario. Si ya se ha accedido anteriormente, la página hará uso de la cookie para
mostrar el número de veces que se ha visitado dicha página.

```php
<?php
if (!isset($_COOKIE['visitas'])) {
    $visitas = 1;
    setcookie("visitas", $visitas, time() + 3600 * 24 * 365);
} else {
    $visitas = $_COOKIE['visitas'] + 1;
    setcookie("visitas", $visitas, time() + 3600 * 24 * 365);
}
?>
<html>
<body>
<?php
if ($visitas >= 1) {
    echo "Esta es tu visita número " . $_COOKIE['visitas'];
} else {
    echo "Bienvenido, esta es la primera vez que visitás esta página";
    echo $visitas;
}
?>
</body>
</html>
```

---

## Ejercicio 2 — Login con sesión + BD

Confeccionar un formulario que solicite ingresar el **mail** de un docente. Si el mail existe en la
tabla `doc_utn`, rescatar su nombre y almacenarlo en una variable de sesión. Además disponer un
hipervínculo a una tercera página que verifique si existe la variable de sesión y de la bienvenida
al docente, en caso contrario mostrar un mensaje indicando que **no puede visitar esta página**.

> Ayuda: `if (isset($_SESSION['nombre'])) ...`

Para la realización del ejercicio crear una base de datos con el nombre `base2`. La misma debe
tener una tabla denominada `alumnos` con atributos: `codigo`, `nombre`, `codigocurso`, `mail`.

### `conexion.inc`

```php
<?php
$link = mysqli_connect("localhost", "usuario", "clave")
    or die("Problemas de conexión a la base de datos");
mysqli_select_db($link, "base2");
?>
```

### `sesiones.php`

```html
<html>
<head><title>Sesiones</title></head>
<body>
    <form action="pagina2.php" method="post">
        Ingrese el mail del alumno a consultar:
        <input type="text" name="mail">
        <br>
        <input type="submit" value="buscar">
    </form>
</body>
</html>
```

### `pagina2.php`

```php
<?php
session_start();
include("conexion.inc");

$mail = $_POST['mail'];

$vSql      = "SELECT * FROM alumnos WHERE mail = '$mail'";
$vResultado = mysqli_query($link, $vSql) or die(mysqli_error($link));

if (mysqli_num_rows($vResultado) == 0) {
    echo "Usuario Inexistente...!!! <br>";
} else {
    $fila = mysqli_fetch_array($vResultado);
    $_SESSION['usuario'] = $fila['nombre'];
}
?>
<a href="pagina3.php">Ingresar a página principal</a>;
```

### `pagina3.php`

```php
<?php
session_start();
?>
<html>
<head><title>Problema</title></head>
<body>
<?php
if (isset($_SESSION['usuario'])) {
    echo "Bienvenido " . $_SESSION['usuario'];
} else {
    echo "No tiene permitido visitar esta página.";
}
session_destroy();
?>
</body>
</html>
```

---

## Ejercicio 3 — Selector de estilo con cookie (versión de clases)

Idéntico al de `UTN_Entornos_Gráficos_Cookies.md`: `ejemplo_cookies.php` + `verde.css`,
`rosa.css` y `negro.css`. Ver el archivo anterior para el detalle.