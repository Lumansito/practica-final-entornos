# Ejemplo "Uso de Cookies" — Ing. Daniela Díaz

**Origen:** `pdf/ejemplos/-UTN_EntornosGráficos_Ejemplo_Cookies.pdf`.

> Ejemplo completo, tal como aparece en el apunte de clases.

---

## `ejemplo_cookies.php`

```php
<?php
// Veo si recibo datos del formulario
if (isset($_POST["estilo"])) {
    // es que estoy recibiendo un estilo nuevo, lo tengo que meter en las cookies
    $estilo = $_POST["estilo"];
    setcookie("estilo", $estilo, time() + (60 * 60 * 24 * 90));
} else {
    // si no he recibido el estilo, miro si hay una cookie creada
    if (isset($_COOKIE["estilo"])) {
        $estilo = $_COOKIE["estilo"];
    }
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <title>Cookies en PHP</title>
    <?php
    // si tengo un estilo definido, cargo la correspondiente hoja de estilos
    if (isset($estilo)) {
        echo '<link rel="STYLESHEET" type="text/css" href="' . $estilo . '.css">';
    }
    ?>
</head>
<body>
    <p>Ejemplo de uso de cookies en PHP para almacenar la hoja de estilos css que
    queremos utilizar para definir el aspecto de la página.</p>
    <form action="ejemplo_cookies.php" method="post">
        Aquí puedes seleccionar el estilo que prefieres en la página:
        <br>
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

## Hojas de estilo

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

---

## Notas de la cátedra (transcritas)

- La cookie se guarda con el nombre `"estilo"` y el valor del formulario, configurada para
  permanecer 90 días.
- Si la página no recibe el estilo por POST, se consulta `$_COOKIE["estilo"]` para saber qué
  estilo había elegido el visitante en accesos anteriores.
- El estilo elegido se guarda en una variable global (`$estilo`) que se usa para construir la
  etiqueta `<link>` hacia la hoja de estilos CSS correspondiente.
- La instrucción `echo '<link rel="STYLESHEET" type="text/css" href="' . $estilo . '.css">';`
  arma dinámicamente la URL de la CSS.