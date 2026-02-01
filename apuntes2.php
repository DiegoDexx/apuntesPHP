<?php 


// --- Clase básica ---
class Persona {
    public string $nombre;
    public int $edad;

    public function __construct(string $nombre, int $edad) {
        $this->nombre = $nombre;
        $this->edad = $edad;
    }

    public function saludar(): string {
        return "Hola, soy {$this->nombre} y tengo {$this->edad} años.";
    }
}

$persona = new Persona("Ana", 28);
echo $persona->saludar();

// --- Visibilidad: public, protected, private ---
class CuentaBancaria {
    private float $saldo = 0.0;

    public function depositar(float $monto): void {
        if ($monto > 0) {
            $this->saldo += $monto;
        }
    }

    public function obtenerSaldo(): float {
        return $this->saldo;
    }
}

// --- Herencia ---
class Empleado extends Persona {
    public string $puesto;

    public function __construct(string $nombre, int $edad, string $puesto) {
        parent::__construct($nombre, $edad);
        $this->puesto = $puesto;
    }
}

$empleado = new Empleado("Luis", 35, "Desarrollador");

// --- Tipado estricto (opcional) ---
// declare(strict_types=1);

// ==================================================
// 2) ARRAYS ASOCIATIVOS
// ==================================================
// Un array asociativo usa claves de tipo string => valor.

$usuario = [
    "id" => 101,
    "nombre" => "Carla",
    "email" => "carla@example.com",
    "activo" => true
];

echo $usuario["nombre"]; // Carla

// --- Recorrido de arrays asociativos ---
foreach ($usuario as $clave => $valor) {
    echo "{$clave}: {$valor}\n";
}

// --- Arrays anidados ---
$pedido = [
    "id" => 5001,
    "cliente" => [
        "nombre" => "Mario",
        "telefono" => "555-123"
    ],
    "items" => [
        ["sku" => "A1", "cantidad" => 2],
        ["sku" => "B2", "cantidad" => 1]
    ]
];

echo $pedido["cliente"]["nombre"]; // Mario
echo $pedido["items"][0]["sku"];   // A1
//SACAR

// ==================================================
// 3) COMBINAR OBJETOS Y ARRAYS
// ==================================================
// Ejemplo: convertir objeto a array y viceversa.

$personaArray = [
    "nombre" => "Eva",
    "edad" => 22
];

$personaObj = (object) $personaArray;
echo $personaObj->nombre; // Eva

// ==================================================
// 4) FUNCIONES ÚTILES PARA ARRAYS
// ==================================================
$numeros = [1, 2, 3, 4];

// map
$dobles = array_map(fn($n) => $n * 2, $numeros);

// filter
$pares = array_filter($numeros, fn($n) => $n % 2 === 0);

// reduce
$suma = array_reduce($numeros, fn($acc, $n) => $acc + $n, 0);

// ==================================================
// 5) ERRORES COMUNES
// ==================================================
// - Acceder a una clave inexistente: usar isset() o ??.
$nombre = $usuario["nombre"] ?? "Sin nombre";

// - Modificar propiedades privadas directamente: usar métodos públicos.
// - Mezclar arrays indexados y asociativos sin controlar el formato.

// ==================================================
// 6) BUENAS PRÁCTICAS
// ==================================================
// - Tipar propiedades y métodos.
// - Usar constructores para estado válido.
// - Evitar "array of arrays" si un objeto representa mejor el dominio.
// - Validar entradas y usar ?? para claves opcionales.
