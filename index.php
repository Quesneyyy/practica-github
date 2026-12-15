<?php
//este archivo es el PRIMERO que lee
//todo navegador, 
//TODA la pag web tiene 
//EL NOMBRE ES CON index.php, no se cambia no se altera



//aqui se lee las variables GET

//RECOMENDACION crear las variables PHP con el mismo nombre de laas variables GET o POST
//isset es un if que indica "si existes entonces"
// ? el if del lado positivo, lee la variable
// : el if del lado negartivo
$accion=isset($_GET['accion'])?$_GET['accion']:null;

//el punto indica concatenar, sin espacios
echo "El valor de mi varuable accion es: ".$accion;

//este es un archivo que se incluye en el codgio del index de forma externa
include("menu.php");


//agregar un swtich para mostrar informacion dinamica
//en cada case de lee el valor de la variable accion
switch($accion)//accion indica el archivo PHP a leer
{
	case'verListaAlumnos':
	//aqui se agrega el archivo PHP a desplegar
	  include("Alumnos/⁮listaAlumnos.php");
	break;
	
	case'verFormAlumnos':
	//aqui se agrega el archivo PHP a desplegar
	  include("Alumnos/formRegistrarAlumno.php");
	break;
	
	case'verFormModificarAlumno':
	//aqui se agrega el archivo PHP a desplegar
	  include("Alumnos/formModificarAlumno.php");
	break;
	
	
	case'verListaCarros':
	//aqui se agrega el archivo PHP a desplegar
	  include("Carro/listacarro.php");
	break;
	
	case'verFormCarros':
	//aqui se agrega el archivo PHP a desplegar
	  include("Carro/formRegistrarCarros.php");
	break;
	
	case'verfrmModificarCarroEntrega':
	//aqui se agrega el archivo PHP a desplegar
	  include("Alumnos/formModificarCarroEntrega.php");
	break;
	
	case'verFormModificargasto':
	//aqui se agrega el archivo PHP a desplegar
	  include("Alumnos/FormModificargasto.php");
	break;
	
	case'verFormModificarSalario':
	//aqui se agrega el archivo PHP a desplegar
	  include("Alumnos/FormModificarSalarioEmpleado.php");
	break;
	
	case'verFormModificarDetalleVentas':
	//aqui se agrega el archivo PHP a desplegar
	  include("Alumnos/FormModificarDetalleVentas.php");
	break;
	
	case 'EliminarAlumno':
		//aquí se agrega el archivo php a desplegar
		include("Alumnos/eliminarAlumnos.php");
	break;
	
	case 'EliminarCarroEntrega':
		//aquí se agrega el archivo php a desplegar
		include("Alumnos/eliminarCarroEntrega.php");
	break;
	
	case 'EliminarGasto':
		//aquí se agrega el archivo php a desplegar
		include("Alumnos/eliminarGasto.php");
	break;
	
	case 'EliminarSalario':
		//aquí se agrega el archivo php a desplegar
		include("Alumnos/eliminarSalario.php");
	break;
	
	case 'EliminarDetalleVentas':
		//aquí se agrega el archivo php a desplegar
		include("Alumnos/eliminarDetalleVentas.php");
	break;
	
	case 'vergraficas':
		//aquí se agrega el archivo php a desplegar
		include("Alumnos/graficas.php");
	break;
	
	default:
	//aqui se agrega el archivo PHP a desplegar
	  include("Home.php");
	break;
}
	

//escribir el nombre del archivo externo de forma exacta
//este es un archivo que se inclute en el codigo del index de forma externa
include("PiePagina.php");

?>