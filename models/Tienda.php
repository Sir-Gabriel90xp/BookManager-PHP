<?php
declare(strict_types=1);
final class Tienda {
    private PDO $db;
    public const FIELDS = ['id_tienda'=>['Código',4],'nombre_tienda'=>['Nombre de tienda',40],'direcc_tienda'=>['Dirección',40],'ciudad'=>['Ciudad',15],'estado'=>['Estado',2],'pais'=>['País',3],'cod_postal'=>['Código postal',5],'terminos'=>['Términos',6]];
    public function __construct(PDO $db){$this->db=$db;}
    public function getAll(): array {$s=$this->db->prepare('SELECT * FROM tiendas ORDER BY nombre_tienda');$s->execute();return $s->fetchAll();}
    public function getById(string $id): array|false {$s=$this->db->prepare('SELECT * FROM tiendas WHERE id_tienda=?');$s->execute([$id]);return $s->fetch();}
    public function create(array $d): bool {$s=$this->db->prepare('INSERT INTO tiendas (id_tienda,nombre_tienda,direcc_tienda,ciudad,estado,pais,cod_postal,terminos) VALUES (?,?,?,?,?,?,?,?)');return $s->execute(array_map(fn($k)=>$d[$k],array_keys(self::FIELDS)));}
    public function update(string $id,array $d): bool {$s=$this->db->prepare('UPDATE tiendas SET nombre_tienda=?,direcc_tienda=?,ciudad=?,estado=?,pais=?,cod_postal=?,terminos=? WHERE id_tienda=?');return $s->execute([...array_map(fn($k)=>$d[$k],array_slice(array_keys(self::FIELDS),1)),$id]);}
    public function delete(string $id): bool {$s=$this->db->prepare('DELETE FROM tiendas WHERE id_tienda=?');return $s->execute([$id]);}
}
