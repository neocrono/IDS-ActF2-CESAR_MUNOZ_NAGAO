<?php
declare(strict_types=1); 
// Clase Pelicula: representa una película disponible en el videoclub
class Pelicula {
    private string $titulo; 
    private string $genero;
    private bool $disponible;

    // Constructor: ficha técnica de la pelicula
    public function __construct(string $titulo, string $genero) { // Inicia los atributos de la pelicula
        $this->titulo = $titulo; // define el titulo de la pelicula
        $this->genero = $genero; // define el genero de la pelicula
        $this->disponible = true; // la pelicula esta disponible por defecto
    }

    // Funciones para alquilar y devolver la pelicula
    public function alquilar(): string {    // boleano para verificar si la pelicula esta disponible desplegando el mensaje correspondiente
        if ($this->disponible) {
            $this->disponible = false;
            return "¡Enhorabuena! Has alquilado: " . $this->titulo;
        } else {
            return "Lo sentimos :'( " . $this->titulo . " no está disponible.";
        }
    }

    public function devolver(): string {  // Devuelve la pelicula y la marca como disponible nuevamente
        $this->disponible = true;
        return "Esperamos que hayas disfrutado de " . $this->titulo;
    }

    public function mostrarInfo(): string { // Muestra la ficha de la película, incluyendo su estado de disponibilidad
        $estado = $this->disponible ? "Disponible" : "No disponible";
        return "Título: {$this->titulo}, Género: {$this->genero}, Estado: {$estado}";
    }
}

// Informacion sobre los clientes
class Cliente {  // Clase Cliente: representa a un cliente del videoclub
    private string $nombre;

    public function __construct(string $nombre) { // Inicia el atributo del cliente
        $this->nombre = $nombre;
    }

    public function alquilarpelicula(Pelicula $pelicula): void {  // El cliente intenta alquilar una película, mostrando el resultado del intento
        echo $this->nombre . " -> " . $pelicula->alquilar() . PHP_EOL;
    }

    public function devolverpelicula(Pelicula $pelicula): void {  // El cliente devuelve una película, mostrando el resultado de la devolución
        echo $this->nombre . " -> " . $pelicula->devolver() . PHP_EOL;
    }
}

// Programa principal
$pelicula1 = new Pelicula("Jurassic Park", "Aventura"); // Crea una nueva instancia de la clase Pelicula con el título "Jurassic Park" y el género "Aventura"
$pelicula2 = new Pelicula("Indiana Jones", "Accion"); // Crea una nueva instancia de la clase Pelicula con el título "Indiana Jones" y el género "Acción"

$cliente1 = new Cliente("Nelly"); // Crea una nueva instancia de la clase Cliente con el nombre "Nelly"
$cliente2 = new Cliente("Daniela"); 

echo $pelicula1->mostrarInfo() . PHP_EOL; // Muestra la información de la película 1, incluyendo su título, género y estado de disponibilidad
echo $pelicula2->mostrarInfo() . PHP_EOL; 

$cliente1->alquilarpelicula($pelicula1); // El cliente 1 alquila la película 1, lo que cambia su estado a no disponible
$cliente2->alquilarpelicula($pelicula1);

$cliente1->devolverpelicula($pelicula1); // El cliente 1 devuelve la película 1, lo que cambia su estado a disponible nuevamente
$cliente2->alquilarpelicula($pelicula1);

echo $pelicula1->mostrarInfo() . PHP_EOL; // Muestra la información de la película 1 nuevamente, reflejando su estado actualizado después de los alquileres y devoluciones
