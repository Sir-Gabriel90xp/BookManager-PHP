<?php
declare(strict_types=1);
final class Titulo {
    private PDO $db;
    public const FIELDS = ['id_titulo'=>['Código',6],'titulo'=>['Título',60],'tipo'=>['Categoría',15],'id_pub'=>['Editorial',4],'precio'=>['Precio',null],'avance'=>['Anticipo',null],'total_ventas'=>['Ventas totales',null],'notas'=>['Notas',255],'fecha_pub'=>['Fecha de publicación',null],'contrato'=>['Contrato',1]];
    public function __construct(PDO $db){$this->db=$db;}
    public function getAll(): array {$s=$this->db->prepare('SELECT t.*,p.nombre_pub FROM titulos t LEFT JOIN publicadores p ON t.id_pub=p.id_pub ORDER BY t.titulo');$s->execute();return $s->fetchAll();}
    public function getById(string $id): array|false {$s=$this->db->prepare('SELECT * FROM titulos WHERE id_titulo=?');$s->execute([$id]);return $s->fetch();}
    public function create(array $d): bool {$s=$this->db->prepare('INSERT INTO titulos (id_titulo,titulo,tipo,id_pub,precio,avance,total_ventas,notas,fecha_pub,contrato) VALUES (?,?,?,?,?,?,?,?,?,?)');return $s->execute(array_map(fn($k)=>$d[$k],array_keys(self::FIELDS)));}
    public function update(string $id,array $d): bool {$s=$this->db->prepare('UPDATE titulos SET titulo=?,tipo=?,id_pub=?,precio=?,avance=?,total_ventas=?,notas=?,fecha_pub=?,contrato=? WHERE id_titulo=?');return $s->execute([...array_map(fn($k)=>$d[$k],array_slice(array_keys(self::FIELDS),1)),$id]);}
    public function delete(string $id): bool {$s=$this->db->prepare('DELETE FROM titulos WHERE id_titulo=?');return $s->execute([$id]);}
    public function publishers(): array {$s=$this->db->prepare('SELECT id_pub,nombre_pub FROM publicadores ORDER BY nombre_pub');$s->execute();return $s->fetchAll();}
}
