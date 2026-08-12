# Buscador Simple — Ing. Daniela Díaz

**Origen:** `pdf/ejemplos/-UTN_EntornosGraficos_Ejemplo_Buscador Simple.pdf`.

---

## Consigna

Crear un **BUSCADOR** simple. Para realizar el ejercicio se debe crear la base de datos y la tabla
correspondiente.

- Base de datos: `prueba`
- Tabla: `buscador`
- Campo: `canciones`

---

## `Conexion.inc` (versión original con `mysql_*`)

```php
<?php
$link = mysql_connect("localhost", "root");
mysql_select_db("prueba", $link);
?>
```

> Migración sugerida: usar `mysqli_connect` con BD como 4° argumento.

---

## `FormBuscador.html`

```html
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Untitled Document</title>
</head>
<body>
<form action="buscador.php" method="POST" name="FormBuscador">
    <table width="225">
        <tr>
            <td>Palabra:</td>
            <td><input type="TEXT" name="Palabra" size="20" maxlength="40"></td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <input type="SUBMIT" name="Submit" value="Buscar!">
                <p><a href="FormBuscador.html">Volver al Buscador de Canciones</a></p>
            </td>
        </tr>
    </table>
</form>
</body>
</html>
```

---

## `buscador.php` (versión original con `mysql_*`)

```php
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Untitled Document</title>
</head>
<body>
<?php
include("Conexion.inc");
$pal = $_POST['Palabra'];

if ($pal) {
    $resp = mysql_query("select * from buscador where canciones LIKE '%" . $pal . "%'")
        or die(mysql_error());

    if (mysql_num_rows($resp) == "0") {
        echo "No hay resultados respecto a la palabra que busca.";
    } else {
        echo "<center><strong>RESULTADOS DE BÚSQUEDA</strong></center><br>";
        while ($cat = mysql_fetch_array($resp)) {
            echo "<td>" . $cat['canciones'] . "</td></tr><tr><td colspan='5'>";
        }
    }
} else {
    echo "<form name='FormBuscador' method='post' action=''>
            <input name='Palabra' type='text' id='Palabra'>
            <input type='submit' name='Submit' value='Buscar!'>
          </form>";
}
?>
</body>
</html>
```

---

## Notas para migración a `mysqli`

| Original | Reemplazo |
|----------|-----------|
| `mysql_connect(...)` | `mysqli_connect(host, user, pass, db)` |
| `mysql_select_db(...)` | se elimina; la BD se pasa al constructor |
| `mysql_query(...)` | `mysqli_query(...)` |
| `mysql_num_rows(...)` | `mysqli_num_rows(...)` |
| `mysql_fetch_array(...)` | `mysqli_fetch_array(...)` |

Para evitar **inyección SQL**, sanitizar la palabra buscada con
`mysqli_real_escape_string()` o usar **prepared statements** con `mysqli_prepare()`.