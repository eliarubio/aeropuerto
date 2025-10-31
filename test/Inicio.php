<?php
//probamos la clase Soporte
require_once __DIR__ . '/../autoload.php';

use Dwes\ProyectoVideoclub\Soporte;
use Dwes\ProyectoVideoclub\CintaVideo;
use Dwes\ProyectoVideoclub\Dvd;
use Dwes\ProyectoVideoclub\Juego;

$soporte1 = new Soporte("Tenet", 22, 3);
echo "<strong>" . $soporte1->titulo . "</strong>";
echo "<br>Precio: " . $soporte1->getPrecio() . " euros";
echo "<br>Precio IVA incluido: " . $soporte1->getPrecioConIVA() . " euros";
echo "<br>" . $soporte1->muestraResumen();


echo "<br><br>";
//probamos la clase CintaVideo
include "CintaVideo.php"; 

$miCinta = new CintaVideo("Los cazafantasmas", 23, 3.5, 107);  
echo "<strong>" . $miCinta->titulo . "</strong>";  
echo "<br>Precio: " . $miCinta->getPrecio() . " euros";  
echo "<br>Precio IVA incluido: " . $miCinta->getPrecioConIva() . " euros"; 
echo "<br>" . $miCinta->muestraResumen();


echo "<br><br>";
//probamos la clase Dvd
include "Dvd.php"; 

$miDvd = new Dvd("Origen", 24, 15, "es,en,fr", "16:9");  
echo "<strong>" . $miDvd->titulo . "</strong>";  
echo "<br>Precio: " . $miDvd->getPrecio() . " euros";  
echo "<br>Precio IVA incluido: " . $miDvd->getPrecioConIva() . " euros"; 
echo "<br>" . $miDvd->muestraResumen();


echo "<br><br>";
//probamos la clase Juego
include "Juego.php"; 

$miJuego = new Juego("The Last of Us Part II", 26, 49.99, "PS4", 1, 1);  
echo "<strong>" . $miJuego->titulo . "</strong>";  
echo "<br>Precio: " . $miJuego->getPrecio() . " euros";  
echo "<br>Precio IVA incluido: " . $miJuego->getPrecioConIva() . " euros"; 
echo "<br>" . $miJuego->muestraResumen();

?>