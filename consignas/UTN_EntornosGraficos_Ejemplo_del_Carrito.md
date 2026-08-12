# Ejemplo del Carrito de Compras — Ing. Daniela Díaz

**Origen:** `pdf/ejemplos/-UTN_EntornosGraficos_Ejemplo del Carrito De Compras.pdf`.

> Cinco archivos PHP que componen el carrito. **El código original usa `mysql_*`
> (obsoleto desde PHP 7)** — en el entorno actual debe migrarse a `mysqli_*`.
> La estructura de la sesión/carrito se conserva.

---

## `agregarcar.php`

```php
<?php
session_start();
extract($_REQUEST);

mysql_connect("localhost", "root", "marco");
mysql_select_db("carro");

if (!isset($cantidad)) { $cantidad = 1; }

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

---

## `catalogo.php`

```php
<?php
ob_start("ob_gzhandler");
session_start();

mysql_connect("localhost", "root");
mysql_select_db("Compras");

if (isset($_SESSION['carro']))
    $carro = $_SESSION['carro'];
else
    $carro = false;

$qry = mysql_query("select * from catalogo order by producto asc");
?>
<html>
<head>
    <title>CATÁLOGO</title>
</head>
<body>
<table width="272" align="center" cellpadding="0" cellspacing="0" style="border: 1px solid #000000;">
    <tr valign="middle" bordercolor="#FFFFFF" bgcolor="#DFDFDF" class="catalogo">
        <td width="170"><strong>Producto</strong></td>
        <td width="77"><strong>Precio</strong></td>
        <td width="25" align="right">
            <a href="vercarrito.php?<?php echo SID ?>" title="Ver el contenido del carrito">
                <img src="vercarrito.gif" width="25" height="21" border="0">
            </a>
        </td>
    </tr>
    <?php
    while ($row = mysql_fetch_assoc($qry)) {
    ?>
        <tr valign="middle" class="catalogo">
            <td><?php echo $row['producto'] ?></td>
            <td><?php echo $row['precio'] ?></td>
            <td align="center">
                <?php
                if (!$carro || !isset($carro[md5($row['id'])]['identificador'])
                    || $carro[md5($row['id'])]['identificador'] != md5($row['id'])) {
                    // no agregado: link a agregarcar
                    ?><a href="agregacar.php?<?php echo SID ?>&id=<?php echo $row['id']; ?>">
                      <img src="productonoagregado.gif" border="0" title="Agregar al Carrito">
                      </a><?php
                } else {
                    // ya agregado: link a borrarcar
                    ?><a href="borracar.php?<?php echo SID ?>&id=<?php echo $row['id']; ?>">
                      <img src="productoagregado.gif" border="0" title="Quitar del Carrito">
                      </a><?php
                }
                ?>
            </td>
        </tr>
    <?php } ?>
</table>
</body>
</html>
<?php ob_end_flush(); ?>
```

---

## `borrarcar.php`

```php
<?php
session_start();
extract($_GET);

$carro = $_SESSION['carro'];
unset($carro[md5($id)]);
$_SESSION['carro'] = $carro;

header("Location:catalogo.php?" . SID);
?>
```

---

## `vercarrito.php`

```php
<?php
session_start();
$carro = $_SESSION['carro'];
?>
<html>
<head><title>PRODUCTOS AGREGADOS AL CARRITO</title></head>
<body>
<h1 align="center">Carrito</h1>
<?php
if ($carro) {
?>
<table width="720" border="0" cellspacing="0" cellpadding="0" align="center">
    <tr bgcolor="#333333" class="tit">
        <td width="105">Producto</td>
        <td width="207">Precio</td>
        <td colspan="2" align="center">Cantidad de Unidades</td>
        <td width="100" align="center">Borrar</td>
        <td width="159" align="center">Actualizar</td>
    </tr>
    <?php
    $color = array("#ffffff", "#F0F0F0");
    $contador = 0;
    $suma = 0;
    foreach ($carro as $k => $v) {
        $subto = $v['cantidad'] * $v['precio'];
        $suma  = $suma + $subto;
        $contador++;
    ?>
        <form name="a<?php echo $v['identificador'] ?>" method="post"
              action="agregacar.php?<?php echo SID ?>"
              id="a<?php echo $v['identificador'] ?>">
            <tr bgcolor="<?php echo $color[$contador % 2]; ?>" class="prod">
                <td><?php echo $v['producto'] ?></td>
                <td><?php echo $v['precio'] ?></td>
                <td width="43" align="center"><?php echo $v['cantidad'] ?></td>
                <td width="136" align="center">
                    <input name="cantidad" type="text" id="cantidad"
                           value="<?php echo $v['cantidad'] ?>" size="8">
                    <input name="id" type="hidden" id="id" value="<?php echo $v['id'] ?>">
                </td>
                <td align="center">
                    <a href="borracar.php?<?php echo SID ?>&id=<?php echo $v['id'] ?>">
                        <img src="trash.gif" width="12" height="14" border="0">
                    </a>
                </td>
                <td align="center">
                    <input name="imageField" type="image" src="actualizar.gif"
                           width="20" height="20" border="0">
                </td>
            </tr>
        </form>
    <?php } ?>
</table>
<div align="center"><span class="prod">
    Total de Artículos: <?php echo count($carro); ?>
</span></div><br>
<div align="center"><span class="prod">
    Total: $<?php echo number_format($suma, 2); ?>
</span></div>
<br>
<div align="center"><span class="prod">Continuar la selección de productos</span>
    <a href="catalogo.php?<?php echo SID; ?>">
        <img src="continuar.gif" width="13" height="13" border="0" align="absmiddle">
    </a>&nbsp;
    <a href="regpago.php?<?php echo SID; ?>&costo=<?php echo $suma; ?>">
        <img src="finalizarcompra.gif" width="135" height="16" border="0" align="absmiddle">
    </a>
</div>
<?php } else { ?>
    <p align="center"><span class="prod">No hay productos seleccionados</span>
        <a href="catalogo.php?<?php echo SID; ?>">
            <img src="continuar.gif" width="13" height="13" border="0">
        </a>
    </p>
<?php } ?>
</body>
</html>
```

---

## `regpago.php`

```php
<?php
session_start();
$carro = $_SESSION['carro'];

$products  = '';
$products2 = '';

foreach ($carro as $k => $v) {
    $unidad = $v['cantidad'] > 1 ? " unidades de " : " unidad de ";
    $products  .= $v['cantidad'] . $unidad . $v['producto'] . "+";
    $products2 .= $v['cantidad'] . $unidad . $v['producto'] . ", ";
}

$products  = substr($products,  0, strlen($products)  - 1);
$products2 = substr($products2, 0, strlen($products2) - 2);
?>
<html>
<head><title>Finalizar Compra</title></head>
<body>
<form action="https://www.paypal.com/cgi-bin/webscr" name="f1" id="f1" method="post">
    <fieldset>
        <legend class="prod"><strong>Finalizar la Compra</strong></legend>
        <input type="hidden" name="shipping" value="0">
        <input type="hidden" name="cbt"
               value="Presione aquí para volver a www.nuestrositio.com >>">
        <input type="hidden" name="cmd" value="_xclick">
        <input type="hidden" name="rm" value="2">
        <input type="hidden" name="bn" value="nombre de la empresa vendedora">
        <input type="hidden" name="business" value="maildelvendedor@dominio.com">
        <input type="hidden" name="item_name" value="<?php echo $products2; ?>">
        <input type="hidden" name="item_number" value="Nombre del comprador">
        <input type="hidden" name="amount"
               value="<?php echo number_format($_GET['costo'], 2) ?>">
        <input type="hidden" name="custom" value="<?php echo $_GET['costo'] ?>">
        <input type="hidden" name="currency_code" value="USD">
        <input type="hidden" name="no_shipping" value="0">
        <input type="hidden" name="no_note" value="0">
        <input type="submit" name="Submit" value="Enviar">
    </fieldset>
</form>
</body>
</html>
```

---

## Observaciones para migración a `mysqli`

| Original `mysql_*` | Reemplazo `mysqli_*` |
|--------------------|----------------------|
| `mysql_connect(...)` | `mysqli_connect(...)` |
| `mysql_select_db(...)` | se pasa la BD como 4° argumento de `mysqli_connect` |
| `mysql_query(...)` | `mysqli_query(...)` |
| `mysql_fetch_array(...)` | `mysqli_fetch_array(...)` |
| `mysql_fetch_assoc(...)` | `mysqli_fetch_assoc(...)` |
| `mysql_num_rows(...)` | `mysqli_num_rows(...)` |
| `mysql_error()` | `mysqli_error()` |

Y `extract($_REQUEST)` + `mysql_query("... '$id' ...")` debe sanitizarse (p.ej.
`mysqli_real_escape_string` o **prepared statements** con `mysqli_prepare`) para evitar
inyección SQL.