<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">

<style>

body{
    font-family: DejaVu Sans;
    font-size:12px;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-bottom:20px;
}

th,td{
    border:1px solid #000;
    padding:8px;
}

th{
    background:#ddd;
}

h1,h2{
    text-align:center;
}

</style>

</head>

<body>

<h1>Reporte del Restaurante</h1>

<h2>Platillos más vendidos</h2>

<table>

<tr>

<th>Platillo</th>
<th>Vendidos</th>

</tr>

@foreach($platillosMasVendidos as $platillo)

<tr>

<td>{{ $platillo->platillo->nombre }}</td>

<td>{{ $platillo->vendidos }}</td>

</tr>

@endforeach

</table>

<h2>Clientes frecuentes</h2>

<table>

<tr>

<th>Cliente</th>

<th>Pedidos</th>

</tr>

@foreach($clientesFrecuentes as $cliente)

<tr>

<td>{{ $cliente->user->name }}</td>

<td>{{ $cliente->pedidos }}</td>

</tr>

@endforeach

</table>

<h2>Stock bajo</h2>

<table>

<tr>

<th>Platillo</th>

<th>Stock</th>

</tr>

@foreach($stockBajo as $platillo)

<tr>

<td>{{ $platillo->nombre }}</td>

<td>{{ $platillo->stock }}</td>

</tr>

@endforeach

</table>

</body>
</html>