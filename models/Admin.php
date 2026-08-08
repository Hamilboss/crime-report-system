<?php
declare(strict_types=1); require_once __DIR__.'/../config/database.php';
function admin_report(PDO $pdo,string $ref): ?array {$s=$pdo->prepare('SELECT r.*,c.name category FROM reports r JOIN crime_categories c ON c.id=r.category_id WHERE r.reference_number=?');$s->execute([$ref]);return $s->fetch()?:null;}
function admin_csv(string $value): string {return preg_match('/^[=+\-@]/',$value)?"'".$value:$value;}
