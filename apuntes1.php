<?php
/**
 * apuntes1.php
 * Chuleta práctica: funciones comunes de STRINGS y ARRAYS en PHP + operadores de asignación.
 *
 * Enfocado a pruebas técnicas junior y uso diario.
 * Incluye ejemplos cortos (no exhaustivos).
 *
 * Recomendación: ejecuta este archivo en consola:
 *   php apuntes1.php
 */

declare(strict_types=1);

/* ============================================================
 * 1) OPERADORES DE ASIGNACIÓN (y similares)
 * ============================================================ */

echo "=== 1) Operadores de asignación ===\n";

// Asignación simple
$a = 10;               // $a = 10
echo "\$a = $a\n";

// Suma y asigna
$a += 5;               // $a = $a + 5
echo "\$a += 5 -> $a\n";

// Resta / multiplica / divide / módulo
$a -= 3;               // $a = $a - 3
$a *= 2;               // $a = $a * 2
$a /= 4;               // $a = $a / 4
$a %= 3;               // $a = $a % 3
echo "Tras -=, *=, /=, %= -> $a\n";

// Potencia y asigna (PHP 5.6+)
$b = 2;
$b **= 3;              // $b = $b ** 3 (2^3 = 8)
echo "\$b **= 3 -> $b\n";

// Concatenación y asigna (muy usada con strings)
$s = "Hola";
$s .= " mundo";        // $s = $s . " mundo"
echo "\$s .= ' mundo' -> $s\n";

// Coalescencia nula y asigna (PHP 7.4+)
// Si la variable es null, asigna el valor de la derecha.
$maybeNull = null;
$maybeNull ??= "valor por defecto";
echo "\$maybeNull ??= '...' -> $maybeNull\n";

// Incremento / decremento (no son "asignación" pero se usan mucho)
$i = 1;
$i++; // 2
$i--; // 1
echo "i++ y i-- -> $i\n";

// Operadores de asignación bitwise (menos comunes en junior, pero existen)
$flags = 0b0010;
$flags |= 0b1000;      // OR y asigna
$flags &= 0b1010;      // AND y asigna
$flags ^= 0b0010;      // XOR y asigna
echo "Bitwise flags -> " . decbin($flags) . "\n";

echo "\n";


/* ============================================================
 * 2) STRINGS (cadenas) - funciones más usadas
 * ============================================================ */

echo "=== 2) Strings ===\n";

$texto = "  Hola PHP, ¿qué tal?  ";
echo "Original: '$texto'\n";

// trim / ltrim / rtrim: limpia espacios (u otros caracteres)
echo "trim: '" . trim($texto) . "'\n";
echo "ltrim: '" . ltrim($texto) . "'\n";
echo "rtrim: '" . rtrim($texto) . "'\n";

// strlen: longitud (en bytes). Ojo con UTF-8: para multibyte, usar mb_strlen (ext mbstring)
echo "strlen: " . strlen($texto) . "\n";

// strtolower / strtoupper: minúsculas/mayúsculas (ASCII). Para tildes, usa mb_strtolower/mb_strtoupper
echo "strtolower: " . strtolower("Hola") . "\n";
echo "strtoupper: " . strtoupper("Hola") . "\n";

// ucfirst / ucwords: capitalizar
echo "ucfirst: " . ucfirst("hola") . "\n";
echo "ucwords: " . ucwords("hola mundo") . "\n";

// substr: cortar string (start, length)
$base = "abcdef";
echo "substr('abcdef', 1, 3): " . substr($base, 1, 3) . "\n"; // bcd
echo "substr('abcdef', -2): " . substr($base, -2) . "\n";     // ef

// strpos: encontrar posición (false si no existe)
$hay = "curso-php-junior";
$pos = strpos($hay, "php");
echo "strpos('curso-php-junior', 'php'): " . var_export($pos, true) . "\n";

// str_contains / str_starts_with / str_ends_with (PHP 8+)
echo "str_contains(..., 'php'): " . var_export(str_contains($hay, "php"), true) . "\n";
echo "str_starts_with(..., 'curso'): " . var_export(str_starts_with($hay, "curso"), true) . "\n";
echo "str_ends_with(..., 'junior'): " . var_export(str_ends_with($hay, "junior"), true) . "\n";

// str_replace: reemplazo directo
echo "str_replace('junior', 'mid', ...): " . str_replace("junior", "mid", $hay) . "\n";

// strtr: reemplazos múltiples (rápido para mapeos simples)
echo "strtr('hola', ['h'=>'H','a'=>'A']): " . strtr("hola", ["h" => "H", "a" => "A"]) . "\n";

// explode / implode: string <-> array
$csv = "a,b,c";
$partes = explode(",", $csv);
echo "explode(',', 'a,b,c'): " . json_encode($partes) . "\n";
echo "implode('-', ['a','b','c']): " . implode("-", ["a", "b", "c"]) . "\n";

// str_split: separa en caracteres (por defecto 1)
echo "str_split('php'): " . json_encode(str_split("php")) . "\n";

// preg_match / preg_replace: regex (útil en validaciones)
$email = "test@example.com";
$esEmail = preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]+$/', $email) === 1;
echo "preg_match email válido: " . var_export($esEmail, true) . "\n";

$soloNumeros = preg_replace('/\D+/', '', "Tel: +34 600-12-34");
echo "preg_replace no-dígitos: $soloNumeros\n";

// sprintf: formateo (muy útil para strings y logs)
$id = 7;
echo "sprintf('ID:%04d', 7): " . sprintf("ID:%04d", $id) . "\n";

// number_format: formato de números como string
echo "number_format(12345.678, 2, ',', '.'): " . number_format(12345.678, 2, ",", ".") . "\n";

// str_repeat: repetir
echo "str_repeat('-', 10): " . str_repeat("-", 10) . "\n";

// str_pad: rellenar
echo "str_pad('7', 4, '0', STR_PAD_LEFT): " . str_pad("7", 4, "0", STR_PAD_LEFT) . "\n";

// wordwrap: cortar líneas (útil para emails/textos largos)
echo "wordwrap('...', 10): " . wordwrap("Texto muy largo para cortar en líneas", 10, "|") . "\n";

// nl2br: convierte saltos de línea en <br> (para HTML)
$multilinea = "L1\nL2\nL3";
echo "nl2br: " . nl2br($multilinea) . "\n";

// htmlspecialchars: escapar para HTML (seguridad XSS)
$input = "<script>alert('xss')</script>";
echo "htmlspecialchars: " . htmlspecialchars($input, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") . "\n";

// strip_tags: eliminar HTML (ojo: no es un sanitizador perfecto, pero sirve en casos simples)
echo "strip_tags('<b>hola</b>'): " . strip_tags("<b>hola</b>") . "\n";

// Comparación y limpieza típica
$userInput = "  Admin ";
$userInput = strtolower(trim($userInput)); // normaliza
echo "Normalizado (trim+strtolower): '$userInput'\n";

echo "\n";


/* ============================================================
 * 3) ARRAYS - funciones y patrones más usados
 * ============================================================ */

echo "=== 3) Arrays ===\n";

$nums = [3, 1, 2, 2, 5];
echo "Array nums: " . json_encode($nums) . "\n";

// count: tamaño
echo "count(nums): " . count($nums) . "\n";

// Acceso seguro: isset vs array_key_exists
// - isset($arr['k']) devuelve false si NO existe o si existe pero es null
// - array_key_exists('k', $arr) distingue null como valor válido
$assoc = ["a" => 1, "b" => null];
echo "isset(b): " . var_export(isset($assoc["b"]), true) . "\n";
echo "array_key_exists(b): " . var_export(array_key_exists("b", $assoc), true) . "\n";

// in_array / array_search
echo "in_array(2, nums): " . var_export(in_array(2, $nums, true), true) . "\n"; // strict true recomendado
echo "array_search(5, nums): " . var_export(array_search(5, $nums, true), true) . "\n";

// array_push / array_pop (final)
$stack = [1, 2];
array_push($stack, 3);
$ultimo = array_pop($stack);
echo "stack tras push/pop: " . json_encode($stack) . " | pop: $ultimo\n";

// array_unshift / array_shift (inicio)
$queue = [2, 3];
array_unshift($queue, 1);
$primero = array_shift($queue);
echo "queue tras unshift/shift: " . json_encode($queue) . " | shift: $primero\n";

// array_merge (ojo con claves numéricas: reindexa)
$a1 = [1, 2];
$a2 = [3, 4];
echo "array_merge([1,2],[3,4]): " . json_encode(array_merge($a1, $a2)) . "\n";

// Operador spread (PHP 7.4+)
echo "Spread [...a1, ...a2]: " . json_encode([...$a1, ...$a2]) . "\n";

// array_keys / array_values
$map = ["id" => 10, "name" => "Ada"];
echo "array_keys(map): " . json_encode(array_keys($map)) . "\n";
echo "array_values(map): " . json_encode(array_values($map)) . "\n";

// array_unique: quita duplicados (mantiene primera ocurrencia; conserva claves)
echo "array_unique(nums): " . json_encode(array_values(array_unique($nums))) . "\n";

// array_filter: filtrar
$soloPares = array_values(array_filter($nums, fn($n) => $n % 2 === 0));
echo "array_filter pares: " . json_encode($soloPares) . "\n";

// array_map: transformar
$dobles = array_map(fn($n) => $n * 2, $nums);
echo "array_map dobles: " . json_encode($dobles) . "\n";

// array_reduce: reducir a un valor
$suma = array_reduce($nums, fn($acc, $n) => $acc + $n, 0);
echo "array_reduce suma: $suma\n";

// array_slice: obtener porción sin modificar el original
echo "array_slice(nums, 1, 3): " . json_encode(array_slice($nums, 1, 3)) . "\n";

// array_splice: quitar/insertar modificando el array
$tmp = $nums;
$extraidos = array_splice($tmp, 1, 2, [9, 9]); // quita 2 desde pos 1 e inserta [9,9]
echo "array_splice extraídos: " . json_encode($extraidos) . " | tmp: " . json_encode($tmp) . "\n";

// sort / rsort: ordena y reindexa (pierde claves)
$tmp = $nums;
sort($tmp);
echo "sort(nums): " . json_encode($tmp) . "\n";

// asort / arsort: ordena manteniendo claves
$tmpAssoc = ["b" => 2, "a" => 3, "c" => 1];
asort($tmpAssoc);
echo "asort mantiene claves: " . json_encode($tmpAssoc) . "\n";

// ksort / krsort: ordena por clave
$tmpAssoc = ["b" => 2, "a" => 3, "c" => 1];
ksort($tmpAssoc);
echo "ksort por clave: " . json_encode($tmpAssoc) . "\n";

// usort: orden personalizado (NO mantiene claves)
$personas = [
  ["nombre" => "Ana", "edad" => 22],
  ["nombre" => "Luis", "edad" => 19],
  ["nombre" => "Marta", "edad" => 30],
];
usort($personas, fn($p1, $p2) => $p1["edad"] <=> $p2["edad"]);
echo "usort por edad: " . json_encode($personas) . "\n";

// array_column: extraer columna (muy útil con resultados de DB/APIs)
$edades = array_column($personas, "edad");
echo "array_column edades: " . json_encode($edades) . "\n";

// array_combine: construir map clave=>valor
$keys = ["id", "name"];
$vals = [10, "Ada"];
echo "array_combine: " . json_encode(array_combine($keys, $vals)) . "\n";

// array_flip: intercambia claves y valores (valores deben ser string/int únicos)
echo "array_flip(['a'=>'x','b'=>'y']): " . json_encode(array_flip(["a" => "x", "b" => "y"])) . "\n";

// array_intersect / array_diff
$x = [1, 2, 3];
$y = [3, 4, 5];
echo "array_intersect: " . json_encode(array_values(array_intersect($x, $y))) . "\n";
echo "array_diff x-y: " . json_encode(array_values(array_diff($x, $y))) . "\n";

// range: generar secuencias
echo "range(1,5): " . json_encode(range(1, 5)) . "\n";

// compact / extract (extract con cuidado: puede pisar variables)
$id = 123; $name = "Ada";
$compactado = compact("id", "name");
echo "compact('id','name'): " . json_encode($compactado) . "\n";

// Destructuring: list() / []
[$p, $q] = [10, 20];
echo "Destructuring: p=$p, q=$q\n";

// Recorrer arrays: foreach (patrón más común)
$total = 0;
foreach ($nums as $n) {
  $total += $n; // usa +=
}
echo "foreach suma con += : $total\n";

echo "\n";

/* ============================================================
 * 4) PATRONES ÚTILES (micro-recetas)
 * ============================================================ */

echo "=== 4) Patrones útiles ===\n";

// 4.1) Normalizar una lista de strings: trim + strtolower + filtrar vacíos + únicos
$tags = [" PHP", "php", "  Api ", "", "DB", "db", " "];
$tags = array_map(fn($t) => strtolower(trim($t)), $tags);
$tags = array_values(array_filter($tags, fn($t) => $t !== ""));
$tags = array_values(array_unique($tags));
echo "Tags normalizados: " . json_encode($tags) . "\n";

// 4.2) Contar frecuencias (muy típico)
$letras = str_split("aabbbc");
$freq = [];
foreach ($letras as $ch) {
  $freq[$ch] = ($freq[$ch] ?? 0) + 1; // usa ?? y +
}
echo "Frecuencias: " . json_encode($freq) . "\n";

// 4.3) Buscar mayor en una pasada (sin ordenar) - idea
$mayor = null;
foreach ($nums as $n) {
  if ($mayor === null || $n > $mayor) $mayor = $n;
}
echo "Mayor (una pasada): $mayor\n";

echo "\nFin de apuntes ✅\n";
