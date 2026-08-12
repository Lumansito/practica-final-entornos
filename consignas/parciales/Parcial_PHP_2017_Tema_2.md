# Parcial PHP — 2017, 1er Cuatrimestre — Tema N° 2

**Origen:** `pdf/examenes/Parcial_PHP-2017_1º_cuatrimestre-Tema_2.pdf`.

---

## Ejercicio N° 1

Crear una base de datos llamada **"Hotel"** con su correspondiente tabla **"Huésped"**. La tabla
posee los siguientes campos:

- **Procedencia**: ciudad en la cual reside el pasajero.
- **Fecha de ingreso**: fecha en la cual comienza su alojamiento.
- **Fecha de finalización**: fecha en la cual se retira del hotel.
- **Número de habitación**
- **DNI del pasajero**
- **Nombre y Apellido del pasajero**

Insertar algunos datos en la tabla "Huésped" sin necesidad de crear un programa que permita
hacerlo, sino realizando la inserción **directamente desde el gestor de Base de Datos** utilizado.

**Mostrar todos los datos** que se encuentran en la tabla. Deberá implementar los programas para
realizar el **LISTADO**, permitiendo la visualización de **3 registros por página**.

### Referencias (del propio PDF)

> Puede utilizar como ayuda los siguientes códigos si lo considera necesario. Considerar que los
> códigos no están completos para realizar la funcionalidad, pueden tener detalles a corregir y
> faltar scripts también.

#### Fragmento `dos.php` (formulario)

```html
<HTML>
<BODY>
<FORM ACTION="dos.php" METHOD="POST">
   Edad: <INPUT TYPE="text" NAME="edad">
   <INPUT TYPE="submit" VALUE="aceptar">
</FORM>
</BODY>
</HTML>
```

#### Fragmento de listado con `mysqli` (de muestra, incompleto en el PDF)

```php
<html>
<head><title>Listados completo</title></head>
<body>
<?php
include("conexion.inc");

$vSql = "SELECT * FROM doc_utn";
$vResultado = mysqli_query($link, $vSql);
$total_registros = mysqli_num_rows($vResultado);
?>
<table border="1">
<tr>
    <td><b>Usuario</b></td>
    <td><b>DNI</b></td>
    <td><b>Email</b></td>
</tr>
<?php
while ($fila = mysqli_fetch_array($vResultado)) {
?>
<tr>
    <td><?php echo ($fila['apel_nom']); ?></td>
    <td><?php echo ($fila['dni']); ?></td>
    <td><?php echo ($fila['email']); ?></td>
</tr>
<tr>
    <td colspan="5">
<?php
}
mysqli_free_result($vResultado);
mysqli_close($link);
?>
    </td>
</tr>
</table>
<p>&nbsp;</p>
<p align="center"><a href="Menu.html">Volver al menú del ABM</a></p>
</body>
</html>
```

> No olvidar realizar el **script que permita conectarse** a la base de datos correspondiente.

---

## Ejercicio N° 2

Confeccionar un formulario que solicite ingresar el **DNI** de una persona que se aloja en el Hotel
del cual se trata el ejercicio número 1. Si el nombre existe en la tabla "Huésped" (la misma
usada en el ejercicio 1), rescatar su nombre y almacenarlo en una variable de **sesión**. Además
disponer de un hipervínculo a una **tercera página** que verifique si existe la variable de sesión
y de la bienvenida a la persona al hotel a través de un cartel; en caso contrario mostrar un
mensaje indicando que **no es un huésped actual**.

> Ayuda: para saber si una variable de sesión está definida llamamos a la función `isset`.

---

## Nota — Envío

Se debe enviar un email a la dirección `ingdanieladiaz@yahoo.com.ar` (asunto:
**"PARCIAL ENTORNOS_1erCUAT_2017"**) con los siguientes archivos:

1. Todos los programas correspondientes al ejercicio 1 y 2.
2. La base de datos creada.

Guardar todos los archivos en una carpeta denominada:
`APELLIDO_NOMBRE_EG2017_TEMA2`