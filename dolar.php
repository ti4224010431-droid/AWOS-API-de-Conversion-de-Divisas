<?php 
//código backend
$url = "https://open.er-api.com/v6/latest/USD";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);
$rate = $data['rates']['MXN'];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $dolares = floatval($_POST['dolares']);
    $pesos = $dolares * $rate;
    echo "El resultado es " . $pesos;
}

?>
<!DOCTYPE html>
<html lang="es">
   <head>
      <meta charset="UTF-8">
      <title>Conversor de Dólares a Pesos</title>
   </head>
   <body>
      <h1>Conversor de Dólares a Pesos</h1>
      <form method="post" action="">
         <label for="dolares">Cantidad de Dólares:</label>
         <input type="number" step="0.01" id="dolares" name="dolares" required>
         <button type="submit">Convertir</button>
      </form>
   </body>
</html>